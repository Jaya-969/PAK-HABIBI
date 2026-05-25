<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tambah Data Pelanggan </title>
</head>
<body>
    <h1>Halaman Tambah Data Pelanggan</h1>

    <form action="{{ route('pelanggan.store') }}" method="POST">
    @csrf 
    <label for="nama_pelanggan"</label>Nama Pelanggan</label>
    <input type="text" id="nama_pelanggan" name="nama_pelanggan">
    <label for="alamat"</label>Alamat</label>
    <input type="text" id="alamat" name="alamat">
    <button type="submit">Simpan</button>
    </form>

</body>
</html>