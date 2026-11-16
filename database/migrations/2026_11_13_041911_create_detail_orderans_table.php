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
        Schema::create('detail_orderan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orderan_id')->constrained('orderan')->cascadeOnDelete();
            $table->foreignId('pilihan_menu_id')->constrained('pilihan_menu');
            $table->string('nama_menu');
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('harga_satuan');
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_orderan');
    }
};
