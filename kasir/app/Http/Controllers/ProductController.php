<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang; // ⬅️ WAJIB

class ProductController extends Controller
{
    public function index()
    {
        $barangs = Barang::all();
        return view('barang.index', compact('barangs'));
    }
}
