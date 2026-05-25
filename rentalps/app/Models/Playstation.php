<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;

class Playstation extends Model
{
    protected $fillable = [
        'nama_ps',
        'tipe',
        'status'
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}