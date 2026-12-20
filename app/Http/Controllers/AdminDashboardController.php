<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Ringkasan Operasional
        $totalBooking = Booking::count();
        $menunggu = Booking::where('status', 'menunggu')->count();
        $disetujui = Booking::whereIn('status', ['disetujui', 'dikonfirmasi'])->count();
        $ditolak = Booking::where('status', 'ditolak')->count();
        $fotoDiproses = Booking::where('status', 'diproses')->orWhere('status_edit', 'sedang_diedit')->count();
        $fotoSelesai = Booking::whereIn('status', ['foto_siap', 'selesai'])->orWhereIn('status_edit', ['selesai', 'siap_diunduh'])->count();

        // Ringkasan Keuangan (hanya pembayaran terverifikasi/lunas)
        $paidQuery = Payment::where('status_pembayaran', 'terverifikasi');
        $totalPemasukan = (clone $paidQuery)->sum('jumlah_bayar');
        $pemasukanHariIni = (clone $paidQuery)->whereDate('tanggal_pembayaran', Carbon::today())->sum('jumlah_bayar');
        $pemasukanBulanIni = (clone $paidQuery)->whereMonth('tanggal_pembayaran', Carbon::now()->month)
            ->whereYear('tanggal_pembayaran', Carbon::now()->year)->sum('jumlah_bayar');
        $trxBerhasil = (clone $paidQuery)->count();
        $trxBelumBayar = Booking::where('status_transaksi', 'belum_bayar')->orWhereDoesntHave('payment')->count();

        // Data Grafik 7 hari terakhir & 6 bulan terakhir
        $dailyLabels = [];
        $dailyData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dailyLabels[] = $date->format('d M');
            $dailyData[] = (float) Payment::where('status_pembayaran', 'terverifikasi')
                ->whereDate('tanggal_pembayaran', $date)->sum('jumlah_bayar');
        }

        $monthlyLabels = [];
        $monthlyData = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $monthlyLabels[] = $m->format('M Y');
            $monthlyData[] = (float) Payment::where('status_pembayaran', 'terverifikasi')
                ->whereMonth('tanggal_pembayaran', $m->month)
                ->whereYear('tanggal_pembayaran', $m->year)
                ->sum('jumlah_bayar');
        }

        // Aktivitas Terbaru
        $recentBookings = Booking::with(['user', 'service'])->latest()->take(5)->get();
        $recentPayments = Payment::with(['booking.user'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBooking', 'menunggu', 'disetujui', 'ditolak', 'fotoDiproses', 'fotoSelesai',
            'totalPemasukan', 'pemasukanHariIni', 'pemasukanBulanIni', 'trxBerhasil', 'trxBelumBayar',
            'dailyLabels', 'dailyData', 'monthlyLabels', 'monthlyData',
            'recentBookings', 'recentPayments'
        ));
    }

    public function notifications()
    {
        $pendingBookings = Booking::with('user')->where('status', 'menunggu')->latest()->get();
        $pendingPayments = Payment::with('booking.user')->where('status_pembayaran', 'menunggu')->latest()->get();
        $recentPhotos = Booking::with('user')->whereIn('status', ['foto_siap', 'selesai'])->latest()->take(5)->get();

        return view('admin.notifications', compact('pendingBookings', 'pendingPayments', 'recentPhotos'));
    }
}