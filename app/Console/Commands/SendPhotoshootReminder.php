<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\User;
use App\Notifications\BookingStatusNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendPhotoshootReminder extends Command
{
    protected $signature = 'reminder:pemotretan';
    protected $description = 'Kirim notifikasi pengingat pemotretan 30 menit sebelum jadwal ke pelanggan dan admin';

    public function handle()
    {
        $now = Carbon::now();

        $bookings = Booking::with(['service', 'user', 'bookingServices'])
            ->whereIn('status', ['disetujui', 'dikonfirmasi'])
            ->whereNull('reminder_sent_at')
            ->whereDate('tanggal_booking', $now->toDateString())
            ->get();

        $count = 0;

        foreach ($bookings as $booking) {
            $jadwal = Carbon::parse($booking->tanggal_booking . ' ' . $booking->waktu_booking);
            $diffMinutes = $now->diffInMinutes($jadwal, false);

            if ($diffMinutes <= 30 && $diffMinutes >= 0) {
                $waktu = substr($booking->waktu_booking, 0, 5);

                $pesanPelanggan = 'Pengingat: sesi pemotretan Anda (' . $booking->kode_booking . ') akan dimulai 30 menit lagi pada pukul ' . $waktu . '. Mohon bersiap.';
                $pesanAdmin = 'Pengingat: sesi pemotretan ' . ($booking->nama_lengkap ?? '-') . ' (' . $booking->kode_booking . ') akan dimulai 30 menit lagi pada pukul ' . $waktu . '.';

                if ($booking->user) {
                    $booking->user->notify(new BookingStatusNotification(
                        $booking,
                        'Pengingat Pemotretan 30 Menit Lagi',
                        $pesanPelanggan
                    ));
                }

                $admins = User::where('role', 'admin')->get();
                foreach ($admins as $admin) {
                    $admin->notify(new BookingStatusNotification(
                        $booking,
                        'Pengingat Pemotretan 30 Menit Lagi',
                        $pesanAdmin
                    ));
                }

                $booking->update(['reminder_sent_at' => now()]);
                $count++;
            }
        }

        $this->info("Notifikasi pengingat pemotretan dikirim: {$count} booking.");
    }
}