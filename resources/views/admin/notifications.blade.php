@extends('layouts.admin')

@section('title', 'Notifikasi Admin')

@section('content')
@php
    $adminNotifications = Auth::user()->notifications()->latest()->take(20)->get();
@endphp

<div class="panel-card mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <div class="eyebrow mb-1">Pusat Informasi Admin</div>
            <h4 class="fw-bold mb-0">Notifikasi Admin</h4>
            <small class="text-secondary">Booking baru, pembayaran, dan aktivitas pemotretan.</small>
        </div>
        <form action="{{ route('notifications.readAll') }}" method="POST">
            @csrf
            <button type="submit" class="btn-outline-pill btn-sm">
                <i class="bi bi-check2-all"></i> Tandai Semua Dibaca
            </button>
        </form>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="panel-card h-100">
            <div class="eyebrow mb-1">Menunggu Persetujuan</div>
            <h6 class="fw-bold mb-3">Booking Baru Masuk</h6>
            @forelse($pendingBookings as $b)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2 small">
                    <div>
                        <strong>{{ $b->kode_booking }}</strong> — {{ $b->nama_lengkap ?? optional($b->user)->name }}<br>
                        <span class="text-secondary">{{ $b->tanggal_booking }} {{ substr($b->waktu_booking, 0, 5) }}</span><br>
                        <span class="badge bg-info text-dark mt-1">{{ $b->service->nama_layanan ?? '-' }}</span>
                        @if($b->bookingServices && $b->bookingServices->isNotEmpty())
                            <span class="badge bg-light text-dark border mt-1">{{ $b->bookingServices->pluck('nama_paket')->join(', ') }}</span>
                        @endif
                    </div>
                    <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-outline-dark">Lihat</a>
                </div>
            @empty
                <p class="text-secondary small mb-0">Tidak ada booking menunggu.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-6">
        <div class="panel-card h-100">
            <div class="eyebrow mb-1">Perlu Verifikasi</div>
            <h6 class="fw-bold mb-3">Transfer Masuk</h6>
            @forelse($pendingPayments as $p)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2 small">
                    <div>
                        <strong>TRX/{{ str_pad((string)$p->id, 4, '0', STR_PAD_LEFT) }}</strong> — {{ optional($p->booking)->nama_lengkap }}<br>
                        <span class="text-secondary">Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</span>
                    </div>
                    <form action="{{ route('admin.payments.confirm', $p) }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-success">Konfirmasi</button>
                    </form>
                </div>
            @empty
                <p class="text-secondary small mb-0">Tidak ada transfer menunggu verifikasi.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="panel-card">
    <div class="eyebrow mb-1">Notifikasi Pemotretan</div>
    <h6 class="fw-bold mb-3">Aktivitas Terbaru Admin</h6>

    @if($adminNotifications->isEmpty())
        <p class="text-secondary small mb-0">Belum ada notifikasi untuk admin.</p>
    @else
        <div class="d-flex flex-column gap-2">
            @foreach($adminNotifications as $n)
                @php
                    $judul = $n->data['judul'] ?? 'Notifikasi';
                    $pesan = $n->data['pesan'] ?? '';
                    $kode = $n->data['kode_booking'] ?? null;
                    $tanggal = $n->data['tanggal_booking'] ?? null;
                    $waktu = $n->data['waktu_booking'] ?? null;
                    $layanan = $n->data['layanan'] ?? null;
                    $paket = $n->data['paket'] ?? null;
                    $isUnread = is_null($n->read_at);
                @endphp
                <div class="border rounded-4 p-3 {{ $isUnread ? 'bg-light' : 'bg-white' }}">
                    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                        <div>
                            <div class="fw-bold mb-1">
                                {{ $judul }}
                                @if($isUnread) <span class="badge bg-danger ms-1">Baru</span> @endif
                            </div>
                            <p class="text-secondary small mb-1">{{ $pesan }}</p>

                            @if($layanan || $paket)
                                <div class="small mb-1">
                                    @if($layanan)
                                        <span class="badge bg-info text-dark me-1">{{ $layanan }}</span>
                                    @endif
                                    @if($paket)
                                        <span class="badge bg-light text-dark border">{{ $paket }}</span>
                                    @endif
                                </div>
                            @endif

                            <div class="small text-secondary">
                                @if($kode) <i class="bi bi-ticket-perforated me-1"></i> Kode: <strong>{{ $kode }}</strong> @endif
                                @if($tanggal) &bull; <i class="bi bi-calendar-event me-1"></i> {{ $tanggal }} {{ $waktu }} @endif
                                &bull; <i class="bi bi-clock me-1"></i> {{ $n->created_at->diffForHumans() }}
                            </div>
                        </div>
                        @if($isUnread)
                            <form action="{{ route('notifications.read', $n->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success rounded-3">Tandai Dibaca</button>
                            </form>
                        @else
                            <span class="badge bg-secondary">Dibaca</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection