<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Prime Studio - Studio Fotografi Profesional Subang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --teal-primary: #0d9488;
            --teal-dark: #0f766e;
            --teal-soft: #f0fdfa;
            --blue-accent: #0284c7;
            --slate-dark: #0f172a;
            --slate-muted: #64748b;
            --grey-border: #e2e8f0;
        }
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: #f4f7f9; color: var(--slate-dark); margin: 0; }

        .top-navbar {
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--grey-border);
            padding: 12px 0;
            position: sticky; top: 0; z-index: 1030;
        }
        .brand { display: inline-flex; align-items: center; gap: 10px; text-decoration: none; color: var(--slate-dark); }
        .brand img { height: 42px; width: auto; object-fit: contain; }
        .brand-name { font-weight: 800; font-size: 1.15rem; line-height: 1.1; }
        .brand-sub { font-size: .66rem; font-weight: 700; letter-spacing: .8px; color: var(--teal-primary); text-transform: uppercase; }

        .nav-link-top { color: #475569; text-decoration: none; font-weight: 600; font-size: .88rem; margin-right: 20px; }
        .nav-link-top:hover { color: var(--teal-dark); }

        .btn-login {
            background: #fff; color: var(--teal-dark);
            border: 1.5px solid #99f6e4; border-radius: 10px;
            padding: 8px 16px; font-weight: 700; font-size: .86rem; text-decoration: none;
        }
        .btn-login:hover { background: var(--teal-soft); color: var(--teal-dark); }

        .btn-register {
            background: linear-gradient(135deg, var(--teal-primary), var(--blue-accent));
            color: #fff; border-radius: 10px; padding: 9px 18px;
            font-weight: 700; font-size: .86rem; text-decoration: none;
            display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-register:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 8px 18px rgba(13,148,136,.25); }

        .hero {
            position: relative;
            background: linear-gradient(120deg, #eff6ff 0%, #f0fdfa 55%, #ffffff 100%);
            border: 1px solid var(--grey-border);
            border-radius: 24px; overflow: hidden;
            margin: 22px 0 26px; min-height: 320px;
            box-shadow: 0 10px 28px rgba(15,23,42,.05);
        }
        .hero-content { position: relative; z-index: 2; padding: 44px 36px; max-width: 600px; }
        .hero-eyebrow { font-size: .72rem; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; color: var(--blue-accent); margin-bottom: 6px; }
        .hero-title { font-size: 2.5rem; font-weight: 800; line-height: 1.12; margin-bottom: 14px; }
        .hero-desc { color: #475569; font-size: .96rem; line-height: 1.65; margin-bottom: 20px; }
        .hero-photo { position: absolute; right: 0; top: 0; bottom: 0; width: 55%; z-index: 1; overflow: hidden; }
        .hero-photo img { width: 100%; height: 100%; object-fit: cover; object-position: center; display: block; }
        .hero-photo::before {
            content: ""; position: absolute; inset: 0;
            background: linear-gradient(90deg, #ffffff 0%, rgba(255,255,255,.85) 12%, rgba(255,255,255,0) 42%);
            z-index: 2;
        }

        .section-title { font-weight: 800; font-size: 1.6rem; margin-bottom: 4px; }
        .section-desc { color: var(--slate-muted); font-size: .92rem; margin-bottom: 20px; }

        .card-soft {
            background: #fff; border: 1px solid var(--grey-border);
            border-radius: 18px; padding: 22px; height: 100%;
            box-shadow: 0 6px 18px rgba(15,23,42,.04);
        }

        .layanan-icon {
            width: 44px; height: 44px; border-radius: 12px;
            background: #ccfbf1; color: #0d9488;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.2rem; flex-shrink: 0;
        }
        .layanan-icon.blue { background: #dbeafe; color: #2563eb; }
        .layanan-icon.pink { background: #fce7f3; color: #db2777; }

        .galeri-frame {
            width: 100%; aspect-ratio: 4 / 3; background: #f8fafc;
            border-radius: 14px; display: flex; align-items: center; justify-content: center;
            padding: 8px; overflow: hidden; border: 1px solid var(--grey-border);
        }
        .galeri-frame img {
            max-width: 100%; max-height: 100%; width: auto; height: auto;
            object-fit: contain; border-radius: 8px; box-shadow: 0 4px 14px rgba(15,23,42,.1);
        }

        .contact-item {
            display: flex; align-items: flex-start; gap: 12px;
            background: #f8fafc; border: 1px solid #e2e8f0;
            border-radius: 13px; padding: 11px 13px;
            text-decoration: none; color: #334155; transition: .2s;
        }
        .contact-item:hover {
            background: #f0fdfa; border-color: #99f6e4; color: #0f766e;
        }
        .contact-item.static { cursor: default; }
        .contact-item.static:hover {
            background: #f8fafc; border-color: #e2e8f0; color: #334155;
        }
        .contact-icon {
            width: 36px; height: 36px; border-radius: 10px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1rem; flex-shrink: 0; background: #ccfbf1; color: #0d9488;
        }
        .contact-icon.map { background: #dbeafe; color: #2563eb; }
        .contact-icon.wa { background: #dcfce7; color: #16a34a; }
        .contact-icon.ig { background: #fce7f3; color: #db2777; }
        .contact-icon.clock { background: #fef3c7; color: #d97706; }
        .contact-icon.mail { background: #ede9fe; color: #7c3aed; }

        .contact-label {
            display: block; font-size: .68rem; font-weight: 700;
            letter-spacing: .6px; text-transform: uppercase;
            color: #94a3b8; margin-bottom: 2px;
        }
        .contact-value {
            display: block; font-size: .84rem; font-weight: 600; line-height: 1.35;
        }

        .contact-photo-box {
            width: 100%; height: 100%; min-height: 280px;
            background: #f8fafc; border: 1px solid #e2e8f0;
            border-radius: 16px; display: flex;
            align-items: center; justify-content: center;
            padding: 12px; overflow: hidden;
        }
        .contact-photo-box img {
            max-width: 100%; max-height: 100%;
            width: auto; height: auto;
            object-fit: contain; display: block;
            border-radius: 10px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.12);
        }

        .cta-box {
            background: linear-gradient(135deg, var(--teal-primary), var(--blue-accent));
            border-radius: 22px; padding: 38px 28px; color: #fff; text-align: center;
        }
        .cta-box h3 { font-weight: 800; }
        .btn-white {
            background: #fff; color: var(--teal-dark); border-radius: 10px;
            padding: 11px 22px; font-weight: 700; text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-white:hover { color: var(--teal-dark); transform: translateY(-1px); }

        .footer {
            background: #ffffff; border-top: 1px solid var(--grey-border);
            padding: 26px 0; margin-top: 36px; font-size: .84rem; color: var(--slate-muted);
        }

        @media (max-width: 991.98px) {
            .hero { display: flex; flex-direction: column; }
            .hero-photo { position: relative; width: 100%; height: 230px; }
            .hero-photo::before { background: linear-gradient(180deg, rgba(255,255,255,.85) 0%, rgba(255,255,255,0) 40%); }
            .hero-content { max-width: 100%; padding: 30px 22px; }
            .hero-title { font-size: 1.9rem; }
            .contact-photo-box { min-height: 240px; }
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="top-navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ url('/') }}" class="brand">
            <img src="{{ asset('images/logo2.jpeg') }}" alt="Prime Studio"
                 onerror="this.onerror=null;this.src='{{ asset('images/prime-studio.jpeg') }}';">
            <div>
                <div class="brand-name">Prime Studio</div>
                <div class="brand-sub">Photography</div>
            </div>
        </a>

        <div class="d-flex align-items-center">
            <a href="#layanan" class="nav-link-top d-none d-md-inline">Layanan</a>
            <a href="#galeri" class="nav-link-top d-none d-md-inline">Galeri</a>
            <a href="#kontak" class="nav-link-top d-none d-md-inline">Kontak</a>
            <a href="{{ route('login') }}" class="btn-login me-2">Masuk</a>
            <a href="{{ route('register') }}" class="btn-register">
                <i class="bi bi-person-plus"></i> Daftar
            </a>
        </div>
    </div>
</nav>

<div class="container">

    {{-- HERO --}}
    <section class="hero">
        <div class="hero-photo">
            <img src="{{ asset('images/foto-foto.jpeg') }}" alt="Prime Studio"
                 onerror="this.onerror=null;this.src='{{ asset('images/prime-studio.jpeg') }}';">
        </div>
        <div class="hero-content">
            <div class="hero-eyebrow">Momenmu, Ceritamu.</div>
            <h1 class="hero-title">Abadikan Momen Terbaikmu</h1>
            <p class="hero-desc">
                Prime Studio adalah studio fotografi profesional di Subang yang melayani sesi
                <strong>Prewedding</strong>, <strong>Keluarga</strong>, <strong>Wisuda</strong>, <strong>Maternity</strong>,
                <strong>Grup</strong>, dan <strong>Personal / Profile</strong>.
                Booking mudah, hasil berkualitas, foto tersimpan aman.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('register') }}" class="btn-register">
                    <i class="bi bi-person-plus"></i> Daftar Sekarang
                </a>
                <a href="{{ route('login') }}" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk
                </a>
            </div>
        </div>
    </section>

    {{-- KEUNGGULAN --}}
    <section class="mb-5">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="card-soft text-center">
                    <div class="mb-2" style="font-size:1.8rem;color:var(--blue-accent);"><i class="bi bi-camera-reels"></i></div>
                    <div class="fw-bold small">Fotografer Profesional</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-soft text-center">
                    <div class="mb-2" style="font-size:1.8rem;color:var(--blue-accent);"><i class="bi bi-gem"></i></div>
                    <div class="fw-bold small">Hasil Foto Berkualitas</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-soft text-center">
                    <div class="mb-2" style="font-size:1.8rem;color:var(--blue-accent);"><i class="bi bi-heart"></i></div>
                    <div class="fw-bold small">Pelayanan Ramah</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card-soft text-center">
                    <div class="mb-2" style="font-size:1.8rem;color:var(--blue-accent);"><i class="bi bi-shield-check"></i></div>
                    <div class="fw-bold small">Privasi Foto Terjaga</div>
                </div>
            </div>
        </div>
    </section>

    {{-- LAYANAN (TANPA FOTO) --}}
    <section id="layanan" class="mb-5">
        <div class="section-title">Layanan Kami</div>
        <div class="section-desc">Pilih layanan fotografi sesuai kebutuhan Anda. Daftar paket lengkap dapat dilihat setelah masuk ke akun pelanggan.</div>

        <div class="row g-3">
            <div class="col-6 col-lg-4">
                <div class="card-soft h-100 d-flex align-items-start gap-3">
                    <div class="layanan-icon"><i class="bi bi-heart-fill"></i></div>
                    <div>
                        <div class="fw-bold">Foto Prewedding Studio</div>
                        <div class="small text-secondary">Sesi pasangan dengan konsep romantis & elegan.</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-4">
                <div class="card-soft h-100 d-flex align-items-start gap-3">
                    <div class="layanan-icon blue"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <div class="fw-bold">Foto Keluarga</div>
                        <div class="small text-secondary">Abadikan momen kebersamaan keluarga tercinta.</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-4">
                <div class="card-soft h-100 d-flex align-items-start gap-3">
                    <div class="layanan-icon pink"><i class="bi bi-mortarboard-fill"></i></div>
                    <div>
                        <div class="fw-bold">Foto Wisuda</div>
                        <div class="small text-secondary">Rayakan kelulusan dengan foto wisuda berkesan.</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-4">
                <div class="card-soft h-100 d-flex align-items-start gap-3">
                    <div class="layanan-icon"><i class="bi bi-emoji-smile-fill"></i></div>
                    <div>
                        <div class="fw-bold">Foto Maternity</div>
                        <div class="small text-secondary">Sesi kehamilan yang hangat dan penuh makna.</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-4">
                <div class="card-soft h-100 d-flex align-items-start gap-3">
                    <div class="layanan-icon blue"><i class="bi bi-people"></i></div>
                    <div>
                        <div class="fw-bold">Foto Grup</div>
                        <div class="small text-secondary">Foto bersama komunitas, sekolah, atau instansi.</div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-4">
                <div class="card-soft h-100 d-flex align-items-start gap-3">
                    <div class="layanan-icon pink"><i class="bi bi-person-badge-fill"></i></div>
                    <div>
                        <div class="fw-bold">Foto Personal / Profile</div>
                        <div class="small text-secondary">Foto profil profesional untuk karier & portofolio.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- GALERI --}}
    <section id="galeri" class="mb-5">
        <div class="section-title">Galeri Portofolio</div>
        <div class="section-desc">Karya terpilih Prime Studio yang telah mendapatkan izin publikasi.</div>

        <div class="row g-3">
            @foreach([
                ['img' => 'preweding.jpeg', 'cat' => 'Prewedding', 'title' => 'Prewedding Elegan'],
                ['img' => 'wisuda.jpeg', 'cat' => 'Wisuda', 'title' => 'Wisuda Bahagia'],
                ['img' => 'maternity.jpeg', 'cat' => 'Maternity', 'title' => 'Maternity Hangat'],
                ['img' => 'keluarga.jpeg', 'cat' => 'Keluarga', 'title' => 'Keluarga Ceria'],
                ['img' => 'grup.jpeg', 'cat' => 'Grup', 'title' => 'Foto Grup Kompak'],
                ['img' => 'personal.jpeg', 'cat' => 'Personal', 'title' => 'Personal Profesional'],
            ] as $g)
            <div class="col-6 col-md-4">
                <div class="galeri-frame">
                    <img src="{{ asset('images/' . $g['img']) }}" alt="{{ $g['title'] }}"
                         onerror="this.onerror=null;this.src='{{ asset('images/prime-studio.jpeg') }}';">
                </div>
                <div class="mt-2">
                    <span class="badge bg-info text-dark">{{ $g['cat'] }}</span>
                    <div class="fw-bold small mt-1">{{ $g['title'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- KONTAK --}}
    <section id="kontak" class="mb-4">
        <div class="card-soft">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-6">
                    <div style="font-size:.7rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--blue-accent);margin-bottom:6px;">Kontak & Lokasi</div>
                    <h5 class="fw-bold mb-3">Kunjungi Prime Studio</h5>

                    <div class="d-flex flex-column gap-2">
                        <a href="https://www.google.com/maps/search/?api=1&query=Jl.+Emo+Kurniaatmaja+No.+14,+Pasirkareumbi,+Subang"
                           target="_blank" rel="noopener" class="contact-item">
                            <span class="contact-icon map"><i class="bi bi-geo-alt-fill"></i></span>
                            <span>
                                <span class="contact-label">Lokasi</span>
                                <span class="contact-value">Jl. Emo Kurniaatmaja No. 14, Pasirkareumbi, Subang, Jawa Barat</span>
                            </span>
                        </a>

                        <a href="https://wa.me/6285210401803" target="_blank" rel="noopener" class="contact-item">
                            <span class="contact-icon wa"><i class="bi bi-whatsapp"></i></span>
                            <span>
                                <span class="contact-label">WhatsApp</span>
                                <span class="contact-value">0852 1040 1803</span>
                            </span>
                        </a>

                        <a href="https://instagram.com/prime.studio14" target="_blank" rel="noopener" class="contact-item">
                            <span class="contact-icon ig"><i class="bi bi-instagram"></i></span>
                            <span>
                                <span class="contact-label">Instagram</span>
                                <span class="contact-value">@prime.studio14</span>
                            </span>
                        </a>

                        <a href="mailto:info@primestudio.test" class="contact-item">
                            <span class="contact-icon mail"><i class="bi bi-envelope-fill"></i></span>
                            <span>
                                <span class="contact-label">Email</span>
                                <span class="contact-value">info@primestudio.test</span>
                            </span>
                        </a>

                        <div class="contact-item static">
                            <span class="contact-icon clock"><i class="bi bi-clock-fill"></i></span>
                            <span>
                                <span class="contact-label">Jam Operasional</span>
                                <span class="contact-value">Senin–Jumat 08.00–17.00<br>Sabtu–Minggu 09.00–16.30</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 d-flex">
                    <div class="contact-photo-box w-100">
                        <img src="{{ asset('images/prime-studio.jpeg') }}" alt="Prime Studio"
                             onerror="this.onerror=null;this.src='{{ asset('images/logo2.jpeg') }}';">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="mb-4">
        <div class="cta-box">
            <h3 class="mb-2">Siap Mengabadikan Momen Terbaikmu?</h3>
            <p class="mb-4 opacity-75">Daftar sebagai pelanggan untuk melihat paket lengkap dan melakukan booking jadwal pemotretan.</p>
            <div class="d-flex justify-content-center flex-wrap gap-2">
                <a href="{{ route('register') }}" class="btn-white">
                    <i class="bi bi-person-plus"></i> Daftar Sekarang
                </a>
                <a href="{{ route('login') }}" class="btn-white">
                    <i class="bi bi-box-arrow-in-right"></i> Sudah Punya Akun? Masuk
                </a>
            </div>
        </div>
    </section>

</div>

{{-- FOOTER --}}
<footer class="footer">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>&copy; {{ date('Y') }} Prime Studio &bull; Studio nyaman &bull; Fotografer profesional &bull; Booking mudah</div>
        <div>
            <a href="{{ route('login') }}" class="text-decoration-none text-secondary me-3">Masuk</a>
            <a href="{{ route('register') }}" class="text-decoration-none text-secondary">Daftar</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>