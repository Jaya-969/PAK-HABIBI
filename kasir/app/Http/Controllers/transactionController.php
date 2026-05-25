<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        
        // Memulai query untuk produk yang stoknya masih ada
        $query = Product::where('stok', '>', 0);

        // Logika Pencarian
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_barang', 'LIKE', "%$search%")
                  ->orWhere('kode_barang', 'LIKE', "%$search%");
            });
        }

        // NOMOR 4: Menggunakan paginate(10) alih-alih get()
        // Ini akan membagi data menjadi 10 barang per halaman
        $products = $query->paginate(10); 
        
        return view('transactions.index', compact('products'));
    }

    public function store(Request $request)
    {
        try {
            DB::transaction(function() use ($request) {
                foreach ($request->items as $item) {
                    $product = Product::find($item['id']);
                    if ($product) {
                        // Cek apakah stok cukup sebelum dipotong
                        if ($product->stok >= $item['qty']) {
                            $product->stok -= $item['qty'];
                            $product->save();
                        } else {
                            // Jika stok tiba-tiba habis saat proses checkout
                            throw new \Exception("Stok " . $product->nama_barang . " tidak cukup!");
                        }
                    }
                }
            });

            return response()->json(['message' => 'Transaksi Berhasil']);
            
        } catch (\Exception $e) {
            // Mengirim pesan error jika transaksi gagal
            return response()->json(['message' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }
}