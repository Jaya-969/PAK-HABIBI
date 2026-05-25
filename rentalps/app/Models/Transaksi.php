<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'playstation_id', 'nama_pelanggan', 'durasi', 
        'jam_mulai', 'jam_selesai', 'total_harga'
    ];

    public function playstation() {
        return $this->belongsTo(Playstation::class);
    }
}