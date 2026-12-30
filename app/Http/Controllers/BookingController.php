<?php

namespace App\Http\Controllers;

use App\Models\BlockedSchedule;
use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Service;
use App\Models\User;
use App\Notifications\BookingStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    private function portfolioItems(): array
    {
        $fallback = 'images/prime-studio.jpeg';

        $items = [
            ['title' => 'Prewedding Elegan', 'category' => 'Prewedding', 'image' => 'images/prewedding.jpeg'],
            ['title' => 'Wisuda Bahagia', 'category' => 'Wisuda', 'image' => 'images/wisuda.jpeg'],
            ['title' => 'Maternity Hangat', 'category' => 'Maternity', 'image' => 'images/maternity.jpeg'],
            ['title' => 'Keluarga Ceria', 'category' => 'Keluarga', 'image' => 'images/keluarga.jpeg'],
            ['title' => 'Foto Grup Kompak', 'category' => 'Grup', 'image' => 'images/grup.jpeg'],
            ['title' => 'Personal Profesional', 'category' => 'Personal', 'image' => 'images/personal.jpeg'],
        ];

        foreach ($items as &$item) {
            if (! is_file(public_path($item['image']))) {
                $item['image'] = $fallback;
            }
        }

        return $items;
    }

    public function dashboard()
    {
        $bookings = Auth::user()->bookings()
            ->with(['service', 'payment', 'photos', 'bookingServices'])
            ->latest()
            ->get();

        $totalBooking = $bookings->count();

        $bookingDisetujui = $bookings->filter(function ($b) {
            return in_array($b->status, ['disetujui', 'dikonfirmasi', 'diproses', 'foto_siap', 'selesai']);
        })->count();

        $fotoSelesai = $bookings->filter(function ($b) {
            return in_array($b->status, ['foto_siap', 'selesai'])
                || in_array($b->status_edit, ['selesai', 'siap_diunduh']);
        })->count();

        $portfolio = $this->portfolioItems();

        return view('pelanggan.dashboard', compact(
            'bookings', 'totalBooking', 'bookingDisetujui', 'fotoSelesai', 'portfolio'
        ));
    }

    public function profil()
    {
        return view('pelanggan.profil');
    }

    public function layanan()
    {
        $layanans = Layanan::with(['packages' => function ($q) {
                $q->where('is_active', true)->orderBy('harga');
            }])
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        return view('pelanggan.layanan', compact('layanans'));
    }

    public function galeri()
    {
        $portfolio = $this->portfolioItems();
        return view('pelanggan.galeri', compact('portfolio'));
    }

    public function create(Request $request)
    {
        $allServices = Service::where('is_active', true)->orderBy('id')->get();
        $layananList = $allServices->pluck('nama_layanan')->unique()->values();

        $selectedLayanan = $request->query('layanan');
        if (! $selectedLayanan && $request->query('service_id')) {
            $found = $allServices->firstWhere('id', $request->query('service_id'));
            if ($found) {
                $selectedLayanan = $found->nama_layanan;
            }
        }
        if (! $selectedLayanan && $layananList->isNotEmpty()) {
            $selectedLayanan = $layananList->first();
        }

        $services = $selectedLayanan
            ? $allServices->where('nama_layanan', $selectedLayanan)->values()
            : collect();

        $blockedSchedules = BlockedSchedule::where('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->get()
            ->map(function ($bs) {
                return [
                    'tanggal' => $bs->tanggal,
                    'waktu_mulai' => $bs->waktu_mulai ? substr($bs->waktu_mulai, 0, 5) : null,
                    'waktu_selesai' => $bs->waktu_selesai ? substr($bs->waktu_selesai, 0, 5) : null,
                    'alasan' => $bs->alasan,
                ];
            })
            ->values();

        $bookedSchedules = Booking::with(['service'])
            ->whereNotIn('status', ['ditolak', 'dibatalkan'])
            ->where('tanggal_booking', '>=', now()->toDateString())
            ->orderBy('tanggal_booking')
            ->get()
            ->map(function ($b) {
                return [
                    'tanggal' => $b->tanggal_booking,
                    'waktu' => substr($b->waktu_booking, 0, 5),
                    'kode' => $b->kode_booking,
                    'layanan' => optional($b->service)->nama_layanan ?? 'Prime Studio',
                ];
            })
            ->values();

        return view('pelanggan.booking_create', compact(
            'allServices',
            'layananList',
            'selectedLayanan',
            'services',
            'blockedSchedules',
            'bookedSchedules'
        ));
    }

    public function store(Request $request)
    {
        $paketInput = (array) $request->input('paket', []);
        $paketTerpilih = array_values(array_filter($paketInput, fn ($item) => ! empty($item['service_id'])));
        $request->merge(['paket' => $paketTerpilih]);

        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'no_whatsapp' => ['required', 'regex:/^[0-9]+$/', 'max:25'],
            'email_pelanggan' => ['required', 'email', 'max:100'],
            'tanggal_booking' => ['required', 'date', 'after_or_equal:today'],
            'waktu_booking' => ['required', 'date_format:H:i'],
            'metode_pembayaran_pilihan' => ['required', 'in:transfer,cash'],
            'paket' => ['required', 'array', 'min:1'],
            'paket.*.service_id' => ['required', 'exists:services,id'],
            'paket.*.jumlah' => ['required', 'integer', 'min:1'],
            'paket.*.opsi_background' => ['required', 'in:standar,tambah_bg,custom_bg'],
            'paket.*.catatan_background' => ['nullable', 'string', 'max:255'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka.',
            'email_pelanggan.required' => 'Email wajib diisi.',
            'email_pelanggan.email' => 'Format email tidak valid.',
            'tanggal_booking.required' => 'Tanggal booking wajib dipilih.',
            'tanggal_booking.after_or_equal' => 'Tanggal booking tidak boleh sebelum hari ini.',
            'waktu_booking.required' => 'Waktu booking wajib diisi.',
            'metode_pembayaran_pilihan.required' => 'Metode pembayaran wajib dipilih.',
            'metode_pembayaran_pilihan.in' => 'Metode pembayaran hanya Cash atau Transfer.',
            'paket.required' => 'Pilih minimal satu paket foto.',
            'paket.min' => 'Pilih minimal satu paket foto.',
        ]);

        $blocked = BlockedSchedule::where('tanggal', $data['tanggal_booking'])->get();
        foreach ($blocked as $b) {
            if (! $b->waktu_mulai || ! $b->waktu_selesai) {
                return back()->withInput()->withErrors(['tanggal_booking' => 'Tanggal tersebut diblokir oleh admin. Alasan: ' . ($b->alasan ?? '-')]);
            }
            if ($data['waktu_booking'] >= substr($b->waktu_mulai, 0, 5) && $data['waktu_booking'] <= substr($b->waktu_selesai, 0, 5)) {
                return back()->withInput()->withErrors(['waktu_booking' => 'Jam tersebut diblokir oleh admin. Alasan: ' . ($b->alasan ?? '-')]);
            }
        }

        $bentrok = Booking::where('tanggal_booking', $data['tanggal_booking'])
            ->where('waktu_booking', $data['waktu_booking'] . ':00')
            ->whereNotIn('status', ['ditolak', 'dibatalkan'])
            ->exists();

        if ($bentrok) {
            return back()->withInput()->withErrors(['waktu_booking' => 'Jadwal pada tanggal dan jam tersebut sudah dibooking. Silakan pilih waktu lain.']);
        }

        $total = 0;
        $items = [];

        foreach ($data['paket'] as $p) {
            $service = Service::findOrFail($p['service_id']);
            $jumlah = (int) $p['jumlah'];
            $biayaBg = in_array($p['opsi_background'], ['tambah_bg', 'custom_bg']) ? 50000 : 0;
            $subtotal = ($service->harga + $biayaBg) * $jumlah;
            $total += $subtotal;

            $items[] = [
                'service_id' => $service->id,
                'nama_paket' => $service->nama_layanan . ' - ' . $service->nama_paket,
                'harga' => $service->harga,
                'jumlah' => $jumlah,
                'opsi_background' => $p['opsi_background'],
                'biaya_background' => $biayaBg,
                'catatan_background' => $p['catatan_background'] ?? null,
                'subtotal' => $subtotal,
            ];
        }

        $firstServiceId = $items[0]['service_id'];

        do {
            $kode = 'PS-' . date('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Booking::where('kode_booking', $kode)->exists());

        $ringkasanCatatanBg = collect($items)->pluck('catatan_background')->filter()->implode(' | ');

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'service_id' => $firstServiceId,
            'nama_lengkap' => $data['nama_lengkap'],
            'no_whatsapp' => $data['no_whatsapp'],
            'email_pelanggan' => $data['email_pelanggan'],
            'kode_booking' => $kode,
            'tanggal_booking' => $data['tanggal_booking'],
            'waktu_booking' => $data['waktu_booking'] . ':00',
            'sumber_booking' => 'online',
            'status' => 'menunggu',
            'catatan_background' => $ringkasanCatatanBg ?: null,
            'total_transaksi' => $total,
            'status_transaksi' => 'belum_bayar',
            'metode_pembayaran_pilihan' => $data['metode_pembayaran_pilihan'],
            'metode_penyerahan' => null,
            'alamat_penyerahan' => null,
            'status_edit' => 'belum_dikerjakan',
            'status_editing' => 'belum_dikerjakan',
        ]);

        foreach ($items as $item) {
            $booking->bookingServices()->create($item);
        }

        // Notifikasi ke pelanggan
        if ($booking->user) {
            $booking->user->notify(new BookingStatusNotification(
                $booking,
                'Booking Berhasil Dibuat',
                'Booking Anda dengan kode ' . $booking->kode_booking . ' pada ' . $booking->tanggal_booking . ' pukul ' . substr($booking->waktu_booking, 0, 5) . ' berhasil dibuat dan menunggu persetujuan admin.'
            ));
        }

        // Notifikasi ke semua admin
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new BookingStatusNotification(
                $booking,
                'Booking Baru Masuk',
                'Booking baru dari ' . $booking->nama_lengkap . ' (' . $booking->kode_booking . ') pada ' . $booking->tanggal_booking . ' pukul ' . substr($booking->waktu_booking, 0, 5) . ' menunggu persetujuan.'
            ));
        }

        return redirect()->route('pelanggan.booking.index')
            ->with('success', 'Booking berhasil dibuat! Kode Booking Anda: ' . $booking->kode_booking);
    }

    public function index()
    {
        $bookings = Auth::user()->bookings()
            ->with(['service', 'payment', 'photos', 'bookingServices'])
            ->latest()
            ->get();

        return view('pelanggan.booking_index', compact('bookings'));
    }

    public function photos(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $booking->load(['service', 'photos', 'bookingServices']);
        return view('pelanggan.photos_index', compact('booking'));
    }

    public function penyimpanan()
    {
        $bookings = Auth::user()->bookings()
            ->with(['service', 'payment', 'photos', 'bookingServices'])
            ->whereIn('status', ['disetujui', 'dikonfirmasi', 'diproses', 'foto_siap', 'selesai'])
            ->latest()
            ->get();

        return view('pelanggan.penyimpanan', compact('bookings'));
    }

    public function updatePenyerahan(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        if (! in_array($booking->status, ['disetujui', 'dikonfirmasi', 'diproses', 'foto_siap', 'selesai'])) {
            return back()->withErrors(['penyerahan' => 'Metode penyerahan hanya dapat ditentukan setelah booking disetujui.']);
        }

        $data = $request->validate([
            'metode_penyerahan' => ['required', 'in:ambil_tempat,kirim_grab'],
            'alamat_penyerahan' => ['nullable', 'string', 'max:500'],
        ], [
            'metode_penyerahan.required' => 'Pilih metode penyerahan hasil foto.',
        ]);

        if ($data['metode_penyerahan'] === 'kirim_grab' && empty($data['alamat_penyerahan'])) {
            return back()->withInput()->withErrors(['alamat_penyerahan' => 'Alamat pengiriman wajib diisi jika memilih Kirim via Grab.']);
        }

        $booking->update([
            'metode_penyerahan' => $data['metode_penyerahan'],
            'alamat_penyerahan' => $data['metode_penyerahan'] === 'kirim_grab' ? $data['alamat_penyerahan'] : null,
        ]);

        return back()->with('success', 'Metode penyerahan berhasil disimpan.');
    }
}