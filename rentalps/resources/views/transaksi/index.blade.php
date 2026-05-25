@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📋 Data Rental Aktif</h2>
    <span class="badge bg-danger p-2" id="live-clock"></span>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
@endif

<div class="card shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-dark table-hover mb-0 align-middle">
            <thead class="bg-dark">
                <tr class="text-secondary">
                    <th class="ps-4">PELANGGAN</th>
                    <th>PLAYSTATION</th>
                    <th>SELESAI</th>
                    <th>SISA WAKTU</th>
                    <th class="text-center">AKSI / EXTEND</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $trx)
                <tr>
                    <td class="ps-4 fw-bold">{{ strtoupper($trx->nama_pelanggan) }}</td>
                    <td><span class="badge bg-primary px-3">{{ $trx->playstation->nama_ps }}</span></td>
                    <td class="text-secondary">{{ date('H:i', strtotime($trx->jam_selesai)) }}</td>
                    <td>
                        <div class="countdown fw-bold" data-id="{{ $trx->id }}" data-time="{{ date('c', strtotime($trx->jam_selesai)) }}">
                            --:--:--
                        </div>
                    </td>
                    <td class="text-center">
                        <form action="/transaksi/extend/{{ $trx->id }}" method="POST" class="d-inline-flex gap-1">
                            @csrf
                            <select name="durasi" class="form-select form-select-sm bg-dark text-white border-secondary" style="width: 85px;">
                                <option value="30">+30m</option>
                                <option value="60">+1j</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-info text-white">➕</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<audio id="alarm-sound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>

<script>
    function updateTimer() {
        document.querySelectorAll('.countdown').forEach(el => {
            const target = new Date(el.getAttribute('data-time')).getTime();
            const now = new Date().getTime();
            const distance = target - now;
            const trxId = el.getAttribute('data-id');

            if (distance <= 0) {
                el.innerHTML = "<span class='badge bg-danger blink'>WAKTU HABIS</span>";
                if (!el.getAttribute('data-notified')) {
                    document.getElementById('alarm-sound').play();
                    fetch(`/transaksi/auto-kosong/${trxId}`, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    });
                    el.setAttribute('data-notified', 'true');
                }
            } else {
                const h = Math.floor(distance / (1000 * 60 * 60)).toString().padStart(2, '0');
                const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60)).toString().padStart(2, '0');
                const s = Math.floor((distance % (1000 * 60)) / 1000).toString().padStart(2, '0');
                
                el.innerHTML = `<span class="${distance < 300000 ? 'text-danger blink' : 'text-success'}">${h}:${m}:${s}</span>`;
            }
        });
    }

    setInterval(updateTimer, 1000);

    // Jam Live di Pojok
    setInterval(() => {
        document.getElementById('live-clock').innerText = new Date().toLocaleTimeString('id-ID');
    }, 1000);
</script>

<style>
    .blink { animation: pulse 1s infinite; }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }
</style>
@endsection