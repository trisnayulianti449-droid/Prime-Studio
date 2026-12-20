<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    /**
     * Mengunduh foto dari private storage dengan aman.
     */
    public function download(Request $request, Photo $photo)
    {
        // 1. Pastikan pengguna sudah login
        if (! Auth::check()) {
            abort(403, 'Akses ditolak. Silakan login terlebih dahulu.');
        }

        $booking = $photo->booking;

        // 2. Pastikan pengguna adalah admin atau pemilik booking
        if (! Auth::user()->isAdmin() && $booking->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak berhak mengunduh foto ini.');
        }

        // 3. Pastikan file benar-benar ada di private storage
        if (! $photo->file_path || ! Storage::disk('local')->exists($photo->file_path)) {
            abort(404, 'File foto tidak ditemukan di penyimpanan.');
        }

        // 4. Tentukan nama file unduhan (gunakan nama asli jika ada)
        $filename = $photo->original_name ?: basename($photo->file_path);

        // 5. Unduh file dari disk 'local' (private storage)
        return Storage::disk('local')->download($photo->file_path, $filename);
    }
}