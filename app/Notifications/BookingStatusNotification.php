<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingStatusNotification extends Notification
{
    use Queueable;

    protected Booking $booking;
    protected string $judul;
    protected string $pesan;

    public function __construct(Booking $booking, string $judul, string $pesan)
    {
        $this->booking = $booking;
        $this->judul = $judul;
        $this->pesan = $pesan;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->judul . ' - Prime Studio')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line($this->pesan)
            ->line('Kode Booking: ' . $this->booking->kode_booking)
            ->line('Status Saat Ini: ' . str_replace('_', ' ', $this->booking->status))
            ->action('Lihat Riwayat Booking', route('pelanggan.booking.index'))
            ->line('Terima kasih telah menggunakan Prime Studio.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'booking_id' => $this->booking->id,
            'kode_booking' => $this->booking->kode_booking,
            'status' => $this->booking->status,
            'judul' => $this->judul,
            'pesan' => $this->pesan,
        ];
    }
}