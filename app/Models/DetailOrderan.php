<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailOrderan extends Model
{
    protected $table = 'detail_orderan';

    protected $fillable = [ 
        'orderan_id', 
        'pilihan_menu_id', 
        'nama_menu', 
        'jumlah', 
        'harga_satuan', 
        'subtotal'
    ];

    public function orderan()
    {
        return $this->belongsTo(Orderan::class);
    }

    public function pilihanMenu()
    {
        return $this->belongsTo(PilihanMenu::class);
    }
    //
}
