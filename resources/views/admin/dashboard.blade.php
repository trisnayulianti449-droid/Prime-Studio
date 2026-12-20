@extends('layouts.admin')

@section('title', 'Dashboard Admin - Prime Studio')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctxDaily = document.getElementById('chartDaily');
        if (ctxDaily) {
            new Chart(ctxDaily, {
                type: 'line',
                data: {
                    labels: @json($dailyLabels),
                    datasets: [{
                        label: 'Pemasukan Harian (Rp)',
                        data: @json($dailyData),
                        borderColor: '#0d9488',
                        backgroundColor: 'rgba(13, 148, 136, 0.12)',
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#0284c7'
                    }]
                },
                options: { responsive: true, plugins: { legend: { display: false } } }
            });
        }

        const ctxMonthly = document.getElementById('chartMonthly');
        if (ctxMonthly) {
            new Chart(ctxMonthly, {
                type: 'bar',
                data: {
                    labels: @json($monthlyLabels),
                    datasets: [{
                        label: 'Pemasukan Bulanan (Rp)',
                        data: @json($monthlyData),
                        backgroundColor: '#0284c7',
                        borderRadius: 8
                    }]
                },
                options: { responsive: true, plugins: { legend: { display: false } } }
            });
        }
    });
</script>
@endpush

@section('content')
{{-- RINGKASAN OPERASIONAL --}}
<div class="eyebrow mb-2">Ringkasan Operasional</div>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="panel-card h-100">
            <div class="text-secondary small fw-semibold">Total Booking</div>
            <div class="fs-3 fw-bold">{{ $totalBooking }}</div>
            <i class="bi bi-journal-check text-secondary opacity-50"></i>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="panel-card h-100">
            <div class="text-secondary small fw-semibold">Menunggu Persetujuan</div>
            <div class="fs-3 fw-bold text-warning">{{ $menunggu }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="panel-card h-100">
            <div class="text-secondary small fw-semibold">Disetujui</div>
            <div class="fs-3 fw-bold" style="color:var(--blue-accent);">{{ $disetujui }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="panel-card h-100">
            <div class="text-secondary small fw-semibold">Ditolak</div>
            <div class="fs-3 fw-bold text-danger">{{ $ditolak }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="panel-card h-100">
            <div class="text-secondary small fw-semibold">Foto Diproses</div>
            <div class="fs-3 fw-bold" style="color:var(--teal-primary);">{{ $fotoDiproses }}</div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="panel-card h-100">
            <div class="text-secondary small fw-semibold">Foto Selesai</div>
            <div class="fs-3 fw-bold text-success">{{ $fotoSelesai }}</div>
        </div>
    </div>
</div>

{{-- RINGKASAN KEUANGAN --}}
<div class="eyebrow mb-2">Ringkasan Keuangan (Hanya Terverifikasi)</div>
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="panel-card h-100">
            <div class="text-secondary small fw-semibold">Total Pemasukan</div>
            <div class="fs-4 fw-bold" style="color:var(--teal-dark);">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="panel-card h-100">
            <div class="text-secondary small fw-semibold">Pemasukan Hari Ini</div>
            <div class="fs-4 fw-bold">Rp {{ number_format($pemasukanHariIni, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="panel-card h-100">
            <div class="text-secondary small fw-semibold">Pemasukan Bulan Ini</div>
            <div class="fs-4 fw-bold" style="color:var(--blue-accent);">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="panel-card">
            <div class="text-secondary small fw-semibold">Transaksi Berhasil</div>
            <div class="fs-3 fw-bold text-success">{{ $trxBerhasil }}</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="panel-card">
            <div class="text-secondary small fw-semibold">Transaksi Belum Dibayar</div>
            <div class="fs-3 fw-bold text-danger">{{ $trxBelumBayar }}</div>
        </div>
    </div>
</div>

{{-- GRAFIK --}}
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="panel-card h-100">
            <div class="eyebrow">Grafik Harian</div>
            <h6 class="fw-bold mb-3">Pemasukan 7 Hari Terakhir</h6>
            <canvas id="chartDaily" height="200"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel-card h-100">
            <div class="eyebrow">Grafik Bulanan</div>
            <h6 class="fw-bold mb-3">Pemasukan 6 Bulan Terakhir</h6>
            <canvas id="chartMonthly" height="200"></canvas>
        </div>
    </div>
</div>

{{-- AKTIVITAS TERBARU --}}
<div class="row g-4">
    <div class="col-lg-6">
        <div class="panel-card h-100">
            <div class="eyebrow">Aktivitas Terbaru</div>
            <h6 class="fw-bold mb-3">Booking Terbaru</h6>
            @forelse($recentBookings as $b)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2 small">
                    <div>
                        <strong>{{ $b->kode_booking }}</strong> — {{ $b->nama_lengkap ?? optional($b->user)->name }}<br>
                        <span class="text-secondary">{{ $b->tanggal_booking }} &bull; {{ $b->service->nama_layanan ?? '-' }}</span>
                    </div>
                    <span class="badge bg-info text-dark">{{ str_replace('_', ' ', $b->status) }}</span>
                </div>
            @empty
                <p class="text-secondary small">Belum ada booking.</p>
            @endforelse
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel-card h-100">
            <div class="eyebrow">Aktivitas Terbaru</div>
            <h6 class="fw-bold mb-3">Pembayaran Terbaru</h6>
            @forelse($recentPayments as $p)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2 small">
                    <div>
                        <strong>TRX/{{ str_pad((string)$p->id, 4, '0', STR_PAD_LEFT) }}</strong> — {{ optional($p->booking)->nama_lengkap ?? '-' }}<br>
                        <span class="text-secondary">{{ strtoupper($p->metode_pembayaran) }} &bull; Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}</span>
                    </div>
                    <span class="badge bg-{{ $p->status_pembayaran === 'terverifikasi' ? 'success' : ($p->status_pembayaran === 'ditolak' ? 'danger' : 'warning text-dark') }}">
                        {{ ucfirst($p->status_pembayaran) }}
                    </span>
                </div>
            @empty
                <p class="text-secondary small">Belum ada pembayaran.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection