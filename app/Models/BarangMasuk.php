<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $fillable = [
        'pengiriman_id',
        'crew_id',
        'tanggal_terima',
        'keterangan'
    ];

    public function pengiriman()
    {
        return $this->belongsTo(
            PengirimanBarang::class,
            'pengiriman_id'
        );
    }

    public function details()
    {
        return $this->hasMany(
            DetailBarangMasuk::class
        );
    }
}
