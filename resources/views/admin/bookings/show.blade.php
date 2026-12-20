@extends('layouts.admin')

@section('title', 'Detail Booking ' . $booking->kode_booking)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.bookings.index') }}" class="btn-outline-pill btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
    <a href="{{ route('pelanggan.booking.receipt', $booking) }}" target="_blank" class="btn-dark-pill btn-sm"><i class="bi bi-receipt"></i> Buka Struk</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel-card mb-4">
            <div class="eyebrow mb-1">Detail Booking</div>
            <h4 class="fw-bold mb-3">{{ $booking->kode_booking }}</h4>
            <div class="row g-3 small">
                <div class="col-md-6">
                    <strong>Nama Pelanggan:</strong><br> {{ $booking->nama_lengkap ?? optional($booking->user)->name }}<br>
                    <strong>WhatsApp:</strong> {{ $booking->no_whatsapp ?? '-' }}<br>
                    <strong>Email:</strong> {{ $booking->email_pelanggan ?? optional($booking->user)->email }}
                </div>
                <div class="col-md-6">
                    <strong>Jadwal Pemotretan:</strong><br> {{ $booking->tanggal_booking }} — {{ substr($booking->waktu_booking, 0, 5) }}<br>
                    <strong>Status Booking:</strong> <span class="badge bg-info text-dark">{{ str_replace('_', ' ', $booking->status) }}</span><br>
                    <strong>Status Edit:</strong> {{ str_replace('_', ' ', $booking->status_edit ?? 'belum_dikerjakan') }}
                </div>
            </div>

            <hr>
            <h6 class="fw-bold">Rincian Paket</h6>
            <table class="table table-sm table-bordered">
                <thead class="table-light">
                    <tr><th>Paket</th><th>Jumlah</th><th>Opsi Background</th><th>Catatan</th><th class="text-end">Subtotal</th></tr>
                </thead>
                <tbody>
                    @foreach($booking->bookingServices as $bs)
                    <tr>
                        <td>{{ $bs->nama_paket }}</td>
                        <td>{{ $bs->jumlah }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $bs->opsi_background)) }}</td>
                        <td>{{ $bs->catatan_background ?? '-' }}</td>
                        <td class="text-end">Rp {{ number_format($bs->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr><th colspan="4" class="text-end">Total</th><th class="text-end">Rp {{ number_format($booking->total_transaksi, 0, ',', '.') }}</th></tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel-card mb-4">
            <div class="eyebrow mb-1">Aksi Admin</div>
            <h6 class="fw-bold mb-3">Kelola Status & Pembayaran</h6>

            @if($booking->status === 'menunggu')
                <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST" class="mb-2">
                    @csrf
                    <button class="btn btn-success w-100 rounded-3 fw-semibold">Setujui Booking</button>
                </form>
                <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST" class="mb-3">
                    @csrf
                    <input type="text" name="alasan_penolakan" class="form-control mb-2" placeholder="Alasan penolakan..." required>
                    <button class="btn btn-danger w-100 rounded-3">Tolak Booking</button>
                </form>
            @endif

            @if(in_array($booking->status, ['disetujui', 'dikonfirmasi', 'diproses', 'foto_siap']))
                <form action="{{ route('admin.bookings.status', $booking) }}" method="POST" class="mb-3">
                    @csrf
                    <label class="form-label small fw-semibold">Ubah Status Booking</label>
                    <div class="input-group">
                        <select name="status" class="form-select" required>
                            <option value="diproses" {{ $booking->status === 'diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                            <option value="foto_siap" {{ $booking->status === 'foto_siap' ? 'selected' : '' }}>Selesai / Foto Siap</option>
                            <option value="selesai" {{ $booking->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                        <button class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            @endif

            <a href="{{ route('admin.photos.show', $booking) }}" class="btn-outline-pill w-100 justify-content-center">
                <i class="bi bi-images"></i> Kelola Foto ({{ $booking->photos->count() }})
            </a>
        </div>

        <div class="panel-card">
            <div class="eyebrow mb-1">Pembayaran</div>
            @if($booking->payment)
                <div class="small mb-2">
                    <strong>Metode:</strong> {{ strtoupper($booking->payment->metode_pembayaran) }}<br>
                    <strong>Jumlah:</strong> Rp {{ number_format($booking->payment->jumlah_bayar, 0, ',', '.') }}<br>
                    <strong>Status:</strong> {{ ucfirst($booking->payment->status_pembayaran) }}
                </div>
                @if($booking->payment->bukti_transfer_path)
                    <a href="{{ route('payments.bukti', $booking->payment) }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-3 mb-2">Lihat Bukti</a>
                @endif
                @if($booking->payment->status_pembayaran === 'menunggu')
                    <div class="d-flex gap-2">
                        <form action="{{ route('admin.payments.confirm', $booking->payment) }}" method="POST">
                            @csrf <button class="btn btn-sm btn-success">Konfirmasi</button>
                        </form>
                        <form action="{{ route('admin.payments.reject', $booking->payment) }}" method="POST">
                            @csrf <button class="btn btn-sm btn-danger">Tolak</button>
                        </form>
                    </div>
                @endif
            @else
                <form action="{{ route('admin.payments.cash', $booking) }}" method="POST">
                    @csrf
                    <input type="number" name="jumlah_bayar" value="{{ $booking->total_transaksi }}" class="form-control form-control-sm mb-2" required>
                    <button class="btn btn-sm btn-success w-100 rounded-3">Catat Pembayaran Cash</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection