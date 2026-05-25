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
    Schema::create('transaction_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('transaction_id')
              ->constrained()
              ->cascadeOnDelete(); // [cite: 3]
        $table->foreignId('product_id')
              ->constrained()
              ->restrictOnDelete(); // [cite: 3]
        $table->unsignedBigInteger('harga'); // [cite: 3]
        $table->unsignedInteger('qty'); // [cite: 3]
        $table->unsignedBigInteger('subtotal'); // [cite: 3]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_items');
    }
};