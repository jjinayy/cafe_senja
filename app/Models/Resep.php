<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    use HasFactory;

    protected $table = 'resep';

    protected $fillable = [
        'pilihan_menu_id',
        'bahan_utama_id',
        'takaran'
    ];

    public function pilihanMenu()
    {
        return $this->belongsTo(PilihanMEnu::class);
    }
    public function bahanUtama()
    {
        return $this->belongsTo(Bahanutama::class);
    }
    //
}
