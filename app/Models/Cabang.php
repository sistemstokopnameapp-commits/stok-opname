<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cabang extends Model
{
    protected $fillable = [
        'nama',
        'alamat'
    ];

    public function stocks()
    {
        return $this->hasMany(StockCabang::class);
    }
}
