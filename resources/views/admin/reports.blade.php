@extends('layouts.admin')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="panel-card mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <div class="eyebrow mb-1">Laporan</div>
            <h4 class="fw-bold mb-0">Laporan Keuangan Prime Studio</h4>
        </div>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn-outline-pill btn-sm"><i class="bi bi-printer"></i> Cetak</button>
            <a href="{{ route('admin.reports.csv') }}" class="btn-dark-pill btn-sm"><i class="bi bi-file-earmark-spreadsheet"></i> Ekspor CSV/Excel</a>
        </div>
    </div>

    <form method="GET" class="row g-2">
        <div class="col-md-3">
            <select name="period" class="form-select form-select-sm">
                <option value="hari" {{ $period === 'hari' ? 'selected' : '' }}>Harian (Hari Ini)</option>
                <option value="minggu" {{ $period === 'minggu' ? 'selected' : '' }}>Mingguan (Minggu Ini)</option>
                <option value="bulan" {{ $period === 'bulan' ? 'selected' : '' }}>Bulanan (Bulan Ini)</option>
                <option value="tahun" {{ $period === 'tahun' ? 'selected' : '' }}>Tahunan (Tahun Ini)</option>
            </select>
        </div>
        <div class="col-md-3"><input type="date" name="start" value="{{ $start }}" class="form-control form-control-sm"></div>
        <div class="col-md-3"><input type="date" name="end" value="{{ $end }}" class="form-control form-control-sm"></div>
        <div class="col-md-2"><button class="btn btn-dark btn-sm w-100">Terapkan</button></div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="panel-card"><small class="text-secondary">Total Pemasukan Keseluruhan</small><div class="fs-5 fw-bold" style="color:var(--teal-dark);">Rp {{ number_format($totalAll, 0, ',', '.') }}</div></div></div>
    <div class="col-md-3"><div class="panel-card"><small class="text-secondary">Hari Ini</small><div class="fs-5 fw-bold">Rp {{ number_format($totalToday, 0, ',', '.') }}</div></div></div>
    <div class="col-md-3"><div class="panel-card"><small class="text-secondary">Bulan Ini</small><div class="fs-5 fw-bold" style="color:var(--blue-accent);">Rp {{ number_format($totalMonth, 0, ',', '.') }}</div></div></div>
    <div class="col-md-3"><div class="panel-card"><small class="text-secondary">Transaksi Berhasil</small><div class="fs-5 fw-bold text-success">{{ $trxSuccess }}</div></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="panel-card"><small class="text-secondary">Rekap Pembayaran Cash (periode terpilih)</small><div class="fs-5 fw-bold">Rp {{ number_format($totalCash, 0, ',', '.') }}</div></div></div>
    <div class="col-md-6"><div class="panel-card"><small class="text-secondary">Rekap Pembayaran Transfer (periode terpilih)</small><div class="fs-5 fw-bold">Rp {{ number_format($totalTransfer, 0, ',', '.') }}</div></div></div>
</div>

<div class="panel-card">
    <h6 class="fw-bold mb-3">Rincian Pemasukan Terverifikasi</h6>
    <div class="table-responsive">
        <table class="table table-bordered align-middle small">
            <thead class="table-light">
                <tr><th>Tanggal</th><th>No Nota</th><th>Pelanggan</th><th>Layanan / Paket</th><th>Metode</th><th class="text-end">Masuk</th></tr>
            </thead>
            <tbody>
                @forelse($payments as $p)
                <tr>
                    <td>{{ $p->tanggal_pembayaran }}</td>
                    <td>TRX/{{ str_pad((string)$p->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ optional($p->booking)->nama_lengkap }}</td>
                    <td>{{ optional($p->booking->service)->nama_layanan ?? '-' }} ({{ $p->booking->bookingServices->pluck('nama_paket')->join(', ') }})</td>
                    <td>{{ strtoupper($p->metode_pembayaran) }}</td>
                    <td class="text-end fw-bold">Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-secondary">Belum ada pemasukan pada periode ini.</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr><th colspan="5" class="text-end">Total Periode</th><th class="text-end">Rp {{ number_format($payments->sum('jumlah_bayar'), 0, ',', '.') }}</th></tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection