<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Orderan extends Model
{
    use HasFactory;
    
    protected $table = 'orderan';

    protected $fillable = [
        'pelanggan_id',
        'kasir_id',
        'asal',
        'no_meja',
        'metode_bayar',
        'status',
        'subtotal',
        'service_charge',
        'pajak',
        'total'
    ];

    public function detail()
{
    return $this->hasMany(DetailOrderan::class);
}

public function pemakaian()
{
    return $this->hasMany(PemakaianBahan::class);
}

public function struk()
{
    return $this->hasOne(Struk::class);
}

public function pelanggan()
{
    return $this->belongsTo(User::class, 'pelanggan_id');
}

public function kasir()
{
    return $this->belongsTo(User::class, 'kasir_id');
}
    //
}
