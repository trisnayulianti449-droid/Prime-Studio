@extends('layouts.admin')

@section('title', 'Penyimpanan Foto')

@section('content')
<div class="panel-card mb-4">
    <div class="eyebrow mb-1">Manajemen Foto</div>
    <h4 class="fw-bold mb-1">Penyimpanan Foto Booking Disetujui</h4>
    <p class="text-secondary small mb-0">
        Hanya booking yang telah disetujui admin yang dapat dikelola fotonya.
    </p>
</div>

<div class="row g-3">
    @forelse($bookings as $b)
    <div class="col-md-6 col-lg-4">
        <div class="panel-card h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <strong>{{ $b->kode_booking }}</strong>
                <span class="badge bg-info text-dark">{{ str_replace('_', ' ', $b->status_edit ?? 'belum_dikerjakan') }}</span>
            </div>
            <div class="small text-secondary mb-1">
                <i class="bi bi-person me-1"></i> {{ $b->nama_lengkap ?? optional($b->user)->name }}
            </div>
            <div class="small text-secondary mb-2">
                <i class="bi bi-calendar-event me-1"></i> {{ $b->tanggal_booking }} {{ substr($b->waktu_booking, 0, 5) }}
            </div>
            <div class="small mb-3">
                <i class="bi bi-images me-1"></i> Jumlah Foto: <strong>{{ $b->photos->count() }}</strong>
            </div>
            <a href="{{ route('admin.photos.show', $b) }}" class="btn-dark-pill mt-auto justify-content-center">
                <i class="bi bi-folder2-open"></i> Kelola Foto
            </a>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="panel-card text-center py-4">
            <p class="text-secondary mb-0">Belum ada booking yang disetujui.</p>
        </div>
    </div>
    @endforelse
</div>
@endsection