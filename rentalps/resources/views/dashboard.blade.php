@extends('layouts.app')

@section('content')
<h2 class="mb-4">📊 Dashboard Statistik</h2>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card p-4 border-start border-primary border-5">
            <h6 class="text-secondary">TOTAL UNIT PS</h6>
            <h2 class="fw-bold">{{ $totalPS }} <small class="fs-6 text-secondary">Unit</small></h2>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card p-4 border-start border-success border-5">
            <h6 class="text-secondary">PS TERSEDIA</h6>
            <h2 class="fw-bold text-success">{{ $psKosong }} <small class="fs-6 text-secondary">Ready</small></h2>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card p-4 border-start border-danger border-5">
            <h6 class="text-secondary">PS SEDANG MAIN</h6>
            <h2 class="fw-bold text-danger">{{ $psDipakai }} <small class="fs-6 text-secondary">Active</small></h2>
        </div>
    </div>
</div>

<div class="card p-4 mt-2">
    <h5>Aksi Cepat</h5>
    <div class="d-flex gap-2">
        <a href="/transaksi/create" class="btn btn-success">Mulai Rental Baru</a>
        <a href="/transaksi" class="btn btn-outline-light">Lihat Semua Transaksi</a>
    </div>
</div>
@endsection