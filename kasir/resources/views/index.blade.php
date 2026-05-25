<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Master Barang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8">

    <div class="max-w-6xl mx-auto bg-white shadow-md rounded-lg overflow-hidden border border-cyan-100">
        <div class="p-6 bg-cyan-50 flex justify-between items-center">
            <h1 class="text-xl font-semibold text-gray-600">Master Barang</h1>
            <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow text-sm">
                + Tambah Barang
            </button>
        </div>

        <div class="px-6 py-4 flex gap-2 border-b border-gray-100">
            <input type="text" placeholder="Cari kode / nama barang..." 
                   class="flex-1 border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-blue-400">
            <button class="border border-gray-300 px-6 py-2 rounded text-sm text-gray-500 hover:bg-gray-50">Cari</button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-600 text-sm border-b">
                        <th class="p-4 font-medium">Kode</th>
                        <th class="p-4 font-medium">Nama Barang</th>
                        <th class="p-4 font-medium text-right">Harga</th>
                        <th class="p-4 font-medium text-center">Stok</th>
                        <th class="p-4 font-medium text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm">
                    @foreach($barangs as $item)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="p-4">{{ $item->kode }}</td>
                        <td class="p-4">{{ $item->nama_barang }}</td>
                        <td class="p-4 text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td class="p-4 text-center">{{ $item->stok }}</td>
                        <td class="p-4 flex justify-center gap-2">
                            <button class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-xs">Edit</button>
                            <button class="bg-red-400 hover:bg-red-500 text-white px-3 py-1 rounded text-xs">Hapus</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>