@extends('layouts.pelanggan')

@section('title', 'Profil Studio - Prime Studio')

@section('content')
<style>
    .profil-logo-box {
        width: 150px;
        height: 150px;
        margin: 0 auto 14px;
        border-radius: 20px;
        background: #f0fdfa;
        border: 1px solid #99f6e4;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 12px;
        overflow: hidden;
    }
    .profil-logo-box img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    .profil-stat {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 12px;
        text-align: center;
    }
    .profil-stat .num {
        font-weight: 800;
        font-size: 1.1rem;
        color: #0f766e;
        line-height: 1.2;
    }
    .profil-stat .lbl {
        font-size: .72rem;
        color: #64748b;
        font-weight: 600;
    }
    .layanan-mini-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px;
        background: #ffffff;
        height: 100%;
        display: flex;
        gap: 12px;
        align-items: flex-start;
        transition: .2s;
    }
    .layanan-mini-card:hover {
        border-color: #0d9488;
        box-shadow: 0 6px 16px rgba(13, 148, 136, 0.08);
    }
    .layanan-mini-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #f0fdfa;
        color: #0d9488;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .fasilitas-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: .86rem;
        font-weight: 600;
        color: #334155;
    }
    .fasilitas-item i {
        color: #0d9488;
        font-size: 1rem;
    }
</style>

{{-- 1. HERO PROFIL STUDIO --}}
<div class="panel-card mb-4">
    <div class="row g-4 align-items-center">
        <div class="col-lg-4 text-center">
            <div class="profil-logo-box">
                <img src="{{ asset('images/logo-prime.jpeg') }}?v={{ time() }}"
                     alt="Logo Prime Studio"
                     onerror="this.onerror=null;this.parentElement.innerHTML='<div style=\'text-align:center;line-height:1.2;\'><div style=\'font-size:1.6rem;\'>📸</div><div style=\'font-weight:800;color:#0f766e;font-size:.95rem;\'>PRIME</div><div style=\'font-weight:800;color:#0f172a;font-size:.95rem;\'>STUDIO</div></div>';">
            </div>
            <h4 class="fw-bold mb-1">Prime Studio</h4>
            <div class="text-secondary small mb-3">Studio Fotografi Profesional</div>

            <div class="row g-2 mb-3">
                <div class="col-4">
                    <div class="profil-stat">
                        <div class="num">5</div>
                        <div class="lbl">Layanan</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="profil-stat">
                        <div class="num">2</div>
                        <div class="lbl">Metode Bayar</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="profil-stat">
                        <div class="num">100%</div>
                        <div class="lbl">Foto Privat</div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="https://wa.me/6285210401803?text=Halo%20Prime%20Studio%2C%20saya%20ingin%20bertanya%20tentang%20layanan%20fotografi."
                   target="_blank" class="btn-outline-pill btn-sm">
                    <i class="bi bi-whatsapp"></i> Hubungi WA
                </a>
                <a href="{{ route('pelanggan.booking.create') }}" class="btn-dark-pill btn-sm">
                    <i class="bi bi-calendar-plus"></i> Booking Sekarang
                </a>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="eyebrow mb-1">Profil Bisnis</div>
            <h4 class="fw-bold mb-3">Tentang Prime Studio</h4>
            <p class="text-secondary mb-3">
                <strong>Prime Studio</strong> menghadirkan layanan fotografi profesional dengan suasana studio yang nyaman dan hasil berkualitas.
                Kami melayani sesi Prewedding Studio, Keluarga / Wisuda, Maternity, Foto Grup, serta Personal / Profile untuk kebutuhan pribadi maupun instansi.
            </p>

            <div class="row g-3 small">
                <div class="col-md-6">
                    <div class="border rounded-4 p-3 bg-light h-100">
                        <div class="fw-bold mb-2"><i class="bi bi-geo-alt-fill me-1" style="color:var(--teal-primary);"></i> Alamat Studio</div>
                        <div class="text-secondary mb-2">Jl. Emo Kurniaatmaja No. 14, Pasirkareumbi, Subang, Jawa Barat</div>
                        <a href="https://www.google.com/maps/search/?api=1&query=Jl.+Emo+Kurniaatmaja+No.+14,+Pasirkareumbi,+Subang"
                           target="_blank" class="small fw-semibold text-decoration-none" style="color: var(--teal-dark);">
                            <i class="bi bi-map me-1"></i> Buka di Google Maps
                        </a>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-4 p-3 bg-light h-100">
                        <div class="fw-bold mb-2"><i class="bi bi-telephone-fill me-1" style="color:var(--teal-primary);"></i> Kontak & Media Sosial</div>
                        <div class="text-secondary mb-1">
                            <i class="bi bi-whatsapp me-1 text-success"></i>
                            <a href="https://wa.me/6285210401803" target="_blank" class="text-secondary text-decoration-none">0852 1040 1803</a>
                        </div>
                        <div class="text-secondary mb-1">
                            <i class="bi bi-instagram me-1 text-danger"></i>
                            <a href="https://instagram.com/prime.studio14" target="_blank" class="text-secondary text-decoration-none">@prime.studio14</a>
                        </div>
                        <div class="text-secondary">
                            <i class="bi bi-envelope me-1"></i> info@primestudio.test
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="border rounded-4 p-3 bg-light">
                        <div class="fw-bold mb-2"><i class="bi bi-clock-fill me-1" style="color:var(--teal-primary);"></i> Jam Operasional</div>
                        <div class="row">
                            <div class="col-sm-6 text-secondary">
                                <strong>Senin – Jumat:</strong> 08.00 – 17.00 WIB
                            </div>
                            <div class="col-sm-6 text-secondary">
                                <strong>Sabtu – Minggu:</strong> 09.00 – 16.30 WIB
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 2. VISI & MISI SINGKAT --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="panel-card h-100">
            <div class="eyebrow mb-1">Visi</div>
            <h6 class="fw-bold mb-2">Menjadi Studio Fotografi Terpercaya</h6>
            <p class="text-secondary small mb-0">
                Menjadi studio fotografi pilihan utama di Subang yang menghadirkan kenangan berkualitas, nyaman, dan terjangkau bagi setiap pelanggan.
            </p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="panel-card h-100">
            <div class="eyebrow mb-1">Misi</div>
            <h6 class="fw-bold mb-2">Pelayanan Ramah & Hasil Profesional</h6>
            <ul class="text-secondary small mb-0 ps-3">
                <li>Memberikan pengalaman pemotretan yang nyaman dan menyenangkan.</li>
                <li>Menghasilkan foto berkualitas dengan editing rapi dan tepat waktu.</li>
                <li>Menjaga privasi serta keamanan file foto pelanggan.</li>
            </ul>
        </div>
    </div>
</div>

{{-- 3. JENIS LAYANAN --}}
<div class="panel-card mb-4">
    <div class="eyebrow mb-1">Layanan</div>
    <h5 class="fw-bold mb-3">Jenis Layanan Prime Studio</h5>

    <div class="row g-3">
        <div class="col-md-6 col-lg-4">
            <div class="layanan-mini-card">
                <div class="layanan-mini-icon"><i class="bi bi-heart-fill"></i></div>
                <div>
                    <div class="fw-bold small">Foto Prewedding Studio</div>
                    <div class="text-secondary small">Sesi pasangan dengan konsep romantis & elegan.</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="layanan-mini-card">
                <div class="layanan-mini-icon"><i class="bi bi-mortarboard-fill"></i></div>
                <div>
                    <div class="fw-bold small">Foto Keluarga / Wisuda</div>
                    <div class="text-secondary small">Abadikan momen kelulusan & kebersamaan keluarga.</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="layanan-mini-card">
                <div class="layanan-mini-icon"><i class="bi bi-emoji-smile-fill"></i></div>
                <div>
                    <div class="fw-bold small">Foto Maternity</div>
                    <div class="text-secondary small">Sesi kehamilan yang hangat dan penuh makna.</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="layanan-mini-card">
                <div class="layanan-mini-icon"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="fw-bold small">Foto Grup</div>
                    <div class="text-secondary small">Foto bersama komunitas, sekolah, atau instansi.</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="layanan-mini-card">
                <div class="layanan-mini-icon"><i class="bi bi-person-badge-fill"></i></div>
                <div>
                    <div class="fw-bold small">Foto Personal / Profile</div>
                    <div class="text-secondary small">Foto profil profesional untuk karier & portofolio.</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 4. FASILITAS & KETENTUAN LAYANAN --}}
<div class="row g-4">
    <div class="col-lg-6">
        <div class="panel-card h-100">
            <div class="eyebrow mb-1">Fasilitas</div>
            <h5 class="fw-bold mb-3">Fasilitas Studio</h5>
            <div class="row g-2">
                <div class="col-sm-6"><div class="fasilitas-item"><i class="bi bi-camera-reels-fill"></i> Ruang Studio Nyaman</div></div>
                <div class="col-sm-6"><div class="fasilitas-item"><i class="bi bi-aspect-ratio-fill"></i> Background & Properti</div></div>
                <div class="col-sm-6"><div class="fasilitas-item"><i class="bi bi-snow"></i> Ruang Ber-AC</div></div>
                <div class="col-sm-6"><div class="fasilitas-item"><i class="bi bi-car-front-fill"></i> Area Parkir Tersedia</div></div>
                <div class="col-sm-6"><div class="fasilitas-item"><i class="bi bi-magic"></i> Editing Foto Profesional</div></div>
                <div class="col-sm-6"><div class="fasilitas-item"><i class="bi bi-shield-lock-fill"></i> Penyimpanan Foto Privat</div></div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="panel-card h-100">
            <div class="eyebrow mb-1">Informasi Tambahan</div>
            <h5 class="fw-bold mb-3">Ketentuan Layanan</h5>
            <ul class="text-secondary small mb-0 ps-3">
                <li class="mb-2">Harga paket mengikuti daftar <strong>price list resmi</strong> Prime Studio.</li>
                <li class="mb-2">Penambahan background: <strong>+Rp 50.000</strong>.</li>
                <li class="mb-2">Ganti kostum (bawa sendiri): <strong>+Rp 50.000</strong> per ganti.</li>
                <li class="mb-2">Booking baru diproses setelah <strong>disetujui admin</strong>.</li>
                <li class="mb-2">Metode pembayaran: <strong>Cash (Tunai)</strong> atau <strong>Transfer (TF)</strong>.</li>
                <li>Hasil foto dapat diambil di studio atau dikirim ke rumah via <strong>Grab</strong> setelah foto selesai.</li>
            </ul>
        </div>
    </div>
</div>
@endsection