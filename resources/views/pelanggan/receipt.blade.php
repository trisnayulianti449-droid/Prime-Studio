@extends('layouts.pelanggan')

@section('title', 'Struk Booking - Prime Studio')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    .receipt-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 16px 0;
    }

    .thermal-receipt {
        width: 100%;
        max-width: 370px;
        background: #ffffff;
        color: #334155;
        padding: 28px 22px;
        border-radius: 2px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.14);
        position: relative;
        font-family: 'Courier New', Courier, monospace;
        font-size: 13.5px;
        line-height: 1.55;
    }

    /* Gerigi kertas thermal atas & bawah */
    .thermal-receipt::before,
    .thermal-receipt::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        height: 10px;
        background-size: 16px 16px;
        background-repeat: repeat-x;
    }
    .thermal-receipt::before {
        top: -1px;
        background-image: linear-gradient(135deg, #f4f7f9 50%, transparent 50%),
                          linear-gradient(225deg, #f4f7f9 50%, transparent 50%);
    }
    .thermal-receipt::after {
        bottom: -1px;
        background-image: linear-gradient(45deg, #f4f7f9 50%, transparent 50%),
                          linear-gradient(315deg, #f4f7f9 50%, transparent 50%);
    }

    .receipt-logo { text-align: center; margin-bottom: 12px; }
    .receipt-logo img { max-height: 68px; width: auto; object-fit: contain; }

    .receipt-address {
        text-align: center;
        font-size: 13.5px;
        font-weight: 500;
        line-height: 1.45;
        color: #475569;
        margin-bottom: 12px;
    }

    .receipt-line {
        border: none;
        border-top: 1.5px dashed #475569;
        margin: 12px 0;
        opacity: .85;
    }

    .receipt-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 4px;
    }
    .receipt-row .left { color: #475569; }
    .receipt-row .right { text-align: right; font-weight: 600; color: #334155; }

    .receipt-item-title { font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 2px; }
    .receipt-item-detail { display: flex; justify-content: space-between; margin-bottom: 8px; color: #475569; }
    .receipt-total-row { display: flex; justify-content: space-between; margin-bottom: 3px; color: #475569; }
    .receipt-total-row.bold { color: #334155; }

    .receipt-footer {
        font-size: 13.5px;
        color: #475569;
        margin-top: 12px;
        line-height: 1.55;
    }
    .receipt-actions {
        margin-top: 18px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: center;
    }

    @media print {
        nav, .sidebar, .topbar-mobile, .sidebar-backdrop, .receipt-actions, .no-print, .alert {
            display: none !important;
        }
        body, html { background: #ffffff !important; margin: 0 !important; padding: 0 !important; }
        .main-content { margin-left: 0 !important; }
        .content-inner { padding: 0 !important; }
        .receipt-wrapper { padding: 0 !important; }
        .thermal-receipt {
            box-shadow: none !important;
            max-width: 80mm !important;
            width: 80mm !important;
            margin: 0 auto !important;
            padding: 8px 6px !important;
        }
        .thermal-receipt::before, .thermal-receipt::after { display: none !important; }
    }
</style>

@php
    $noNota = 'TRX/' . str_pad((string) $booking->id, 4, '0', STR_PAD_LEFT);

    $namaPelanggan = $booking->nama_lengkap ?? optional($booking->user)->name ?? '-';
    $layananUtama = optional($booking->service)->nama_layanan
        ?? optional($booking->bookingServices->first())->nama_paket
        ?? 'Prime Studio';
    $labelPelanggan = $namaPelanggan . ' (' . $layananUtama . ')';

    $tanggalTransaksi = ($booking->payment && $booking->payment->tanggal_pembayaran)
        ? \Carbon\Carbon::parse($booking->payment->tanggal_pembayaran)->format('d/m/Y - H:i')
        : $booking->created_at->format('d/m/Y - H:i');

    $statusPembayaran = 'Belum Bayar';
    if ($booking->payment) {
        if ($booking->payment->status_pembayaran === 'terverifikasi' || $booking->status_transaksi === 'lunas') {
            $statusPembayaran = 'Lunas';
        } elseif ($booking->payment->status_pembayaran === 'ditolak') {
            $statusPembayaran = 'Ditolak';
        } else {
            $statusPembayaran = 'Menunggu Konfirmasi';
        }
    }

    $totalTagihan = (float) $booking->total_transaksi;
    $jumlahDibayar = $booking->payment ? (float) $booking->payment->jumlah_bayar : 0;
    $kembalian = max(0, $jumlahDibayar - $totalTagihan);
    $autoPrint = request()->query('auto_print') == 1;
@endphp

<div class="receipt-wrapper">
    <div class="thermal-receipt">
        <div class="receipt-logo">
            <img src="{{ asset('images/logo-prime.png') }}" alt="Prime Studio"
                 onerror="this.onerror=null;this.src='{{ asset('images/logo-prime.jpeg') }}';">
        </div>

        <div class="receipt-address">
            Jl. Emo Kurniaatmaja No. 14<br>
            Pasirkareumbi, Subang.<br>
            WA: 0852 1040 1803
        </div>

        <hr class="receipt-line">

        <div class="receipt-row">
            <span class="left">No Nota</span>
            <span class="right">{{ $noNota }}</span>
        </div>
        <div class="receipt-row">
            <span class="left">Pelanggan</span>
            <span class="right">{{ $labelPelanggan }}</span>
        </div>
        <div class="receipt-row">
            <span class="left">Tanggal</span>
            <span class="right">{{ $tanggalTransaksi }}</span>
        </div>
        <div class="receipt-row">
            <span class="left">Kode Booking</span>
            <span class="right">{{ $booking->kode_booking }}</span>
        </div>

        <hr class="receipt-line">

        @if($booking->bookingServices && $booking->bookingServices->isNotEmpty())
            @foreach($booking->bookingServices as $bs)
                <div class="receipt-item-title">{{ $bs->nama_paket }}</div>
                <div class="receipt-item-detail">
                    <span>{{ $bs->jumlah }} x {{ number_format($bs->harga, 0, ',', ',') }}</span>
                    <span>{{ number_format($bs->subtotal, 0, ',', ',') }}</span>
                </div>
            @endforeach
        @else
            <div class="receipt-item-title">{{ optional($booking->service)->nama_layanan ?? 'Layanan Prime Studio' }}</div>
            <div class="receipt-item-detail">
                <span>{{ optional($booking->service)->nama_paket ?? '-' }}</span>
                <span>{{ number_format($totalTagihan, 0, ',', ',') }}</span>
            </div>
        @endif

        <hr class="receipt-line">

        <div class="receipt-total-row bold">
            <span>Status</span>
            <span>{{ $statusPembayaran }}</span>
        </div>
        <div class="receipt-total-row bold">
            <span>Total</span>
            <span>{{ number_format($totalTagihan, 0, ',', ',') }}</span>
        </div>
        <div class="receipt-total-row">
            <span>DiBayar</span>
            <span>{{ number_format($jumlahDibayar, 0, ',', ',') }}</span>
        </div>
        <div class="receipt-total-row">
            <span>Kembalian</span>
            <span>{{ number_format($kembalian, 0, ',', ',') }}</span>
        </div>
        <div class="receipt-row" style="margin-top:4px;">
            <span class="left">Metode</span>
            <span class="right">{{ strtoupper($booking->metode_pembayaran_pilihan ?? optional($booking->payment)->metode_pembayaran ?? '-') }}</span>
        </div>

        <hr class="receipt-line">

        <div class="receipt-footer">
            <div>Tunjukkan Struk Ini Untuk<br>Pengambilan Hasil Cetak</div>
            <div class="text-center fw-semibold mt-2">Terima Kasih</div>
        </div>
    </div>

    <div class="receipt-actions no-print">
        <button type="button" onclick="window.print()" class="btn-dark-pill">
            <i class="bi bi-printer"></i> Cetak Struk
        </button>
        <button type="button" onclick="window.print()" class="btn-outline-pill">
            <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
        </button>

        @if(Auth::user()->isAdmin())
            <a href="{{ route('admin.bookings.index') }}" class="btn-outline-pill">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        @else
            <a href="{{ route('pelanggan.booking.index') }}" class="btn-outline-pill">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        @endif
    </div>
</div>

@if($autoPrint)
<script>
    window.addEventListener('load', function () {
        setTimeout(function () { window.print(); }, 350);
    });
</script>
@endif
@endsection