<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa</title>
</head>
<body>

<h1>Tambah Siswa</h1>

<form action="{{ route('students.store') }}" method="POST">
    @csrf

    <label>NIS</label><br>
    <input type="text" name="nis" required><br><br>

    <label>Nama</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Jenis Kelamin</label><br>
    <select name="jenis_kelamin" required>
        <option value="">-- Pilih --</option>
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
    </select><br><br>

    <label>Tanggal Lahir</label><br>
    <input type="date" name="tanggal_lahir" required><br><br>

    <label>Jurusan</label><br>
    <select name="major_id" required>
        <option value="">-- Pilih Jurusan --</option>
        @foreach ($majors as $m)
            <option value="{{ $m->id }}">{{ $m->nama }}</option>
        @endforeach
    </select><br><br>

    <label>Kelas</label><br>
    <select name="classroom_id" required>
        <option value="">-- Pilih Kelas --</option>
        @foreach ($classrooms as $c)
            <option value="{{ $c->id }}">{{ $c->nama }}</option>
        @endforeach
    </select><br><br>

    <label>Alamat</label><br>
    <textarea name="alamat"></textarea><br><br>

    <label>No HP</label><br>
    <input type="text" name="no_hp"><br><br>

    <label>Status</label><br>
    <select name="status" required>
        <option value="">-- Pilih Status --</option>
        <option value="aktif">Aktif</option>
        <option value="lulus">Lulus</option>
        <option value="pindah">Pindah</option>
        <option value="keluar">Keluar</option>
    </select><br><br>

    <button type="submit">Simpan</button>
    <a href="{{ route('students.index') }}">Kembali</a>
</form>

</body>
</html>
