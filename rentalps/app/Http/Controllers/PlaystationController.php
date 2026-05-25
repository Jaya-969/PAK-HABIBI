<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Playstation;

class PlaystationController extends Controller
{
    public function index()
    {
        $data = Playstation::all();
        return view('playstation.index', compact('data'));
    }

    public function create()
    {
        return view('playstation.create');
    }

    public function store(Request $request)
    {
        Playstation::create([
            'nama_ps' => $request->nama_ps,
            'tipe' => $request->tipe,
            'status' => $request->status
        ]);

        return redirect('/playstation')
            ->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $data = Playstation::findOrFail($id);
        return view('playstation.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Playstation::findOrFail($id);

        $data->update([
            'nama_ps' => $request->nama_ps,
            'tipe' => $request->tipe,
            'status' => $request->status
        ]);

        return redirect('/playstation')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
{
    $data = Playstation::findOrFail($id);

    // cek apakah PS punya transaksi
    if ($data->transaksis()->count() > 0) {

        return redirect('/playstation')
            ->with(
                'error',
                'PS tidak bisa dihapus karena masih memiliki transaksi'
            );
    }

    $data->delete();

    return redirect('/playstation')
        ->with(
            'success',
            'Data berhasil dihapus'
        );
}
}