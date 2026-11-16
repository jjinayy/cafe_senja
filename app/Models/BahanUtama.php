<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BahanUtama extends Model
{ 
    use HasFactory;

    protected $table = 'bahan_utama';

    protected $fillable = [ 
        'nama', 'satuan', 'stok', 'batas_minimum', 
        'harga_per_satuan', 'harga_diperbarui_pada',
    ];

    protected $casts = ['harga_diperbarui_pada' => 'datetime'];

    //Nama yang hanya beda huruf besar/kecil atau spasi di awal/akhir dianggap sama
    public static function normalkanNama(string $nama): string
    {
        return mb_strtolower(trim($nama));
    }

    protected static function booted(): void
    {
        static::saving(function (self $bahan) {
            $bahan->nama_normal = self::normalkanNama($bahan->nama);
        });
    }

    //Menipis: stok sama dengan atau kurang dari batas minimum.
    public function scopeMenipis($query)
    {
        return $query->whereColumn('stok', '<=', 'batas_minimum');
    }

    public function resep()
    {
        return $this->hasMany(Resep::class);
    }
}

