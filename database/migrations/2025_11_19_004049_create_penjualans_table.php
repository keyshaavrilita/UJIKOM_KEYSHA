<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->date('TanggalPenjualan');
            $table->unsignedBigInteger('pelanggan_id');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('TotalHarga', 10, 2);
            $table->decimal('diskon', 5, 2)->nullable();
            $table->decimal('tunai', 12, 2);
            $table->decimal('kembalian', 12, 2);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
