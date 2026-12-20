@extends('layouts.pelanggan')

@section('title', 'Galeri Portofolio - Prime Studio')

@section('content')
<style>
    .portfolio-frame-lg {
        width: 100%;
        aspect-ratio: 4 / 3;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 14px;
        overflow: hidden;
    }
    .portfolio-frame-lg img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
        border-radius: 10px;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.14);
        transition: transform .25s ease;
    }
    .portfolio-frame-lg:hover img {
        transform: scale(1.02);
    }
    .portfolio-card-title {
        font-weight: 700;
        font-size: .98rem;
        color: #0f172a;
    }
</style>

<div class="panel-card mb-4">
    <div class="eyebrow mb-1">Portofolio Prime Studio</div>
    <h4 class="fw-bold mb-1">Galeri Hasil Pemotretan</h4>
    <p class="text-secondary small mb-0">
        Kumpulan karya terpilih Prime Studio yang telah mendapatkan izin publikasi. Klik foto untuk melihat resolusi penuh. Terpisah dari penyimpanan foto pribadi pelanggan.
    </p>
</div>

<div class="row g-4">
    @foreach($portfolio as $item)
    <div class="col-md-6 col-lg-4">
        <div class="photo-card h-100">
            <a href="{{ asset($item['image']) }}" target="_blank" class="text-decoration-none">
                <div class="portfolio-frame-lg">
                    <img src="{{ asset($item['image']) }}"
                         alt="{{ $item['title'] }}"
                         onerror="this.onerror=null;this.src='{{ asset('images/prime-studio.jpg') }}';">
                </div>
            </a>
            <div class="p-3">
                <span class="badge bg-info text-dark mb-1">{{ $item['category'] }}</span>
                <div class="portfolio-card-title">{{ $item['title'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection