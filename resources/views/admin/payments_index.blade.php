@extends('layouts.admin')

@section('title', 'Transaksi Pembayaran')

@section('content')
<div class="panel-card mb-4">
    <div class="eyebrow mb-1">Keuangan</div>
    <h4 class="fw-bold mb-0">Transaksi Pembayaran</h4>
    <p class="text-secondary small mb-0">Metode pembayaran hanya Cash (Tunai) dan Transfer (TF).</p>
</div>

<div class="panel-card mb-4">
    <h6 class="fw-bold mb-3">Booking Belum Lunas (Bisa Catat Cash)</h6>
    @if($unpaidBookings->isEmpty())
        <p class="text-secondary small mb-0">Semua booking disetujui sudah lunas.</p>
    @else
    <div class="table-responsive">
        <table class="table table-bordered align-middle small">
            <thead class="table-light">
                <tr><th>Kode Booking</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Catat Cash</th></tr>
            </thead>
            <tbody>
                @foreach($unpaidBookings as $b)
                <tr>
                    <td><strong>{{ $b->kode_booking }}</strong></td>
                    <td>{{ $b->nama_lengkap ?? optional($b->user)->name }}</td>
                    <td>Rp {{ number_format($b->total_transaksi, 0, ',', '.') }}</td>
                    <td><span class="badge bg-info text-dark">{{ str_replace('_', ' ', $b->status) }}</span></td>
                    <td>
                        <form action="{{ route('admin.payments.cash', $b) }}" method="POST" class="d-flex gap-1">
                            @csrf
                            <input type="number" name="jumlah_bayar" value="{{ $b->total_transaksi }}" class="form-control form-control-sm" style="width:130px;" required>
                            <button class="btn btn-sm btn-success">Catat Lunas</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

<div class="panel-card">
    <h6 class="fw-bold mb-3">Daftar Pembayaran Masuk</h6>
    <div class="table-responsive">
        <table class="table table-bordered align-middle small">
            <thead class="table-light">
                <tr><th>No Nota</th><th>Kode Booking</th><th>Pelanggan</th><th>Metode</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td>TRX/{{ str_pad((string)$p->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ optional($p->booking)->kode_booking }}</td>
                    <td>{{ optional($p->booking)->nama_lengkap }}</td>
                    <td>{{ strtoupper($p->metode_pembayaran) }}</td>
                    <td>Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge bg-{{ $p->status_pembayaran === 'terverifikasi' ? 'success' : ($p->status_pembayaran === 'ditolak' ? 'danger' : 'warning text-dark') }}">
                            {{ ucfirst($p->status_pembayaran) }}
                        </span>
                    </td>
                    <td>
                        @if($p->bukti_transfer_path)
                            <a href="{{ route('payments.bukti', $p) }}" target="_blank" class="btn btn-sm btn-outline-dark">Bukti</a>
                        @endif
                        @if($p->status_pembayaran === 'menunggu')
                            <form action="{{ route('admin.payments.confirm', $p) }}" method="POST" class="d-inline">@csrf <button class="btn btn-sm btn-success">Konfirmasi</button></form>
                            <form action="{{ route('admin.payments.reject', $p) }}" method="POST" class="d-inline">@csrf <button class="btn btn-sm btn-danger">Tolak</button></form>
                        @endif
                        @if($p->booking)
                            <a href="{{ route('pelanggan.booking.receipt', $p->booking) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Struk</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-secondary">Belum ada data pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection