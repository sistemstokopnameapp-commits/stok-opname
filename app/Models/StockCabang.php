<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockCabang extends Model
{
    protected $fillable = [
        'cabang_id',
        'product_id',
        'stock',
        'min_stock'
    ];

    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
