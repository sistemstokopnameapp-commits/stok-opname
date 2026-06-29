<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'unit',
        'conversion_value',
        'min_stock',
        'current_stock'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}