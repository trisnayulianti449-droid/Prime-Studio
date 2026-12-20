@extends('layouts.admin')

@section('title', 'Notifikasi Admin')

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="panel-card h-100">
            <div class="eyebrow">Menunggu Persetujuan</div>
            <h6 class="fw-bold mb-3">Booking Baru Masuk</h6>
            @forelse($pendingBookings as $b)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2 small">
                    <div>
                        <strong>{{ $b->kode_booking }}</strong> — {{ $b->nama_lengkap ?? optional($b->user)->name }}<br>
                        <span class="text-secondary">{{ $b->tanggal_booking }}</span>
                    </div>
                    <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-outline-dark">Lihat</a>
                </div>
            @empty
                <p class="text-secondary small">Tidak ada booking menunggu.</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel-card h-100">
            <div class="eyebrow">Perlu Verifikasi</div>
            <h6 class="fw-bold mb-3">Transfer Masuk</h6>
            @forelse($pendingPayments as $p)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2 small">
                    <div>
                        <strong>TRX/{{ str_pad((string)$p->id, 4, '0', STR_PAD_LEFT) }}</strong> — {{ optional($p->booking)->nama_lengkap }}<br>
                        <span class="text-secondary">Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</span>
                    </div>
                    <form action="{{ route('admin.payments.confirm', $p) }}" method="POST">@csrf <button class="btn btn-sm btn-success">Konfirmasi</button></form>
                </div>
            @empty
                <p class="text-secondary small">Tidak ada transfer menunggu verifikasi.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection