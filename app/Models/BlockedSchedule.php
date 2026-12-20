<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlockedSchedule extends Model
{
    protected $fillable = ['tanggal', 'waktu_mulai', 'waktu_selesai', 'alasan'];
}