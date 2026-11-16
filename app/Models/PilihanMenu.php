<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class PilihanMenu extends Model
{
    use HasFactory;

    protected $table = 'pilihan_menu';

    protected $fillable = [
        'nama',
        'kategori',
        'harga_jual',
        'aktif',
        'status_stok'
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'harga_jual' => 'integer'
    ];

    public function resep()
    {
        return $this->hasMany(Resep::class);
    }

    // PilihanMenu::aktif()->get() hanya mengambil menu yang aktif
    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    // HP = jumlah (takaran x harga bahan per satuan dasar). null bila resep kosong atau ada bahan tanpa harga.
    public function hitungHPP(): ?float
    {
        $resep = [];
        $harga = [];
        foreach ($this->resep as $r) {
            $resep[$r->bahan_utama_id] = (float) $r->takaran;
            $harga[$r->bahan_utama_id] = $r->bahanUtama->harga_per_satuan !== null 
                ? (float) $r->bahanUtama->harga_per_satuan
                : null;
        }
        return \App\Support\Hpp::hitung($resep, $harga);
    }
        
}