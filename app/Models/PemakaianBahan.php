<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemakaianBahan extends Model
{
    use HasFactory;

    protected $table = 'pemakaian_bahan';

    public $timestamps = false;

    protected $fillable = ['orderan_id', 'bahan_utama_id', 'jumlah'];

    public function orderan()
    {
        return $this->belongsTo(Orderan::class);
    }

    public function bahanUtama()
    {
        return $this->belongsTo(BahanUtama::class);
    }
}