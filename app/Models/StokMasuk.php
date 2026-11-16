<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokMasuk extends Model
{
    use HasFactory;

    protected $table = 'stok_masuk';

    protected $fillable = [
        'tanggal',
        'bahan_utama_id',
        'jumlah',
        'manajer_id'
    ];

    protected $casts = [
        'tanggal' => 'date'
    ];

    public function bahanUtama()
    {
        return $this->belongsTo(BahanUtama::class);
    }

    public function manajer()
    {
        return $this->belongsTo(User::class, 'manajer_id');
    }
    //
}
