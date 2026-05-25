<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    private function cartKey(): string
    {
        return 'cart_items';
    }

    private function computeCart(array $cart): array
    {
        $items = [];
        $total = 0;

        foreach ($cart as $row) {
            $subtotal = (int) $row['harga'] * (int) $row['qty'];

            $items[] = [
                ...$row,
                'subtotal' => $subtotal,
            ];

            $total += $subtotal;
        }

        return [
            'items' => $items,
            'total' => $total,
        ];
    }

    private function generateNoTransaksi(): string
    {
        $date = now()->format('Ymd');
        $prefix = "TRX{$date}";

        $last = Transaction::where('no_transaksi', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;

        if ($last) {
            $lastSeq = (int) substr($last->no_transaksi, -4);
            $nextNumber = $lastSeq + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    public function create(Request $request)
    {
        $q = $request->query('q');

        $products = Product::query()
            ->when($q, function ($query) use ($q) {
                $query->where('kode_barang', 'like', "%{$q}%")
                      ->orWhere('nama_barang', 'like', "%{$q}%");
            })
            ->orderBy('nama_barang')
            ->paginate(8)
            ->withQueryString();

        $cart = session($this->cartKey(), []);
        $cartSummary = $this->computeCart($cart);

        return view('   .create', compact('products', 'q', 'cartSummary'));
    }

    public function addToCart(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $cart = session($this->cartKey(), []);

        $currentQty = $cart[$product->id]['qty'] ?? 0;
        $newQty = $currentQty + $data['qty'];

        if ($newQty > $product->stok) {
            return back()->with('error', "Stok tidak cukup. Stok tersedia: {$product->stok}");
        }

        $cart[$product->id] = [
            'product_id' => $product->id,
            'kode_barang' => $product->kode_barang,
            'nama_barang' => $product->nama_barang,
            'harga' => $product->harga,
            'qty' => $newQty,
        ];

        session([$this->cartKey() => $cart]);

        return back()->with('success', "{$product->nama_barang} ditambahkan ke keranjang.");
    }

    public function updateCart(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        $cart = session($this->cartKey(), []);

        if (!isset($cart[$data['product_id']])) {
            return back();
        }

        $product = Product::findOrFail($data['product_id']);

        if ($data['qty'] > $product->stok) {
            return back()->with('error', "Stok tidak cukup. Stok tersedia: {$product->stok}");
        }

        $cart[$data['product_id']]['qty'] = $data['qty'];
        session([$this->cartKey() => $cart]);

        return back()->with('success', 'Jumlah item diperbarui.');
    }

    // ✅ DIPERBAIKI: sesuai route delete / /cart/{id}
    public function removeCart($id)
    {
        $cart = session($this->cartKey(), []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session([$this->cartKey() => $cart]);
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $cart = session($this->cartKey(), []);

        if (count($cart) === 0) {
            return back()->with('error', 'Keranjang kosong.');
        }

        $validated = $request->validated();
        $namaKasir = $validated['nama_kasir'];
        $uangBayar = (int) $validated['uang_bayar'];

        $cartSummary = $this->computeCart($cart);

        if ($uangBayar < $cartSummary['total']) {
            return back()->with('error', 'Uang bayar tidak cukup.');
        }

        $transaction = DB::transaction(function () use ($cart, $cartSummary, $uangBayar, $namaKasir) {
            $products = Product::whereIn('id', array_keys($cart))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($cart as $row) {
                $product = $products[$row['product_id']] ?? null;

                if (!$product || $row['qty'] > $product->stok) {
                    throw new \Exception('Stok produk tidak mencukupi.');
                }
            }

            $trx = Transaction::create([
                'no_transaksi' => $this->generateNoTransaksi(),
                'tanggal' => now(),
                'nama_kasir' => $namaKasir,
                'total' => $cartSummary['total'],
                'uang_bayar' => $uangBayar,
                'kembalian' => $uangBayar - $cartSummary['total'],
            ]);

            foreach ($cart as $row) {
                $product = $products[$row['product_id']];

                TransactionItem::create([
                    'transaction_id' => $trx->id,
                    'product_id' => $product->id,
                    'harga' => $row['harga'],
                    'qty' => $row['qty'],
                    'subtotal' => $row['harga'] * $row['qty'],
                ]);

                $product->decrement('stok', $row['qty']);
            }

            return $trx;
        });

        session()->forget($this->cartKey());

        return redirect()
            ->route('receipt', $transaction->id)
            ->with('success', 'Transaksi berhasil.');
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load('items.product');
        return view('sales.receipt', compact('transaction'));
    }
}
