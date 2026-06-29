<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPengiriman extends Model
{
    protected $table = 'detail_pengirimans';

    protected $fillable = [
        'pengiriman_id',
        'product_id',
        'qty'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function pengiriman()
    {
        return $this->belongsTo(
            PengirimanBarang::class,
            'pengiriman_id'
        );
    }
}