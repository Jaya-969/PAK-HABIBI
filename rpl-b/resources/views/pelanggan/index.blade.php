<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Data Pelanggan</title>
</head>
<body>
    <h1>Data Pelanggan</h1>
    <table border = "1">
    <thead>
        <tr>
            <td>Nama</td>
            <td>Nama Pelanggan</td>
            <td>Alamat</td>
        </tr>
    </thead>
        <tr>
            <tbody>
                @foreach ($pelanggans as $pelanggan)
                <th>{{$loop->iteration}}</th>
                <th>{{$pelanggan->nama_pelanggan}}</th>
                <th>{{$pelanggan->alamat}}</th>
        </tr>
        @endforeach
</tbody>
</table>
</body>
</html>