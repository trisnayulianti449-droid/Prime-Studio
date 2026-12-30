<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'service_id',
        'nama_lengkap',
        'no_whatsapp',
        'email_pelanggan',
        'kode_booking',
        'tanggal_booking',
        'waktu_booking',
        'sumber_booking',
        'status',
        'alasan_penolakan',
        'catatan_background',
        'catatan_tambahan',
        'tambahan_layanan',
        'total_transaksi',
        'status_transaksi',
        'metode_pembayaran_pilihan',
        'metode_penyerahan',
        'alamat_penyerahan',
        'status_edit',
        'status_editing',
        'reminder_sent_at',
        'tanggal_mulai_pengerjaan',
        'target_selesai',
        'status_cetak',
        'tanggal_kirim_digital',
        'tanggal_pemberitahuan_cetak',
        'tanggal_pengambilan_cetak',
        'status_digital',
    ];

    protected $casts = [
        'tambahan_layanan' => 'array',
        'reminder_sent_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function bookingServices()
    {
        return $this->hasMany(BookingService::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }
}