@extends('layouts.pelanggan')

@section('title', 'Penyimpanan Foto - Prime Studio')

@section('content')
<div class="panel-card">
    <div class="eyebrow mb-1">Penyimpanan & Penyerahan</div>
    <h4 class="fw-bold mb-1">Penyimpanan Foto Anda</h4>
    <p class="text-secondary small mb-4">
        Pantau status pengeditan foto dan pilih penyerahan: ambil sendiri ke Prime Studio atau dikirim ke rumah via Grab.
    </p>

    @if($bookings->isEmpty())
        <div class="text-center py-5 border rounded-4 bg-light">
            <i class="bi bi-folder2-open fs-1 text-secondary"></i>
            <p class="text-secondary mt-2 mb-0">Belum ada penyimpanan foto karena belum ada booking.</p>
        </div>
    @else
        <div class="row g-3">
            @foreach($bookings as $b)
            <div class="col-md-6">
                <div class="border rounded-4 p-4 bg-white h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <strong class="fs-6">{{ $b->kode_booking }}</strong><br>
                            <small class="text-secondary">{{ $b->tanggal_booking }} — {{ substr($b->waktu_booking, 0, 5) }}</small>
                        </div>
                        <span class="badge bg-info text-dark">{{ str_replace('_', ' ', $b->status) }}</span>
                    </div>

                    <div class="small mb-2">
                        <strong>Status Pengerjaan Foto:</strong><br>
                        @if($b->status_edit === 'selesai' || $b->status === 'foto_siap')
                            <span class="badge bg-success mt-1">Selesai — Siap Diunduh</span>
                        @else
                            <span class="badge bg-warning text-dark mt-1">Sedang Diproses Edit</span>
                        @endif
                    </div>

                    <div class="small mb-3">
                        <strong>Penyerahan Hasil:</strong><br>
                        @if($b->metode_penyerahan === 'kirim_grab')
                            <span class="badge bg-primary mt-1">Kirim ke Rumah via Grab</span><br>
                            <span class="text-secondary">Alamat: {{ $b->alamat_penyerahan ?? '-' }}</span>
                        @else
                            <span class="badge bg-secondary mt-1">Ambil Sendiri ke Tempat</span><br>
                            <span class="text-secondary">Depan SMAN 3 Subang, Kel. Pasirkareumbi, Subang</span>
                        @endif
                    </div>

                    <a href="{{ route('pelanggan.booking.photos', $b) }}" class="btn-dark-pill w-100 justify-content-center">
                        <i class="bi bi-download"></i> Buka & Unduh Foto ({{ $b->photos->count() }})
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection