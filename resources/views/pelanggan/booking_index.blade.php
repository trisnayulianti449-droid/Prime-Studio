@extends('layouts.pelanggan')

@section('title', 'Riwayat Booking - Prime Studio')

@section('content')
<div class="panel-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <div class="eyebrow mb-1">Riwayat & Transaksi</div>
            <h4 class="fw-bold mb-0">Riwayat Booking</h4>
        </div>
        <a href="{{ route('pelanggan.booking.create') }}" class="btn-dark-pill btn-sm">+ Booking Baru</a>
    </div>

    @if($bookings->isEmpty())
        <p class="text-secondary mb-0">Belum ada data booking.</p>
    @else
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode Booking</th>
                        <th>Tanggal Booking</th>
                        <th>Jadwal Pemotretan</th>
                        <th>Layanan & Paket</th>
                        <th>Total Biaya</th>
                        <th>Status Booking</th>
                        <th>Status Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $b)
                    @php
                        $statusLabel = match($b->status) {
                            'menunggu' => 'Menunggu Persetujuan',
                            'disetujui', 'dikonfirmasi' => 'Disetujui',
                            'ditolak' => 'Ditolak',
                            'diproses' => 'Sedang Diproses',
                            'foto_siap', 'selesai' => 'Selesai',
                            'dibatalkan' => 'Dibatalkan',
                            default => ucfirst(str_replace('_', ' ', $b->status)),
                        };
                    @endphp
                    <tr>
                        <td><strong>{{ $b->kode_booking }}</strong></td>
                        <td>{{ $b->created_at->format('d/m/Y') }}</td>
                        <td>{{ $b->tanggal_booking }} {{ substr($b->waktu_booking, 0, 5) }}</td>
                        <td>
                            @if($b->bookingServices->isNotEmpty())
                                @foreach($b->bookingServices as $bs)
                                    <div class="small">{{ $bs->nama_paket }} (x{{ $bs->jumlah }})</div>
                                @endforeach
                            @else
                                {{ $b->service->nama_layanan ?? '-' }} ({{ $b->service->nama_paket ?? '-' }})
                            @endif
                        </td>
                        <td>Rp {{ number_format($b->total_transaksi, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge bg-info text-dark">{{ $statusLabel }}</span>
                            @if($b->status === 'ditolak' && $b->alasan_penolakan)
                                <br><small class="text-danger">{{ $b->alasan_penolakan }}</small>
                            @endif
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
                        <td style="min-width: 200px;">
                            @if($b->payment && $b->payment->status_pembayaran === 'terverifikasi')
                                <a href="{{ route('pelanggan.booking.receipt', $b) }}" class="btn btn-sm btn-outline-dark rounded-3 mb-1">Struk</a>
                            @elseif($b->payment && $b->payment->status_pembayaran === 'menunggu')
                                <span class="badge bg-warning text-dark mb-1">Menunggu Konfirmasi</span>
                            @endif

                            @if(in_array($b->status, ['disetujui', 'dikonfirmasi']) && (! $b->payment || $b->payment->status_pembayaran === 'ditolak'))
                                <a href="{{ route('pelanggan.booking.pay', $b) }}" class="btn btn-sm btn-success rounded-3 mb-1">Bayar</a>
                            @endif

                            @if(in_array($b->status, ['disetujui', 'diproses', 'foto_siap', 'selesai']) || $b->photos->count() > 0)
                                <a href="{{ route('pelanggan.booking.photos', $b) }}" class="btn btn-sm btn-dark rounded-3 mb-1">
                                    Detail Foto ({{ $b->photos->count() }})
                                </a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection