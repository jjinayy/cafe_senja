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
        Schema::create('pemakaian_bahan', function (Blueprint $table) {
            $table->id();
            $table->foreignid('orderan_id')->constrained('orderan')->cascadeOnDelete();
            $table->foreignId('bahan_utama_id')->constrained('bahan_utama');
            $table->decimal('jumlah', 14, 3);
            $table->unique(['orderan_id', 'bahan_utama_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemakaian_bahan');
    }
};
