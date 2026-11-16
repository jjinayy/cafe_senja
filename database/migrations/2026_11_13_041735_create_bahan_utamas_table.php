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
        Schema::create('bahan_utama', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nama_normal');
            $table->enum('satuan', ['g', 'ml', 'pcs']);
            $table->decimal('stok', 14, 3)->default(0);
            $table->decimal('harga_per_satuan', 14, 4)->nullable();
            $table->timestamp('harga_diperbarui_pada')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bahan_utama');
    }
};
