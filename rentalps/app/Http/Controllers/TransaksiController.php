<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Playstation;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index() {
        $data = Transaksi::with('playstation')->latest()->get();
        return view('transaksi.index', compact('data'));
    }

    public function create() {
        $ps = Playstation::where('status', 'kosong')->get();
        return view('transaksi.create', compact('ps'));
    }

    public function store(Request $request) {
        $menit = (int)$request->durasi;
        $total = ($menit / 60) * 5000;
        $mulai = now();
        $selesai = now()->addMinutes($menit);

        Transaksi::create([
            'playstation_id' => $request->playstation_id,
            'nama_pelanggan' => $request->nama_pelanggan,
            'durasi' => $menit,
            'jam_mulai' => $mulai,
            'jam_selesai' => $selesai,
            'total_harga' => $total
        ]);

        Playstation::find($request->playstation_id)->update(['status' => 'dipakai']);
        return redirect('/transaksi')->with('success', 'Rental Dimulai!');
    }

    public function extend(Request $request, $id) {
        $trx = Transaksi::findOrFail($id);
        $menit = (int)$request->durasi;
        $selesaiBaru = Carbon::parse($trx->jam_selesai)->addMinutes($menit);
        
        $trx->update([
            'durasi' => $trx->durasi + $menit,
            'jam_selesai' => $selesaiBaru,
            'total_harga' => $trx->total_harga + (($menit / 60) * 5000)
        ]);
        return back()->with('success', 'Waktu Ditambah!');
    }

    public function autoKosong($id) {
        $trx = Transaksi::find($id);
        if($trx) {
            Playstation::where('id', $trx->playstation_id)->update(['status' => 'kosong']);
            return response()->json(['status' => 'ok']);
        }
    }

    public function riwayat()
    {
        // Ambil transaksi yang jam_selesai-nya sudah lewat dari sekarang
        $riwayat = Transaksi::with('playstation')
                    ->where('jam_selesai', '<', now())
                    ->latest()
                    ->get();
                    
        $totalPendapatan = $riwayat->sum('total_harga');

        return view('transaksi.riwayat', compact('riwayat', 'totalPendapatan'));
    }
}