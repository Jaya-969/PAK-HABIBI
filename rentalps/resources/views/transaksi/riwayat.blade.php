@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📜 Riwayat Pendapatan</h2>
    <div class="bg-success p-3 rounded-3 shadow">
        <small class="text-white-50 d-block">Total Pendapatan (Selesai):</small>
        <h3 class="mb-0 fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-dark table-striped mb-0">
            <thead>
                <tr>
                    <th class="ps-4">PELANGGAN</th>
                    <th>PS</th>
                    <th>DURASI</th>
                    <th>TANGGAL</th>
                    <th class="text-end pe-4">HARGA</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $r)
                <tr>
                    <td class="ps-4">{{ $r->nama_pelanggan }}</td>
                    <td>{{ $r->playstation->nama_ps }}</td>
                    <td>{{ $r->durasi }} Menit</td>
                    <td>{{ date('d M Y, H:i', strtotime($r->jam_mulai)) }}</td>
                    <td class="text-end pe-4 text-warning fw-bold">Rp {{ number_format($r->total_harga) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-secondary">Belum ada riwayat transaksi selesai.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection