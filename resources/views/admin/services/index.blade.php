@extends('layouts.admin')

@section('title', 'Kelola Layanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <div class="eyebrow mb-1">Manajemen Layanan</div>
        <h4 class="fw-bold mb-0">Daftar Layanan</h4>
    </div>
    <a href="{{ route('admin.services.create') }}" class="btn-dark-pill">
        <i class="bi bi-plus-lg"></i> Tambah Layanan
    </a>
</div>

<div class="row g-3">
    @forelse($layanans as $l)
    <div class="col-md-6 col-lg-4">
        <div class="panel-card h-100 d-flex flex-column">

            @php
                $foto = $l->gambar ?: 'images/prime-studio.jpeg';
                $isUrl = \Illuminate\Support\Str::startsWith($foto, ['http://', 'https://']);
                $src = $isUrl ? $foto : asset(str_replace('\\', '/', $foto));
            @endphp

            <div class="rounded-3 mb-3 overflow-hidden bg-light" style="height: 170px;">
                <img src="{{ $src }}"
                     alt="{{ $l->nama_layanan }}"
                     style="width: 100%; height: 100%; object-fit: cover; display: block;"
                     onerror="this.onerror=null;this.src='{{ asset('images/prime-studio.jpeg') }}';">
            </div>

            <div class="d-flex justify-content-between align-items-start mb-1">
                <h6 class="fw-bold mb-0">{{ $l->nama_layanan }}</h6>
                <span class="badge bg-{{ $l->is_active ? 'success' : 'secondary' }}">
                    {{ $l->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>

            <small class="text-secondary d-block mb-2">
                {{ $l->kategori ?? '-' }} &bull; {{ $l->packages_count }} paket
            </small>

            <p class="small text-secondary flex-grow-1">
                {{ \Illuminate\Support\Str::limit($l->deskripsi, 110) }}
            </p>

            <div class="d-flex flex-wrap gap-2 mt-auto">
                <a href="{{ route('admin.packages.index', ['layanan_id' => $l->id]) }}"
                   class="btn btn-sm btn-outline-primary rounded-3">
                    <i class="bi bi-box-seam"></i> Lihat Paket
                </a>

                <a href="{{ route('admin.services.edit', $l) }}"
                   class="btn btn-sm btn-outline-dark rounded-3">
                    <i class="bi bi-pencil"></i> Edit
                </a>

                <form action="{{ route('admin.services.destroy', $l) }}" method="POST"
                      onsubmit="return confirm('Hapus layanan ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger rounded-3">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
        <div class="col-12">
            <div class="panel-card text-center py-4">
                <p class="text-secondary mb-0">Belum ada layanan. Klik <strong>Tambah Layanan</strong> untuk memulai.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection