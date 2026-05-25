<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Siswa</title>
</head>
<body>

<h1>Edit Siswa</h1>

<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>NIS</label><br>
    <input type="text" name="nis" value="{{ $student->nis }}" required><br><br>

    <label>Nama</label><br>
    <input type="text" name="nama" value="{{ $student->nama }}" required><br><br>

    <label>Jenis Kelamin</label><br>
    <select name="jenis_kelamin" required>
        <option value="L" {{ $student->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
        <option value="P" {{ $student->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
    </select><br><br>

    <label>Tanggal Lahir</label><br>
    <input type="date" name="tanggal_lahir" value="{{ $student->tanggal_lahir }}" required><br><br>

    <label>Jurusan</label><br>
    <select name="major_id" required>
        @foreach ($majors as $m)
            <option value="{{ $m->id }}" {{ $student->major_id == $m->id ? 'selected' : '' }}>
                {{ $m->nama }}
            </option>
        @endforeach
    </select><br><br>

    <label>Kelas</label><br>
    <select name="classroom_id" required>
        @foreach ($classrooms as $c)
            <option value="{{ $c->id }}" {{ $student->classroom_id == $c->id ? 'selected' : '' }}>
                {{ $c->nama }}
            </option>
        @endforeach
    </select><br><br>

    <label>Alamat</label><br>
    <textarea name="alamat">{{ $student->alamat }}</textarea><br><br>

    <label>No HP</label><br>
    <input type="text" name="no_hp" value="{{ $student->no_hp }}"><br><br>

    <label>Status</label><br>
    <select name="status" required>
        <option value="aktif" {{ $student->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
        <option value="lulus" {{ $student->status == 'lulus' ? 'selected' : '' }}>Lulus</option>
        <option value="pindah" {{ $student->status == 'pindah' ? 'selected' : '' }}>Pindah</option>
        <option value="keluar" {{ $student->status == 'keluar' ? 'selected' : '' }}>Keluar</option>
    </select><br><br>

    <button type="submit">Update</button>
    <a href="{{ route('students.index') }}">Kembali</a>
</form>

</body>
</html>
