<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailOrderan extends Model
{
    protected $table = 'detail_orderans';

    protected $fillable = [ 'orderan_id', 'pilihan_menu_id', 'nama_menu', 'jumlah', 'harga_satuan', 'subtotal'
    ];


    //
}
