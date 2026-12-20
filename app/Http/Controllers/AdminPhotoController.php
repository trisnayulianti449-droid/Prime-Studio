<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Photo;
use App\Notifications\BookingStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPhotoController extends Controller
{
    public function index()
    {
        // Hanya booking yang sudah disetujui ke atas
        $bookings = Booking::with(['user', 'service', 'photos'])
            ->whereIn('status', ['disetujui', 'dikonfirmasi', 'diproses', 'foto_siap', 'selesai'])
            ->latest()
            ->get();

        return view('admin.photos_index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'service', 'photos']);
        return view('admin.photos_detail', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        $request->validate([
            'photos' => ['required', 'array', 'min:1'],
            'photos.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        foreach ($request->file('photos') as $file) {
            $path = $file->store('photos', 'local');
            $booking->photos()->create([
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
            ]);
        }

        $booking->update([
            'status' => 'foto_siap',
            'status_edit' => 'siap_diunduh',
            'status_editing' => 'siap_diunduh',
        ]);

        if ($booking->user) {
            $booking->user->notify(new BookingStatusNotification(
                $booking,
                'Foto Selesai & Siap Diunduh',
                'Foto booking ' . $booking->kode_booking . ' sudah siap diunduh melalui menu Penyimpanan Foto.'
            ));
        }

        return back()->with('success', 'Foto berhasil diunggah. Status otomatis Siap Diunduh.');
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status_edit' => ['required', 'in:belum_dikerjakan,sedang_diedit,selesai,siap_diunduh'],
            'metode_penyerahan' => ['nullable', 'in:ambil_tempat,kirim_grab'],
            'alamat_penyerahan' => ['nullable', 'string', 'max:500'],
        ]);

        $statusMap = [
            'belum_dikerjakan' => 'dikonfirmasi',
            'sedang_diedit' => 'diproses',
            'selesai' => 'diproses',
            'siap_diunduh' => 'foto_siap',
        ];

        $booking->update([
            'status_edit' => $data['status_edit'],
            'status_editing' => $data['status_edit'],
            'status' => $statusMap[$data['status_edit']] ?? $booking->status,
            'metode_penyerahan' => $data['metode_penyerahan'] ?? $booking->metode_penyerahan,
            'alamat_penyerahan' => $data['metode_penyerahan'] === 'kirim_grab'
                ? ($data['alamat_penyerahan'] ?? $booking->alamat_penyerahan)
                : null,
        ]);

        return back()->with('success', 'Status pengerjaan & penyerahan diperbarui.');
    }

    public function destroy(Photo $photo)
    {
        if ($photo->file_path && Storage::disk('local')->exists($photo->file_path)) {
            Storage::disk('local')->delete($photo->file_path);
        }
        $bookingId = $photo->booking_id;
        $photo->delete();

        return redirect()->route('admin.photos.show', $bookingId)->with('success', 'Foto dihapus.');
    }
}