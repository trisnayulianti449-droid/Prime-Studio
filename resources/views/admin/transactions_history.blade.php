@extends('layouts.admin')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="panel-card mb-4">
    <div class="eyebrow mb-1">Riwayat</div>
    <h4 class="fw-bold mb-3">Riwayat Transaksi</h4>
    <form method="GET" class="row g-2">
        <div class="col-md-3"><input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama / kode booking"></div>
        <div class="col-md-2">
            <select name="metode" class="form-select form-select-sm">
                <option value="">Semua Metode</option>
                <option value="cash" {{ request('metode') === 'cash' ? 'selected' : '' }}>Cash</option>
                <option value="transfer" {{ request('metode') === 'transfer' ? 'selected' : '' }}>Transfer</option>
            </select>
        </div>
        <div class="col-md-2"><input type="date" name="dari" value="{{ request('dari') }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><button class="btn btn-dark btn-sm w-100">Filter</button></div>
    </form>
</div>

<div class="panel-card">
    <div class="table-responsive">
        <table class="table table-bordered align-middle small">
            <thead class="table-light">
                <tr><th>Tanggal</th><th>No Nota</th><th>Kode Booking</th><th>Pelanggan</th><th>Layanan / Paket</th><th>Metode</th><th>Jumlah</th><th>Struk</th></tr>
            </thead>
            <tbody>
                @forelse($transactions as $t)
                <tr>
                    <td>{{ $t->tanggal_pembayaran ?? '-' }}</td>
                    <td>TRX/{{ str_pad((string)$t->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ optional($t->booking)->kode_booking }}</td>
                    <td>{{ optional($t->booking)->nama_lengkap }}</td>
                    <td>
                        {{ optional($t->booking->service)->nama_layanan ?? '-' }}<br>
                        <small class="text-secondary">{{ $t->booking->bookingServices->pluck('nama_paket')->join(', ') }}</small>
                    </td>
                    <td>{{ strtoupper($t->metode_pembayaran) }}</td>
                    <td>Rp {{ number_format($t->jumlah_bayar, 0, ',', '.') }}</td>
                    <td>
                        @if($t->booking)
                            <a href="{{ route('pelanggan.booking.receipt', $t->booking) }}" target="_blank" class="btn btn-sm btn-outline-dark">Struk</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-secondary">Tidak ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection