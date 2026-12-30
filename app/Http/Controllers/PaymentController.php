<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function create(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        if (! in_array($booking->status, ['disetujui', 'dikonfirmasi'])) {
            return redirect()->route('pelanggan.booking.index')
                ->withErrors(['booking' => 'Pembayaran hanya dapat dilakukan setelah booking disetujui admin.']);
        }

        $booking->load(['service', 'bookingServices', 'payment']);
        return view('pelanggan.payment_create', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        if (! in_array($booking->status, ['disetujui', 'dikonfirmasi'])) {
            return redirect()->route('pelanggan.booking.index')
                ->withErrors(['booking' => 'Booking belum disetujui atau sudah diproses.']);
        }

        $data = $request->validate([
            'metode_pembayaran' => ['required', 'in:cash,transfer'],
            'jumlah_bayar' => ['required', 'numeric', 'min:1'],
            'bukti_transfer' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'mimetypes:image/jpeg,image/png,application/pdf', 'max:2048'],
        ], [
            'metode_pembayaran.required' => 'Pilih metode pembayaran.',
            'metode_pembayaran.in' => 'Metode pembayaran hanya Cash atau Transfer.',
            'jumlah_bayar.required' => 'Jumlah bayar wajib diisi.',
            'jumlah_bayar.min' => 'Jumlah bayar tidak valid.',
            'bukti_transfer.mimes' => 'Format bukti harus JPG, JPEG, PNG, atau PDF.',
            'bukti_transfer.mimetypes' => 'File bukti transfer tidak valid. Harus berupa gambar atau PDF asli.',
            'bukti_transfer.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        if ($data['metode_pembayaran'] === 'transfer' && ! $request->hasFile('bukti_transfer')) {
            return back()->withInput()->withErrors([
                'bukti_transfer' => 'Bukti transfer wajib diunggah untuk metode Transfer.'
            ]);
        }

        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $mime = $file->getMimeType();

            if (! in_array($mime, ['image/jpeg', 'image/png', 'application/pdf'])) {
                return back()->withInput()->withErrors([
                    'bukti_transfer' => 'File bukti transfer harus berupa gambar JPG/PNG atau PDF asli.'
                ]);
            }

            if (in_array($mime, ['image/jpeg', 'image/png'])) {
                if (@getimagesize($file->getRealPath()) === false) {
                    return back()->withInput()->withErrors([
                        'bukti_transfer' => 'File gambar bukti transfer tidak valid.'
                    ]);
                }
            }
        }

        $path = optional(Payment::where('booking_id', $booking->id)->first())->bukti_transfer_path;

        if ($request->hasFile('bukti_transfer')) {
            if ($path && Storage::disk('local')->exists($path)) {
                Storage::disk('local')->delete($path);
            }
            $path = $request->file('bukti_transfer')->store('payments', 'local');
        }

        Payment::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'tanggal_pembayaran' => now(),
                'jumlah_bayar' => $data['jumlah_bayar'],
                'metode_pembayaran' => $data['metode_pembayaran'],
                'status_pembayaran' => 'menunggu',
                'bukti_transfer_path' => $path,
            ]
        );

        return redirect()->route('pelanggan.booking.index')
            ->with('success', 'Bukti pembayaran berhasil diunggah. Silakan tunggu konfirmasi admin. Struk dapat diakses setelah pembayaran diverifikasi.');
    }

    public function receipt(Booking $booking)
    {
        $user = Auth::user();

        if (! $user->isAdmin() && $booking->user_id !== $user->id) {
            abort(403, 'Akses ditolak.');
        }

        $booking->load(['user', 'service', 'bookingServices', 'payment']);

        if (! $user->isAdmin()) {
            if (! $booking->payment) {
                return redirect()->route('pelanggan.booking.index')
                    ->withErrors(['struk' => 'Struk belum tersedia. Silakan lakukan pembayaran terlebih dahulu.']);
            }

            if ($booking->payment->status_pembayaran !== 'terverifikasi') {
                return redirect()->route('pelanggan.booking.index')
                    ->withErrors(['struk' => 'Struk belum tersedia. Menunggu konfirmasi admin.']);
            }
        }

        return view('pelanggan.receipt', compact('booking'));
    }

    public function showBukti(Payment $payment)
    {
        $user = Auth::user();

        if (! $user->isAdmin() && $payment->booking->user_id !== $user->id) {
            abort(403, 'Akses ditolak.');
        }

        if (! $payment->bukti_transfer_path || ! Storage::disk('local')->exists($payment->bukti_transfer_path)) {
            abort(404, 'File bukti pembayaran tidak ditemukan.');
        }

        $path = $payment->bukti_transfer_path;
        $mime = Storage::disk('local')->mimeType($path);

        return response()->file(Storage::disk('local')->path($path), [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
        ]);
    }
}