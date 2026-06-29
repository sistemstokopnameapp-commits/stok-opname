<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailBarangMasuk extends Model
{
    protected $fillable = [
        'barang_masuk_id',
        'product_id',
        'qty_kirim',
        'qty_terima'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}