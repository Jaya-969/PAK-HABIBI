<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts', [PostController::class,'index'])->name('post.index');

Route::get('/posts/create', [PostController::class,'create'])->name('post.create');

Route::get('/post',[PostController::class,'store'])->name('post.store');

Route::get('/pelanggan',[PelangganController::class,'index'])->name('pelanggan.index');

Route::get('/posts/jayy', [PostController::class, 'create'])->name('posts.create');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');

Route::get('/kokang', [PostController::class, 'store'])->name('posts.store');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');

Route::get('/pelanggan/lele', [PelangganController::class, 'lele'])->name('pelanggan.lele');
Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');

