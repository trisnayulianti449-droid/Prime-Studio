<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $fillable = ['nama_layanan', 'kategori', 'deskripsi', 'gambar', 'is_active'];

    public function packages()
    {
        return $this->hasMany(Service::class, 'layanan_id');
    }
}