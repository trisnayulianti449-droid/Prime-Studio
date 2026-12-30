@extends('layouts.pelanggan')

@section('title', 'Layanan & Paket - Prime Studio')

@section('content')
<style>
    .layanan-grid-card {
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        background: #fff;
        overflow: hidden;
        transition: .25s;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
    }
    .layanan-grid-card:hover {
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.09);
        border-color: #99f6e4;
    }

    .layanan-photo-frame {
        width: 100%;
        height: 240px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
        overflow: hidden;
        border-bottom: 1px solid #f1f5f9;
    }
    .layanan-photo-frame img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
    }

    .layanan-card-body {
        padding: 16px 18px 18px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .layanan-card-title {
        font-weight: 800;
        font-size: 1.02rem;
        color: #0f172a;
        margin-bottom: 3px;
    }
    .layanan-card-meta {
        font-size: .82rem;
        color: #64748b;
        margin-bottom: 12px;
    }
    .btn-toggle-paket {
        background: #f0fdfa;
        border: 1.5px solid #99f6e4;
        color: #0f766e;
        border-radius: 10px;
        padding: 9px 14px;
        font-weight: 700;
        font-size: .84rem;
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: .2s;
        cursor: pointer;
    }
    .btn-toggle-paket:hover {
        background: #ccfbf1;
        color: #0f766e;
    }

    .paket-list-wrap {
        border-top: 1px dashed #e2e8f0;
        padding: 14px 16px 16px;
        background: #ffffff;
    }
    .paket-box {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 11px 13px;
        background: #f8fafc;
        height: 100%;
    }
    .paket-box .nama {
        font-weight: 800;
        font-size: .88rem;
        color: #0f172a;
    }
    .paket-box .fasilitas {
        font-size: .78rem;
        color: #64748b;
        line-height: 1.45;
        white-space: pre-line;
        margin-top: 4px;
    }
    .paket-box .harga {
        font-weight: 800;
        font-size: .95rem;
        color: var(--teal-dark);
        margin-top: 6px;
    }

    .btn-booking-card {
        background: linear-gradient(135deg, var(--teal-primary), var(--blue-accent));
        color: #fff;
        border-radius: 10px;
        padding: 10px 16px;
        font-weight: 700;
        font-size: .84rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        transition: .2s;
    }
    .btn-booking-card:hover {
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(13, 148, 136, 0.25);
    }
</style>

<div class="panel-card mb-4">
    <div class="eyebrow mb-1">Daftar Layanan</div>
    <h4 class="fw-bold mb-1">Layanan & Paket Foto</h4>
    <p class="text-secondary small mb-0">
        Pilih layanan yang sesuai, lalu klik <strong>Lihat Paket</strong> untuk melihat daftar paketnya.
    </p>
</div>

<div class="row g-4">
    @forelse($layanans as $layanan)
        @php
            $packages = $layanan->packages;
            $hargaMin = $packages->min('harga') ?? 0;
            $foto = $layanan->gambar ?: 'images/prime-studio.jpeg';
            $src = \Illuminate\Support\Str::startsWith($foto, ['http://', 'https://'])
                ? $foto
                : asset(str_replace('\\', '/', $foto));
            $collapseId = 'paketLayanan' . $layanan->id;
        @endphp

        <div class="col-md-6 col-lg-4">
            <div class="layanan-grid-card">
                {{-- FOTO LAYANAN --}}
                <div class="layanan-photo-frame">
                    <img src="{{ $src }}"
                         alt="{{ $layanan->nama_layanan }}"
                         onerror="this.onerror=null;this.src='{{ asset('images/prime-studio.jpeg') }}';">
                </div>

                <div class="layanan-card-body">
                    <div class="eyebrow mb-1">{{ $layanan->kategori ?? $layanan->nama_layanan }}</div>
                    <div class="layanan-card-title">{{ $layanan->nama_layanan }}</div>
                    <div class="layanan-card-meta">
                        {{ $packages->count() }} paket &bull; Mulai Rp {{ number_format($hargaMin, 0, ',', '.') }}
                    </div>

                    <button type="button" class="btn-toggle-paket mt-auto"
                            data-bs-toggle="collapse"
                            data-bs-target="#{{ $collapseId }}"
                            aria-expanded="false"
                            aria-controls="{{ $collapseId }}">
                        <i class="bi bi-box-seam"></i> Lihat Paket
                    </button>
                </div>

                {{-- PANEL PAKET (muncul saat diklik) --}}
                <div id="{{ $collapseId }}" class="collapse paket-list-wrap">
                    @if($packages->isEmpty())
                        <p class="text-secondary small mb-0">Belum ada paket aktif.</p>
                    @else
                        <div class="row g-2 mb-3">
                            @foreach($packages as $p)
                            <div class="col-12">
                                <div class="paket-box">
                                    <div class="nama">{{ $p->nama_paket }}</div>
                                    <div class="fasilitas">{{ $p->deskripsi_paket }}</div>
                                    <div class="harga">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <a href="{{ route('pelanggan.booking.create', ['layanan' => $layanan->nama_layanan]) }}"
                           class="btn-booking-card">
                            Booking Layanan Ini <i class="bi bi-arrow-right"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="panel-card text-center py-4">
                <p class="text-secondary mb-0">Belum ada layanan aktif.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection