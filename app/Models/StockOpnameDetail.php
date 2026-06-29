<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOpnameDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'stock_opname_id',
        'product_id',
        'gudang',
        'bar',
        'stok_sistem',
        'stok_fisik',
        'selisih'
    ];

    public function stockOpname()
    {
        return $this->belongsTo(StockOpname::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // auto hitung selisih (opsional safety)
    public function getSelisihAttribute($value)
    {
        return $this->stok_fisik - $this->stok_sistem;
    }
}