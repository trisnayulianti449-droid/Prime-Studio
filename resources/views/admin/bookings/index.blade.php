@extends('layouts.admin')

@section('title', 'Kelola Booking')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <div class="eyebrow mb-1">Manajemen Booking</div>
        <h4 class="fw-bold mb-0">Kelola Booking</h4>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.blocked.index') }}" class="btn-outline-pill btn-sm">
            <i class="bi bi-calendar-x"></i> Blokir Jadwal
        </a>
    </div>
</div>

<div class="panel-card">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Status --</option>
                <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                <option value="foto_siap" {{ request('status') === 'foto_siap' ? 'selected' : '' }}>Selesai / Foto Siap</option>
            </select>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Layanan / Paket</th>
                    <th>Jadwal</th>
                    <th>Total</th>
                    <th>Status Booking</th>
                    <th>Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                <tr>
                    <td><strong>{{ $b->kode_booking }}</strong></td>
                    <td>
                        {{ $b->nama_lengkap ?? optional($b->user)->name }}<br>
                        <small class="text-secondary">WA: {{ $b->no_whatsapp ?? optional($b->user)->no_whatsapp ?? '-' }}</small>
                    </td>
                    <td>
                        @if($b->bookingServices->isNotEmpty())
                            @foreach($b->bookingServices as $bs)
                                <div class="small">{{ $bs->nama_paket }} (x{{ $bs->jumlah }})</div>
                            @endforeach
                        @else
                            {{ $b->service->nama_layanan ?? '-' }}
                        @endif
                    </td>
                    <td>{{ $b->tanggal_booking }} {{ substr($b->waktu_booking, 0, 5) }}</td>
                    <td>Rp {{ number_format($b->total_transaksi, 0, ',', '.') }}</td>
                    <td>
                        @php
                            $lbl = match($b->status) {
                                'menunggu' => 'Menunggu Persetujuan',
                                'disetujui', 'dikonfirmasi' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                                'diproses' => 'Sedang Diproses',
                                'foto_siap', 'selesai' => 'Selesai',
                                default => ucfirst(str_replace('_', ' ', $b->status)),
                            };
                        @endphp
                        <span class="badge bg-info text-dark">{{ $lbl }}</span>
                    </td>
                    <td>
                        @if($b->payment)
                            <span class="badge bg-{{ $b->payment->status_pembayaran === 'terverifikasi' ? 'success' : ($b->payment->status_pembayaran === 'ditolak' ? 'danger' : 'warning text-dark') }}">
                                {{ ucfirst($b->payment->status_pembayaran) }}
                            </span>
                        @else
                            <span class="text-secondary small">Belum ada</span>
                        @endif
                    </td>
                    <td style="min-width: 190px;">
                        <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-outline-dark rounded-3 mb-1">Detail</a>

                        @if($b->status === 'menunggu')
                            <form action="{{ route('admin.bookings.approve', $b) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success rounded-3 mb-1">Setujui</button>
                            </form>
                            <form action="{{ route('admin.bookings.reject', $b) }}" method="POST" class="d-flex gap-1 mt-1">
                                @csrf
                                <input type="text" name="alasan_penolakan" class="form-control form-control-sm" placeholder="Alasan tolak" required>
                                <button class="btn btn-sm btn-danger">Tolak</button>
                            </form>
                        @endif

                        <a href="{{ route('pelanggan.booking.receipt', $b) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-3 mt-1">Struk</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-secondary">Belum ada booking.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection