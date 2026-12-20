@extends('layouts.pelanggan')

@section('title', 'Beranda - Prime Studio')

@section('content')
<style>
    /* ================= HERO ================= */
    .hero-wrap {
        position: relative;
        background: linear-gradient(120deg, #eff6ff 0%, #f0fdfa 55%, #ffffff 100%);
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        overflow: hidden;
        margin-bottom: 18px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        min-height: 260px;
    }
    .hero-content {
        position: relative;
        z-index: 2;
        padding: 34px 30px;
        max-width: 560px;
    }
    .hero-eyebrow {
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        color: #0284c7;
        margin-bottom: 6px;
    }
    .hero-title-big {
        font-size: 2.2rem;
        font-weight: 800;
        line-height: 1.12;
        color: #0f172a;
        margin-bottom: 14px;
    }
    .welcome-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ffffff;
        border: 1px solid #bae6fd;
        color: #0369a1;
        font-size: .8rem;
        font-weight: 700;
        padding: 5px 11px;
        border-radius: 999px;
        margin-bottom: 12px;
        box-shadow: 0 2px 6px rgba(2, 132, 199, 0.08);
    }
    .hero-sub {
        color: #475569;
        font-size: .92rem;
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* FOTO HERO */
    .hero-photo {
        position: absolute;
        right: 0;
        top: 0;
        bottom: 0;
        width: 55%;
        z-index: 1;
        overflow: hidden;
        border-radius: 0 22px 22px 0;
    }
    .hero-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }
    .hero-photo::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, #ffffff 0%, rgba(255,255,255,0.85) 12%, rgba(255,255,255,0) 40%);
        z-index: 2;
        pointer-events: none;
    }

    /* ================= STAT CARDS ================= */
    .stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        height: 100%;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        transition: .2s;
    }
    .stat-card:hover {
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
        transform: translateY(-2px);
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #e0f2fe;
        color: #0284c7;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }
    .stat-icon.green { background: #dcfce7; color: #16a34a; }
    .stat-icon.teal { background: #ccfbf1; color: #0d9488; }
    .stat-num { font-size: 1.65rem; font-weight: 800; line-height: 1.1; color: #0f172a; }
    .stat-label { font-size: .8rem; color: #64748b; font-weight: 600; }

    /* ================= INFO CARDS ================= */
    .info-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .info-eyebrow {
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #0284c7;
        margin-bottom: 6px;
    }
    .about-thumb {
        width: 110px;
        height: 110px;
        border-radius: 16px;
        overflow: hidden;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        padding: 6px;
    }
    .about-thumb img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
    }
    .btn-more {
        background: #ffffff;
        color: #0284c7;
        border: 1.5px solid #bae6fd;
        border-radius: 999px;
        padding: 7px 16px;
        font-weight: 700;
        font-size: .8rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: .2s;
    }
    .btn-more:hover { background: #e0f2fe; color: #0369a1; }

    /* Keunggulan: 4 kolom mengisi tinggi kartu tanpa ruang kosong */
    .feature-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        margin-top: 16px;
        flex: 1;
        align-items: stretch;
    }
    .feature-item {
        text-align: center;
        padding: 14px 8px;
        border-radius: 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: .2s;
    }
    .feature-item:hover {
        background: #f0fdfa;
        border-color: #99f6e4;
        transform: translateY(-2px);
    }
    .feature-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #e0f2fe;
        color: #0284c7;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    .feature-title {
        font-weight: 700;
        font-size: .8rem;
        color: #0f172a;
        line-height: 1.3;
    }

    /* ================= PORTOFOLIO ================= */
    .portfolio-frame {
        width: 100%;
        aspect-ratio: 4 / 3;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
        overflow: hidden;
    }
    .portfolio-frame img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
        border-radius: 8px;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);
        transition: transform .25s ease;
    }
    .portfolio-frame:hover img { transform: scale(1.02); }
    .portfolio-card-title { font-weight: 700; font-size: .92rem; color: #0f172a; line-height: 1.35; }

    /* Kontak strip */
    .contact-strip { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
    .contact-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-size: .78rem;
        font-weight: 600;
        padding: 6px 11px;
        border-radius: 9px;
        text-decoration: none;
        transition: .2s;
    }
    .contact-pill:hover { background: #f0fdfa; border-color: #99f6e4; color: #0f766e; }
    .contact-pill i { color: #0d9488; }

    @media (max-width: 991.98px) {
        .hero-wrap { display: flex; flex-direction: column; }
        .hero-photo {
            position: relative;
            width: 100%;
            height: 240px;
            border-radius: 0 0 22px 22px;
        }
        .hero-photo::before {
            background: linear-gradient(180deg, rgba(255,255,255,0.85) 0%, rgba(255,255,255,0) 40%);
        }
        .hero-content { max-width: 100%; }
    }
    @media (max-width: 767.98px) {
        .hero-title-big { font-size: 1.7rem; }
        .feature-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
</style>

{{-- ================= HERO ================= --}}
<div class="hero-wrap">
    <div class="hero-photo">
        <img src="{{ asset('images/foto-foto.jpeg') }}?v={{ time() }}"
             alt="Prime Studio"
             onerror="this.onerror=null;this.src='{{ asset('images/prime-studio.jpeg') }}';">
    </div>

    <div class="hero-content">
        <div class="hero-eyebrow">Momenmu, Ceritamu.</div>
        <h1 class="hero-title-big">Abadikan Momen Terbaikmu</h1>

        <div class="welcome-chip">
            <i class="bi bi-person-check-fill"></i>
            Selamat datang, {{ Auth::user()->name }}!
        </div>

        <p class="hero-sub">
            Wujudkan momen berharga bersama Prime Studio dengan layanan fotografi profesional
            — Prewedding, Keluarga/Wisuda, Maternity, Grup, dan Personal/Profile.
        </p>
    </div>
</div>

{{-- ================= RINGKASAN BOOKING ================= --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-calendar2-week"></i></div>
            <div>
                <div class="stat-num">{{ $totalBooking }}</div>
                <div class="stat-label">Total Booking</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check-circle"></i></div>
            <div>
                <div class="stat-num">{{ $bookingDisetujui }}</div>
                <div class="stat-label">Booking Disetujui</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon teal"><i class="bi bi-camera"></i></div>
            <div>
                <div class="stat-num">{{ $fotoSelesai }}</div>
                <div class="stat-label">Foto Selesai</div>
            </div>
        </div>
    </div>
</div>

{{-- ================= TENTANG + KEUNGGULAN ================= --}}
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="info-card">
            <div class="info-eyebrow">Tentang Prime Studio</div>
            <div class="d-flex gap-3 align-items-center">
                <div class="about-thumb">
                    <img src="{{ asset('images/logo-prime.jpeg') }}?v={{ time() }}"
                         alt="Prime Studio"
                         onerror="this.onerror=null;this.src='{{ asset('images/logo-prime.jpeg') }}';">
                </div>
                <div>
                    <h5 class="fw-bold mb-2">Prime Studio Photography</h5>
                    <p class="text-secondary small mb-3">
                        Studio fotografi profesional di Subang yang melayani berbagai kebutuhan dokumentasi,
                        mulai dari prewedding, keluarga, wisuda, maternity, hingga personal profile.
                    </p>
                    <a href="{{ route('pelanggan.profil') }}" class="btn-more">
                        Selengkapnya <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="contact-strip">
                <a href="https://www.google.com/maps/search/?api=1&query=Jl.+Emo+Kurniaatmaja+No.+14,+Pasirkareumbi,+Subang"
                   target="_blank" rel="noopener" class="contact-pill">
                    <i class="bi bi-geo-alt-fill"></i> Jl. Emo Kurniaatmaja No. 14, Subang
                </a>
                <a href="https://wa.me/6285210401803" target="_blank" rel="noopener" class="contact-pill">
                    <i class="bi bi-whatsapp"></i> 0852 1040 1803
                </a>
                <a href="https://instagram.com/prime.studio14" target="_blank" rel="noopener" class="contact-pill">
                    <i class="bi bi-instagram"></i> @prime.studio14
                </a>
                <span class="contact-pill">
                    <i class="bi bi-clock-fill"></i> Senin–Jumat 08.00–17.00 &bull; Sabtu–Minggu 09.00–16.30
                </span>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="info-card">
            <div class="info-eyebrow">Keunggulan Kami</div>
            <h5 class="fw-bold mb-0">Mengapa Memilih Prime Studio</h5>

            <div class="feature-grid">
                <div class="feature-item">
                    <div class="feature-icon"><i class="bi bi-camera-reels"></i></div>
                    <div class="feature-title">Fotografer Profesional</div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="bi bi-gem"></i></div>
                    <div class="feature-title">Hasil Foto Berkualitas</div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="bi bi-heart"></i></div>
                    <div class="feature-title">Pelayanan Ramah</div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                    <div class="feature-title">Privasi Foto Terjaga</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= GALERI PORTOFOLIO ================= --}}
<div class="panel-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <div class="eyebrow mb-1">Portofolio</div>
            <h5 class="fw-bold mb-0">Galeri Hasil Pemotretan</h5>
            <small class="text-secondary">Karya terpilih Prime Studio yang telah mendapatkan izin publikasi.</small>
        </div>
        <a href="{{ route('pelanggan.galeri') }}" class="btn-outline-pill btn-sm">Lihat Semua Galeri</a>
    </div>

    <div class="row g-3">
        @foreach(array_slice($portfolio, 0, 6) as $item)
        <div class="col-6 col-md-4">
            <div class="photo-card h-100">
                <a href="{{ asset($item['image']) }}" target="_blank" class="text-decoration-none">
                    <div class="portfolio-frame">
                        <img src="{{ asset($item['image']) }}"
                             alt="{{ $item['title'] }}"
                             onerror="this.onerror=null;this.src='{{ asset('images/prime-studio.jpeg') }}';">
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
</div>

{{-- ================= BOOKING TERAKHIR ================= --}}
<div class="panel-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <div class="eyebrow mb-1">Aktivitas Terbaru</div>
            <h5 class="fw-bold mb-0">Booking Terakhir Anda</h5>
        </div>
        <a href="{{ route('pelanggan.booking.index') }}" class="btn-outline-pill btn-sm">Lihat Semua</a>
    </div>

    @if($bookings->isEmpty())
        <p class="text-secondary mb-0">Belum ada booking. Silakan buka menu <strong>Booking Jadwal</strong> di sidebar untuk memulai.</p>
    @else
        <div class="row g-3">
            @foreach($bookings->take(3) as $b)
            <div class="col-md-6">
                <div class="border rounded-4 p-3 bg-white h-100">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <strong>{{ $b->kode_booking }}</strong><br>
                            <small class="text-secondary">{{ $b->tanggal_booking }} {{ substr($b->waktu_booking, 0, 5) }}</small>
                        </div>
                        @php
                            $statusLabel = match($b->status) {
                                'menunggu' => 'Menunggu Persetujuan',
                                'disetujui', 'dikonfirmasi' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                                'diproses' => 'Sedang Diproses',
                                'foto_siap', 'selesai' => 'Selesai',
                                'dibatalkan' => 'Dibatalkan',
                                default => ucfirst(str_replace('_', ' ', $b->status)),
                            };
                        @endphp
                        <span class="badge bg-info text-dark">{{ $statusLabel }}</span>
                    </div>
                    <div class="small mb-2">
                        <strong>Layanan/Paket:</strong>
                        @if($b->bookingServices->isNotEmpty())
                            {{ $b->bookingServices->pluck('nama_paket')->join(', ') }}
                        @else
                            {{ $b->service->nama_layanan ?? '-' }} ({{ $b->service->nama_paket ?? '-' }})
                        @endif
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('pelanggan.booking.receipt', $b) }}" class="btn btn-sm btn-outline-dark rounded-3">Struk</a>
                        @if(in_array($b->status, ['disetujui', 'dikonfirmasi', 'diproses', 'foto_siap', 'selesai']))
                            <a href="{{ route('pelanggan.booking.photos', $b) }}" class="btn btn-sm btn-dark rounded-3">
                                Lihat Foto ({{ $b->photos->count() }})
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection