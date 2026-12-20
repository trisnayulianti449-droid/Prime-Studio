@extends('layouts.pelanggan')

@section('title', 'Layanan & Paket - Prime Studio')

@section('content')
<style>
    .layanan-tile {
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        background: #fff;
        overflow: hidden;
        transition: .22s;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
    }
    .layanan-tile:hover {
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.09);
        border-color: #99f6e4;
    }
    .layanan-tile.active {
        border-color: #0d9488;
        box-shadow: 0 10px 24px rgba(13, 148, 136, 0.18);
    }

    .layanan-photo {
        width: 100%;
        height: 220px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
        overflow: hidden;
        border-bottom: 1px solid #f1f5f9;
    }
    .layanan-photo img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
    }

    .layanan-body { padding: 14px 16px 16px; }
    .layanan-title {
        font-weight: 800;
        font-size: 1.02rem;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .layanan-meta {
        font-size: .8rem;
        color: #64748b;
        margin-bottom: 10px;
    }
    .btn-lihat-paket {
        background: #f0fdfa;
        border: 1.5px solid #99f6e4;
        color: #0f766e;
        border-radius: 10px;
        padding: 9px 12px;
        font-weight: 700;
        font-size: .82rem;
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: .2s;
    }
    .btn-lihat-paket:hover { background: #ccfbf1; color: #0f766e; }

    .paket-panel {
        background: #ffffff;
        border: 1px solid #99f6e4;
        border-radius: 18px;
        padding: 18px;
        box-shadow: 0 10px 26px rgba(13, 148, 136, 0.08);
    }
    .paket-item {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #f8fafc;
        padding: 13px 15px;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .paket-item .nama {
        font-weight: 800;
        font-size: .93rem;
        color: #0f172a;
    }
    .paket-item .fasilitas {
        font-size: .8rem;
        color: #64748b;
        line-height: 1.5;
        white-space: pre-line;
        margin-top: 5px;
        flex: 1;
    }
    .paket-item .harga {
        font-weight: 800;
        font-size: 1rem;
        color: var(--teal-dark);
        margin-top: 8px;
    }

    .btn-booking {
        background: linear-gradient(135deg, var(--teal-primary), var(--blue-accent));
        color: #fff;
        border-radius: 10px;
        padding: 10px 16px;
        font-weight: 700;
        font-size: .86rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: .2s;
    }
    .btn-booking:hover {
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(13, 148, 136, 0.25);
    }
</style>

<div class="panel-card mb-4">
    <div class="eyebrow mb-1">Daftar Layanan</div>
    <h4 class="fw-bold mb-1">Layanan & Paket Foto</h4>
    <p class="text-secondary small mb-0">
        Klik <strong>Lihat Paket</strong> untuk menampilkan rincian paket layanan tersebut.
    </p>
</div>

@php
    // Pecah layanan menjadi baris berisi 3 kartu (desktop)
    $chunks = $layanans->chunk(3);
@endphp

@foreach($chunks as $chunkIndex => $chunk)
    <div class="row g-3 {{ $chunkIndex < $chunks->count() - 1 ? 'mb-3' : '' }}">
        @foreach($chunk as $layanan)
            @php
                $packages = $layanan->packages;
                $hargaMin = $packages->min('harga') ?? 0;
                $foto = $layanan->gambar ?: 'images/prime-studio.jpeg';
                $src = \Illuminate\Support\Str::startsWith($foto, ['http://', 'https://'])
                    ? $foto
                    : asset(str_replace('\\', '/', $foto));
                $panelId = 'paketPanel' . $layanan->id;
            @endphp

            <div class="col-md-6 col-lg-4">
                <div class="layanan-tile" id="tile-{{ $layanan->id }}">
                    <div class="layanan-photo">
                        <img src="{{ $src }}"
                             alt="{{ $layanan->nama_layanan }}"
                             onerror="this.onerror=null;this.src='{{ asset('images/prime-studio.jpeg') }}';">
                    </div>
                    <div class="layanan-body">
                        <div class="eyebrow mb-1">{{ $layanan->kategori ?? $layanan->nama_layanan }}</div>
                        <div class="layanan-title">{{ $layanan->nama_layanan }}</div>
                        <div class="layanan-meta">
                            {{ $packages->count() }} paket &bull; Mulai Rp {{ number_format($hargaMin, 0, ',', '.') }}
                        </div>
                        <button type="button"
                                class="btn-lihat-paket btn-toggle-panel"
                                data-target="#{{ $panelId }}"
                                data-tile="#tile-{{ $layanan->id }}">
                            <i class="bi bi-box-seam"></i>
                            <span>Lihat Paket</span>
                        </button>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- PANEL PAKET: diletakkan tepat di bawah baris kartu yang diklik --}}
        <div class="col-12">
            @foreach($chunk as $layanan)
                @php
                    $packages = $layanan->packages;
                    $panelId = 'paketPanel' . $layanan->id;
                @endphp
                <div id="{{ $panelId }}" class="paket-panel d-none mt-1" data-panel-for="tile-{{ $layanan->id }}">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <div class="eyebrow mb-1">Paket Layanan</div>
                            <h5 class="fw-bold mb-0">{{ $layanan->nama_layanan }}</h5>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 btn-close-panel">
                            <i class="bi bi-x-lg"></i> Tutup
                        </button>
                    </div>

                    @if($packages->isEmpty())
                        <p class="text-secondary small mb-0">Belum ada paket aktif untuk layanan ini.</p>
                    @else
                        <div class="row g-3 mb-3">
                            @foreach($packages as $p)
                            <div class="col-md-6 col-lg-4">
                                <div class="paket-item">
                                    <div class="nama">{{ $p->nama_paket }}</div>
                                    <div class="fasilitas">{{ $p->deskripsi_paket }}</div>
                                    <div class="harga">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="text-end">
                            <a href="{{ route('pelanggan.booking.create', ['layanan' => $layanan->nama_layanan]) }}" class="btn-booking">
                                Booking Layanan Ini <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buttons = document.querySelectorAll('.btn-toggle-panel');
        const closeButtons = document.querySelectorAll('.btn-close-panel');
        const panels = document.querySelectorAll('.paket-panel');
        const tiles = document.querySelectorAll('.layanan-tile');

        function closeAll(exceptId = null) {
            panels.forEach(p => { if (p.id !== exceptId) p.classList.add('d-none'); });
            tiles.forEach(t => t.classList.remove('active'));
            buttons.forEach(b => {
                const s = b.querySelector('span');
                if (s) s.textContent = 'Lihat Paket';
            });
        }

        buttons.forEach(btn => {
            btn.addEventListener('click', function () {
                const panel = document.querySelector(btn.dataset.target);
                const tile = document.querySelector(btn.dataset.tile);
                if (!panel) return;

                const isOpen = !panel.classList.contains('d-none');
                closeAll();

                if (!isOpen) {
                    panel.classList.remove('d-none');
                    if (tile) tile.classList.add('active');
                    const s = btn.querySelector('span');
                    if (s) s.textContent = 'Tutup Paket';
                    panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });
        });

        closeButtons.forEach(btn => btn.addEventListener('click', () => closeAll()));
    });
</script>
@endsection