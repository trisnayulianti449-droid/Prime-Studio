@extends('layouts.app')

@section('title', 'Kelola Booking - Admin Prime Studio')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Kelola Booking</h3>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
        </div>

        @if($bookings->isEmpty())
            <p class="text-muted mb-0">Belum ada booking masuk.</p>
        @else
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
                        @foreach($bookings as $b)
                        <tr>
                            <td><strong>{{ $b->kode_booking }}</strong></td>
                            <td>
                                {{ $b->user->name ?? '-' }}<br>
                                <small class="text-muted">WA: {{ $b->user->no_whatsapp ?? '-' }}</small>
                            </td>
                            <td>
                                {{ $b->service->nama_layanan ?? '-' }}<br>
                                <small class="text-muted">{{ $b->service->nama_paket ?? '-' }}</small>
                            </td>
                            <td>
                                {{ $b->tanggal_booking }}<br>
                                <small class="text-muted">{{ substr($b->waktu_booking, 0, 5) }}</small>
                            </td>
                            <td>Rp {{ number_format($b->total_transaksi, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-info text-dark">{{ str_replace('_', ' ', $b->status) }}</span>
                                @if($b->status === 'ditolak' && $b->alasan_penolakan)
                                    <br><small class="text-danger">{{ $b->alasan_penolakan }}</small>
                                @endif
                            </td>
                            <td style="min-width: 190px;">
                                @if($b->payment)
                                    <span class="badge bg-{{ $b->payment->status_pembayaran === 'terverifikasi' ? 'success' : ($b->payment->status_pembayaran === 'ditolak' ? 'danger' : 'warning text-dark') }}">
                                        {{ ucfirst($b->payment->status_pembayaran) }}
                                    </span>
                                    <br>
                                    <a href="{{ route('payments.bukti', $b->payment) }}" target="_blank" class="small">Lihat Bukti</a>

                                    @if($b->payment->status_pembayaran === 'menunggu')
                                        <div class="mt-2 d-flex gap-1">
                                            <form action="{{ route('admin.payments.confirm', $b->payment) }}" method="POST">
                                                @csrf
                                                <button class="btn btn-sm btn-success">Konfirmasi</button>
                                            </form>
                                            <form action="{{ route('admin.payments.reject', $b->payment) }}" method="POST">
                                                @csrf
                                                <button class="btn btn-sm btn-danger">Tolak</button>
                                            </form>
                                        </div>
                                    @endif
                                @else
                                    <span class="text-muted small">Belum ada</span>
                                @endif
                            </td>
                            <td style="min-width: 240px;">
                                {{-- Aksi untuk booking berstatus menunggu --}}
                                @if($b->status === 'menunggu')
                                    <form action="{{ route('admin.bookings.approve', $b) }}" method="POST" class="d-inline mb-1">
                                        @csrf
                                        <button class="btn btn-sm btn-success">Setujui</button>
                                    </form>

                                    <form action="{{ route('admin.bookings.reject', $b) }}" method="POST" class="mt-1">
                                        @csrf
                                        <div class="input-group input-group-sm">
                                            <input type="text" name="alasan_penolakan" class="form-control" placeholder="Alasan tolak" required>
                                            <button class="btn btn-danger">Tolak</button>
                                        </div>
                                    </form>
                                @endif

                                {{-- Form ubah status untuk booking yang sudah dikonfirmasi/diproses --}}
                                @if(in_array($b->status, ['dikonfirmasi', 'diproses', 'foto_siap']))
                                    <form action="{{ route('admin.bookings.status', $b) }}" method="POST" class="mt-1">
                                        @csrf
                                        <div class="input-group input-group-sm">
                                            <select name="status" class="form-select" required>
                                                <option value="">-- Ubah Status --</option>
                                                <option value="diproses" {{ $b->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                                <option value="foto_siap" {{ $b->status === 'foto_siap' ? 'selected' : '' }}>Foto Siap</option>
                                                <option value="dibatalkan" {{ $b->status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                            </select>
                                            <button class="btn btn-primary">Simpan</button>
                                        </div>
                                    </form>
                                @endif

                                {{-- Tombol Kelola Foto (Tahap 5) --}}
                                <div class="mt-2">
                                    <a href="{{ route('admin.photos.index', $b) }}" class="btn btn-sm btn-outline-info w-100">
                                        Kelola Foto ({{ $b->photos->count() }})
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection