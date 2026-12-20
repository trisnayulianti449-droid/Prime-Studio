<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $fillable = [
        'booking_id', 'file_path', 'original_name',
        'pilihan_edit', 'pilihan_cetak', 'ukuran_cetak', 'jumlah_cetak',
    ];

    protected $casts = [
        'pilihan_edit' => 'boolean',
        'pilihan_cetak' => 'boolean',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}