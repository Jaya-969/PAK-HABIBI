<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'no_transaksi',
        'tanggal',
        'nama_kasir',
        'total',
        'uang_bayar',
        'kembalian', 
    ];  
    
    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }   
}
