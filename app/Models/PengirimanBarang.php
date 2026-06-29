<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengirimanBarang extends Model
{
    protected $fillable = [
        'nomor_surat',
        'tujuan',
        'tanggal_kirim',
        'status',
        'created_by'
    ];

    public function details()
{
    return $this->hasMany(
        DetailPengiriman::class,
        'pengiriman_id'
    );
}

public function user()
{
    return $this->belongsTo(User::class, 'created_by');
}
}