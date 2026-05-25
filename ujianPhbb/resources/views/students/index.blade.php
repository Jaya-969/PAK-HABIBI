<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
</head>
<body>

<h1>Data Siswa</h1>

<a href="{{ route('students.create') }}">Tambah Siswa</a>

<br><br>

<form method="GET" action="{{ route('students.index') }}">
    <input 
        type="text" 
        name="search" 
        placeholder="Cari NIS / Nama"
        value="{{ request('search') }}"
    >
    <button type="submit">Cari</button>
</form>

<br>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>NIS</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Kelas</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @forelse ($students as $s)
    <tr>
        <td>{{ $s->nis }}</td>
        <td>{{ $s->nama }}</td>
        <td>{{ $s->major->nama ?? '-' }}</td>
        <td>{{ $s->classroom->nama ?? '-' }}</td>
        <td>{{ $s->status }}</td>
        <td>
            <a href="{{ route('students.edit', $s->id) }}">Edit</a>

            <form 
                action="{{ route('students.destroy', $s->id) }}" 
                method="POST" 
                style="display:inline"
            >
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Hapus data?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="6" align="center">Data belum ada</td>
    </tr>
    @endforelse
</table>

<br>

{{ $students->withQueryString()->links() }}

</body>
</html>
