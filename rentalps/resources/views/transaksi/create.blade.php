@extends('layouts.app')
@section('content')
<div class="card shadow p-4">
    <h3 class="mb-4 text-success fw-bold">🎮 Booking Rental PS</h3>
    <form action="/transaksi" method="POST">
        @csrf
        <div class="mb-3"><label class="form-label text-secondary">Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control bg-dark text-white border-secondary" required>
        </div>
        <div class="mb-3"><label class="form-label text-secondary">Pilih PS</label>
            <select name="playstation_id" class="form-select bg-dark text-white border-secondary" required>
                @foreach($ps as $item) <option value="{{ $item->id }}">{{ $item->nama_ps }} - {{ $item->tipe }}</option> @endforeach
            </select>
        </div>
        <div class="mb-4"><label class="form-label text-secondary">Durasi</label>
            <select name="durasi" class="form-select bg-dark text-white border-secondary">
                <option value="1">1 Menit (Test)</option><option value="60">1 Jam</option>
            </select>
        </div>
        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-success fw-bold py-2">🚀 Mulai Rental</button>
            <a href="/transaksi" class="btn btn-outline-light">❌ Batal & Kembali</a>
        </div>
    </form>
</div>
@endsection