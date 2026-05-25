<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    protected $fillable = ['kode', 'nama'];

    public function classrooms() {
        return $this->hasMany(Classroom::class);
    }

    public function students() {
        return $this->hasMany(Student::class);
    }
}

