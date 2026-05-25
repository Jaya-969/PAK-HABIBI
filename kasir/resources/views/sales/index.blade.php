<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card { border-radius: 8px; border: 1px solid #dee2e6; }
        .table thead th { border-top: none; color: #495057; }
        .btn-primary { background-color: #007bff; border: none; }
        .btn-success { background-color: #198754; border: none; }
        .qty-input { width: 60px; text-align: center; border: 1px solid #ced4da; border-radius: 4px; }
    </style>
</head>

<body class="p-4">
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Transaksi Baru</h4>
        <a href="/products" class="btn btn-outline-secondary btn-sm">Kelola Barang</a>
    </div>

    <div class="row">
        <!-- DAFTAR PRODUK -->
        <div class="col-md-8">
            <div class="card p-3 shadow-sm mb-4">

                <form method="GET" action="/transaksi" class="row g-2 mb-3">
                    <div class="col-md-10">
                        <input type="text" name="search" class="form-control"
                               placeholder="Cari kode / nama barang..."
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-outline-secondary w-100">Cari</button>
                    </div>
                </form>

                <table class="table align-middle">
                    <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Barang</th>
                        <th class="text-center">Harga</th>
                        <th class="text-center">Stok + Qty</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $p)
                        <tr>
                            <td><strong>{{ $p->kode_barang }}</strong></td>
                            <td>{{ $p->nama_barang }}</td>
                            <td class="text-center">
                                Rp {{ number_format($p->harga,0,',','.') }}
                            </td>
                            <td class="text-center">
                                {{ $p->stok }}
                                <input type="number"
                                       min="1"
                                       max="{{ $p->stok }}"
                                       value="1"
                                       id="qty-{{ $p->id }}"
                                       class="qty-input ms-2">
                            </td>
                            <td>
                                <!-- ✅ TIDAK ADA onclick + Blade di JS -->
                                <button type="button"
                                        class="btn btn-primary btn-sm add-cart-btn"
                                        data-id="{{ $p->id }}"
                                        data-nama="{{ $p->nama_barang }}"
                                        data-harga="{{ $p->harga }}"
                                        data-kode="{{ $p->kode_barang }}">
                                    + Keranjang
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>

        <!-- KERANJANG -->
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5 class="mb-3">Keranjang</h5>

                <table class="table table-sm">
                    <thead>
                    <tr class="text-muted">
                        <th>Barang</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody id="cart-items"></tbody>
                </table>

                <div class="d-flex justify-content-between">
                    <strong>Total</strong>
                    <strong>Rp <span id="total-harga">0</span></strong>
                </div>

                <div class="mt-3">
                    <label class="small text-muted">Nama Kasir</label>
                    <input type="text" id="nama_kasir" class="form-control mb-2">

                    <label class="small text-muted">Uang Bayar</label>
                    <input type="number" id="bayar" class="form-control form-control-lg" value="0">
                </div>

                <button class="btn btn-success btn-lg w-100 mt-3" onclick="checkout()">
                    Checkout
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let cart = JSON.parse(localStorage.getItem('temp_cart')) || [];
    let total = 0;

    renderCart();

    // ✅ EVENT LISTENER (PENGGANTI onclick BLADE)
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('add-cart-btn')) {
            const btn = e.target;

            const id = parseInt(btn.dataset.id);
            const nama = btn.dataset.nama;
            const harga = parseInt(btn.dataset.harga);
            const kode = btn.dataset.kode;

            addToCart(id, nama, harga, kode);
        }
    });

    function addToCart(id, nama, harga, kode) {
        let qtyInput = document.getElementById('qty-' + id);
        let qty = parseInt(qtyInput.value);

        if (isNaN(qty) || qty < 1) {
            alert("Qty tidak valid");
            return;
        }

        let item = cart.find(i => i.id === id);
        if (item) {
            item.qty += qty;
        } else {
            cart.push({id, nama, harga, kode, qty});
        }

        saveCart();
    }

    function saveCart() {
        localStorage.setItem('temp_cart', JSON.stringify(cart));
        renderCart();
    }

    function renderCart() {
        const tbody = document.getElementById('cart-items');
        tbody.innerHTML = '';
        total = 0;

        cart.forEach((item, index) => {
            let subtotal = item.harga * item.qty;
            total += subtotal;

            tbody.innerHTML += `
                <tr>
                    <td>${item.nama}<br><small class="text-muted">${item.kode}</small></td>
                    <td>
                        <input type="number" min="1" value="${item.qty}"
                               class="qty-input"
                               onchange="updateQty(${index}, this.value)">
                    </td>
                    <td>Rp ${subtotal.toLocaleString()}</td>
                    <td class="text-danger" style="cursor:pointer"
                        onclick="removeItem(${index})">x</td>
                </tr>`;
        });

        document.getElementById('total-harga').innerText = total.toLocaleString();
    }

    function updateQty(index, qty) {
        qty = parseInt(qty);
        if (isNaN(qty) || qty < 1) return;
        cart[index].qty = qty;
        saveCart();
    }

    function removeItem(index) {
        cart.splice(index, 1);
        saveCart();
    }

    function checkout() {
        if (cart.length === 0) return alert("Keranjang kosong!");

        let bayar = parseInt(document.getElementById('bayar').value);
        let kasir = document.getElementById('nama_kasir').value;

        if (!kasir) return alert("Nama kasir wajib diisi");
        if (isNaN(bayar) || bayar < total) return alert("Uang bayar kurang");

        fetch("{{ route('transaksi.store') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                kasir: kasir,
                total: total,
                items: cart
            })
        })
        .then(res => res.json())
        .then(res => {
            alert(res.message);
            localStorage.removeItem('temp_cart');
            location.reload();
        })
        .catch(() => alert("Gagal menyimpan transaksi"));
    }
</script>

</body>
</html>
