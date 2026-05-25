<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'nis','nama','jenis_kelamin','tanggal_lahir',
        'major_id','classroom_id','alamat','no_hp','status'
    ];

    public function major() {
        return $this->belongsTo(Major::class);
    }

    public function classroom() {
        return $this->belongsTo(Classroom::class);
    }
}

