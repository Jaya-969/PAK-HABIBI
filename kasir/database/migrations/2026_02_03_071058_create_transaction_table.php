<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->string('no_transaksi')->unique(); // [cite: 2]
        $table->dateTime('tanggal'); // [cite: 2]
        $table->string('nama_kasir'); // [cite: 2]
        $table->unsignedBigInteger('total'); // [cite: 2]
        $table->unsignedBigInteger('uang_bayar'); // [cite: 2]
        $table->unsignedBigInteger('kembalian'); // [cite: 3]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};