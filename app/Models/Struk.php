<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Struk extends Model
{
    use HasFactory;

    protected $table = 'struk';

    protected $fillable = [
        'orderan_id',
        'nomor'
    ];

    public function orderan()
    {
        return $this->belongsTo(Orderan::class);
    }
}
