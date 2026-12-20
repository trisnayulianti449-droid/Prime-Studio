@extends('layouts.admin')

@section('title', 'Kelola Paket Foto')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <div class="eyebrow mb-1">Manajemen Paket</div>
        <h4 class="fw-bold mb-0">Kelola Paket Foto</h4>
    </div>
    <a href="{{ route('admin.packages.create') }}" class="btn-dark-pill">
        <i class="bi bi-plus-lg"></i> Tambah Paket
    </a>
</div>

@if(request('layanan_id'))
    <div class="alert alert-light border small d-flex justify-content-between align-items-center">
        <span>Menampilkan paket untuk layanan terpilih.</span>
        <a href="{{ route('admin.packages.index') }}" class="fw-semibold">Tampilkan Semua Paket</a>
    </div>
@endif

<div class="row g-3">
    @forelse($packages as $p)
    <div class="col-md-6 col-lg-4">
        <div class="panel-card h-100 d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="badge bg-info text-dark">{{ $p->kategori ?? $p->nama_layanan }}</span>
                <span class="badge bg-{{ $p->is_active ? 'success' : 'secondary' }}">
                    {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
            <h6 class="fw-bold mb-1">{{ $p->nama_paket }}</h6>
            <small class="text-secondary d-block mb-2">
                <i class="bi bi-grid me-1"></i> {{ $p->nama_layanan }}
            </small>
            <div class="fw-bold fs-5 mb-2" style="color: var(--teal-dark);">
                Rp {{ number_format($p->harga, 0, ',', '.') }}
            </div>
            <p class="small text-secondary flex-grow-1 mb-3" style="white-space: pre-line;">
                {{ \Illuminate\Support\Str::limit($p->deskripsi_paket, 140) }}
            </p>
            <div class="d-flex gap-2 mt-auto">
                <a href="{{ route('admin.packages.edit', $p) }}" class="btn btn-sm btn-outline-dark rounded-3">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <form action="{{ route('admin.packages.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus paket foto ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger rounded-3"><i class="bi bi-trash"></i> Hapus</button>
                </form>
            </div>
        </div>
    </div>
    @empty
        <div class="col-12"><div class="panel-card text-center py-4"><p class="text-secondary mb-0">Belum ada paket foto.</p></div></div>
    @endforelse
</div>
@endsection