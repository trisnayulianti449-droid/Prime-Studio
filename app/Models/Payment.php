<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'booking_id', 'tanggal_pembayaran', 'jumlah_bayar',
        'metode_pembayaran', 'status_pembayaran', 'bukti_transfer_path',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}