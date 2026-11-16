<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemakaianBahan extends Model
{
    use HasFactory;

    protected $table = 'pemakaian_bahan';

    protected $fillable = [
        'orderan_id',
        'bahan_utama_id',
        'jumlah'
    ];

    //Tabel pemakaian_bahan tidak punya created_at dan updated_at.
    public $timestamps = false;

    public function orderan()
    {
        return $this->belongsTo(Orderan::class);
    }

    public function bahanUtama()
    {
        return $this->belongsTo(BahanUtama::class);
    }
}
