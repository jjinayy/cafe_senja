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
    Schema::create('orderan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pelanggan_id')->nullable()->constrained('users');
        $table->foreignId('kasir_id')->nullable()->constrained('users');
        $table->enum('asal', ['kasir', 'apk']);
        $table->unsignedTinyInteger('no_meja');
        $table->enum('metode_bayar', ['tunai', 'qris']);
        $table->enum('status', ['baru', 'diproses', 'selesai', 'dibatalkan'])->default('baru');
        $table->unsignedBigInteger('subtotal');
        $table->unsignedBigInteger('service_charge');
        $table->unsignedBigInteger('pajak');
        $table->unsignedBigInteger('total');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orderan');
    }
};
