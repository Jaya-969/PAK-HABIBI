@extends('layouts.app')

@section('content')
<div class="card shadow p-4">
    <h3 class="mb-4 text-primary fw-bold">➕ Tambah Unit PS</h3>
    
    <form action="/playstation" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label text-secondary">Nama PlayStation</label>
            <input type="text" name="nama_ps" class="form-control bg-dark text-white border-secondary" placeholder="Contoh: PS-01" required>
        </div>

        <div class="mb-3">
            <label class="form-label text-secondary">Tipe</label>
            <input type="text" name="tipe" class="form-control bg-dark text-white border-secondary" placeholder="PS3 / PS4 / PS5" required>
        </div>

        <div class="mb-4">
            <label class="form-label text-secondary">Status Awal</label>
            <select name="status" class="form-select bg-dark text-white border-secondary">
                <option value="kosong">Kosong (Tersedia)</option>
                <option value="nonaktif">Nonaktif (Rusak/Servis)</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">💾 Simpan Unit</button>
            <a href="/playstation" class="btn btn-outline-light">Kembali</a>
        </div>
    </form>
</div>
@endsection