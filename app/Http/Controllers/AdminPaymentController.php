<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['booking.user', 'booking.service'])->latest()->get();
        $unpaidBookings = Booking::with(['user', 'service'])
            ->whereIn('status', ['disetujui', 'dikonfirmasi'])
            ->whereDoesntHave('payment', function ($q) {
                $q->where('status_pembayaran', 'terverifikasi');
            })
            ->latest()
            ->get();

        return view('admin.payments_index', compact('payments', 'unpaidBookings'));
    }

    public function recordCash(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'jumlah_bayar' => ['required', 'numeric', 'min:1'],
        ]);

        DB::transaction(function () use ($booking, $data) {
            $existing = Payment::where('booking_id', $booking->id)->lockForUpdate()->first();
            if ($existing && $existing->status_pembayaran === 'terverifikasi') {
                return; // Cegah pencatatan ganda
            }

            Payment::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'tanggal_pembayaran' => now(),
                    'jumlah_bayar' => $data['jumlah_bayar'],
                    'metode_pembayaran' => 'cash',
                    'status_pembayaran' => 'terverifikasi',
                ]
            );

            $booking->update([
                'metode_pembayaran_pilihan' => 'cash',
                'status_transaksi' => 'lunas',
                'status' => $booking->status === 'disetujui' ? 'dikonfirmasi' : $booking->status,
            ]);
        });

        return back()->with('success', 'Pembayaran Cash berhasil dicatat & diverifikasi.');
    }

    public function history(Request $request)
    {
        $query = Payment::with(['booking.user', 'booking.service', 'booking.bookingServices'])->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->whereHas('booking', function ($b) use ($q) {
                    $b->where('nama_lengkap', 'like', "%{$q}%")
                      ->orWhere('kode_booking', 'like', "%{$q}%");
                })->orWhere('id', 'like', "%{$q}%");
            });
        }
        if ($request->filled('metode')) {
            $query->where('metode_pembayaran', $request->metode);
        }
        if ($request->filled('dari')) {
            $query->whereDate('tanggal_pembayaran', '>=', $request->dari);
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal_pembayaran', '<=', $request->sampai);
        }

        $transactions = $query->get();
        return view('admin.transactions_history', compact('transactions'));
    }

    public function report(Request $request)
    {
        $period = $request->get('period', 'bulan');
        $start = $request->get('start');
        $end = $request->get('end');

        $query = Payment::with(['booking.user', 'booking.service', 'booking.bookingServices'])
            ->where('status_pembayaran', 'terverifikasi');

        $now = Carbon::now();
        if ($start && $end) {
            $query->whereBetween('tanggal_pembayaran', [$start . ' 00:00:00', $end . ' 23:59:59']);
        } elseif ($period === 'hari') {
            $query->whereDate('tanggal_pembayaran', $now->toDateString());
        } elseif ($period === 'minggu') {
            $query->whereBetween('tanggal_pembayaran', [$now->startOfWeek(), $now->endOfWeek()]);
        } elseif ($period === 'tahun') {
            $query->whereYear('tanggal_pembayaran', $now->year);
        } else {
            $query->whereMonth('tanggal_pembayaran', $now->month)->whereYear('tanggal_pembayaran', $now->year);
        }

        $payments = $query->latest()->get();
        $totalAll = Payment::where('status_pembayaran', 'terverifikasi')->sum('jumlah_bayar');
        $totalToday = Payment::where('status_pembayaran', 'terverifikasi')->whereDate('tanggal_pembayaran', today())->sum('jumlah_bayar');
        $totalMonth = Payment::where('status_pembayaran', 'terverifikasi')->whereMonth('tanggal_pembayaran', $now->month)->whereYear('tanggal_pembayaran', $now->year)->sum('jumlah_bayar');
        $trxSuccess = Payment::where('status_pembayaran', 'terverifikasi')->count();

        $totalCash = $payments->where('metode_pembayaran', 'cash')->sum('jumlah_bayar');
        $totalTransfer = $payments->where('metode_pembayaran', 'transfer')->sum('jumlah_bayar');

        return view('admin.reports', compact(
            'payments', 'totalAll', 'totalToday', 'totalMonth', 'trxSuccess',
            'totalCash', 'totalTransfer', 'period', 'start', 'end'
        ));
    }

    public function exportCsv(Request $request)
    {
        $payments = Payment::with(['booking.user', 'booking.service'])
            ->where('status_pembayaran', 'terverifikasi')
            ->latest()
            ->get();

        $filename = 'laporan-keuangan-prime-studio-' . date('Ymd-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($payments) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Tanggal', 'No Nota', 'Kode Booking', 'Pelanggan', 'Layanan/Paket', 'Metode', 'Jumlah']);
            foreach ($payments as $p) {
                fputcsv($file, [
                    $p->tanggal_pembayaran,
                    'TRX/' . str_pad((string) $p->id, 4, '0', STR_PAD_LEFT),
                    optional($p->booking)->kode_booking,
                    optional($p->booking)->nama_lengkap,
                    optional($p->booking)->service->nama_layanan ?? '-',
                    strtoupper($p->metode_pembayaran),
                    $p->jumlah_bayar,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}