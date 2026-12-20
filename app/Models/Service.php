<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'layanan_id', 'nama_layanan', 'kategori', 'deskripsi_layanan',
        'nama_paket', 'deskripsi_paket', 'gambar', 'harga', 'is_active',
    ];

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}