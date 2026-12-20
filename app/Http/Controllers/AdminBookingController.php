<?php

namespace App\Http\Controllers;

use App\Models\BlockedSchedule;
use App\Models\Booking;
use App\Models\Payment;
use App\Notifications\BookingStatusNotification;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'service', 'payment', 'bookingServices', 'photos'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bookings = $query->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'service', 'bookingServices', 'payment', 'photos']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Booking $booking)
    {
        if ($booking->status !== 'menunggu') {
            return back()->with('success', 'Status booking sudah diproses sebelumnya.');
        }

        $booking->update([
            'status' => 'disetujui',
            'alasan_penolakan' => null,
        ]);

        if ($booking->user) {
            $booking->user->notify(new BookingStatusNotification(
                $booking,
                'Booking Disetujui',
                'Booking Anda ' . $booking->kode_booking . ' telah disetujui admin. Silakan lanjutkan pembayaran.'
            ));
        }

        return back()->with('success', 'Booking ' . $booking->kode_booking . ' disetujui.');
    }

    public function reject(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'max:500'],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
        ]);

        if ($booking->status !== 'menunggu') {
            return back()->with('success', 'Status booking sudah diproses sebelumnya.');
        }

        $booking->update([
            'status' => 'ditolak',
            'alasan_penolakan' => $data['alasan_penolakan'],
        ]);

        if ($booking->user) {
            $booking->user->notify(new BookingStatusNotification(
                $booking,
                'Booking Ditolak',
                'Booking Anda ' . $booking->kode_booking . ' ditolak. Alasan: ' . $data['alasan_penolakan']
            ));
        }

        return back()->with('success', 'Booking ' . $booking->kode_booking . ' ditolak.');
    }

    public function confirmPayment(Payment $payment)
    {
        $payment->update([
            'status_pembayaran' => 'terverifikasi',
            'tanggal_pembayaran' => $payment->tanggal_pembayaran ?? now(),
        ]);

        $booking = $payment->booking;
        $booking->update([
            'status' => $booking->status === 'disetujui' ? 'dikonfirmasi' : $booking->status,
            'status_transaksi' => 'lunas',
        ]);

        if ($booking->user) {
            $booking->user->notify(new BookingStatusNotification(
                $booking,
                'Pembayaran Dikonfirmasi',
                'Pembayaran booking ' . $booking->kode_booking . ' telah dikonfirmasi admin.'
            ));
        }

        return back()->with('success', 'Pembayaran booking ' . $booking->kode_booking . ' dikonfirmasi.');
    }

    public function rejectPayment(Payment $payment)
    {
        $payment->update(['status_pembayaran' => 'ditolak']);
        $booking = $payment->booking;
        if ($booking->status === 'dikonfirmasi') {
            $booking->update(['status' => 'disetujui', 'status_transaksi' => 'belum_bayar']);
        }
        return back()->with('success', 'Bukti pembayaran booking ' . $booking->kode_booking . ' ditolak.');
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => ['required', 'in:diproses,foto_siap,selesai,dibatalkan,dikonfirmasi'],
            'status_edit' => ['nullable', 'in:belum_dikerjakan,sedang_diedit,selesai,siap_diunduh'],
        ]);

        $booking->update([
            'status' => $data['status'],
            'status_edit' => $data['status_edit'] ?? $booking->status_edit,
            'status_editing' => $data['status_edit'] ?? $booking->status_editing,
        ]);

        if ($booking->user) {
            $booking->user->notify(new BookingStatusNotification(
                $booking,
                'Status Booking Diperbarui',
                'Status booking ' . $booking->kode_booking . ' kini: ' . str_replace('_', ' ', $data['status'])
            ));
        }

        return back()->with('success', 'Status booking diperbarui.');
    }

    public function blockedIndex()
    {
        $blockedSchedules = BlockedSchedule::orderBy('tanggal', 'desc')->get();
        return view('admin.blocked_index', compact('blockedSchedules'));
    }

    public function blockedStore(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'waktu_mulai' => ['nullable', 'date_format:H:i'],
            'waktu_selesai' => ['nullable', 'date_format:H:i', 'after_or_equal:waktu_mulai'],
            'alasan' => ['nullable', 'string', 'max:255'],
        ]);

        if (($data['waktu_mulai'] ?? null) xor ($data['waktu_selesai'] ?? null)) {
            return back()->withInput()->withErrors(['waktu_mulai' => 'Isi waktu mulai dan selesai keduanya atau kosongkan.']);
        }

        BlockedSchedule::create([
            'tanggal' => $data['tanggal'],
            'waktu_mulai' => $data['waktu_mulai'] ?? null,
            'waktu_selesai' => $data['waktu_selesai'] ?? null,
            'alasan' => $data['alasan'] ?? null,
        ]);

        return back()->with('success', 'Jadwal berhasil diblokir.');
    }

    public function blockedDestroy(BlockedSchedule $blockedSchedule)
    {
        $blockedSchedule->delete();
        return back()->with('success', 'Jadwal blokir dihapus.');
    }
}