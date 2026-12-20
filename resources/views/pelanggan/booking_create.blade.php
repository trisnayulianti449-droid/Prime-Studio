@extends('layouts.pelanggan')

@section('title', 'Booking Jadwal - Prime Studio')

@section('content')
<style>
    /* Card Paket Modern */
    .paket-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px;
        margin-bottom: 14px;
        transition: all .2s ease;
        position: relative;
    }
    .paket-card:hover {
        border-color: #99f6e4;
        box-shadow: 0 6px 18px rgba(13, 148, 136, 0.08);
    }
    .paket-card.selected {
        border-color: #0d9488;
        background: #f0fdfa;
        box-shadow: 0 8px 22px rgba(13, 148, 136, 0.14);
    }
    .paket-check-label {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        cursor: pointer;
        margin: 0;
        width: 100%;
    }
    .paket-checkbox {
        width: 22px;
        height: 22px;
        margin-top: 2px;
        accent-color: #0d9488;
        cursor: pointer;
        flex-shrink: 0;
    }
    .paket-nama {
        font-weight: 800;
        font-size: 1.02rem;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .paket-deskripsi {
        font-size: .84rem;
        color: #64748b;
        line-height: 1.55;
        white-space: pre-line;
        margin-bottom: 0;
    }
    .paket-harga-badge {
        background: #ffffff;
        border: 1px solid #99f6e4;
        color: #0f766e;
        font-weight: 800;
        font-size: 1rem;
        padding: 6px 12px;
        border-radius: 10px;
        white-space: nowrap;
        display: inline-block;
    }
    .paket-card.selected .paket-harga-badge {
        background: #0d9488;
        color: #ffffff;
        border-color: #0d9488;
    }
    .paket-controls {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        margin-top: 14px;
    }
    .paket-card.selected .paket-controls {
        background: #ffffff;
        border-color: #ccfbf1;
    }
    .paket-controls .form-label {
        font-size: .76rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 4px;
    }
    .subtotal-box {
        background: #ffffff;
        border: 1px dashed #cbd5e1;
        border-radius: 10px;
        padding: 8px 12px;
        text-align: right;
        height: 38px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .paket-card.selected .subtotal-box {
        border-color: #0d9488;
        background: #f0fdfa;
    }
    .subtotal-cell {
        font-weight: 800;
        font-size: .95rem;
        color: #0f766e;
        white-space: nowrap;
    }
    .total-bar {
        background: linear-gradient(135deg, #0f766e, #0284c7);
        color: #ffffff;
        border-radius: 16px;
        padding: 18px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 8px 20px rgba(13, 148, 136, 0.22);
        margin-bottom: 20px;
    }
    .total-bar .label {
        font-weight: 600;
        font-size: .95rem;
        opacity: .9;
    }
    .total-bar .amount {
        font-weight: 800;
        font-size: 1.5rem;
        letter-spacing: -.3px;
    }
</style>

<div class="panel-card">
    <div class="eyebrow mb-1">Formulir Pemesanan</div>
    <h4 class="fw-bold mb-1">Form Booking Jadwal</h4>
    <p class="text-secondary small mb-4">
        Pilih layanan, centang paket foto, isi data pelanggan dan jadwal pemotretan. Booking baru akan berstatus <strong>Menunggu Persetujuan</strong>.
    </p>

    @if($blockedSchedules->isNotEmpty())
        <div class="alert alert-warning">
            <strong>Jadwal yang diblokir admin:</strong>
            <ul class="mb-0 small">
                @foreach($blockedSchedules as $bs)
                    <li>
                        {{ $bs->tanggal }}
                        @if($bs->waktu_mulai && $bs->waktu_selesai)
                            ({{ substr($bs->waktu_mulai, 0, 5) }} – {{ substr($bs->waktu_selesai, 0, 5) }})
                        @else
                            (Seharian)
                        @endif
                        — {{ $bs->alasan ?? 'Tanpa alasan' }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pelanggan.booking.store') }}" id="bookingForm">
        @csrf

        {{-- 1. PILIH LAYANAN --}}
        <h6 class="fw-bold mb-3"><span class="badge bg-dark me-1">1</span> Pilih Layanan</h6>
        <div class="mb-4">
            <label class="form-label fw-semibold">Layanan Foto</label>
            <select id="layananSelect" class="form-select form-select-lg">
                @foreach($layananList as $lyn)
                    <option value="{{ $lyn }}" {{ $selectedLayanan === $lyn ? 'selected' : '' }}>{{ $lyn }}</option>
                @endforeach
            </select>
            <small class="text-secondary">Mengubah layanan akan menampilkan paket sesuai layanan tersebut.</small>
        </div>

        {{-- 2. DATA PELANGGAN --}}
        <h6 class="fw-bold mb-3"><span class="badge bg-dark me-1">2</span> Data Pelanggan</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', Auth::user()->name) }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">No. WhatsApp</label>
                <input type="text" name="no_whatsapp" value="{{ old('no_whatsapp', Auth::user()->no_whatsapp) }}"
                       class="form-control" inputmode="numeric" pattern="[0-9]+"
                       oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="email_pelanggan" value="{{ old('email_pelanggan', Auth::user()->email) }}" class="form-control" required>
            </div>
        </div>

        {{-- 3. JADWAL & PEMBAYARAN --}}
        <h6 class="fw-bold mb-3"><span class="badge bg-dark me-1">3</span> Jadwal & Metode Pembayaran</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Tanggal Pemotretan</label>
                <input type="date" name="tanggal_booking" value="{{ old('tanggal_booking') }}" min="{{ date('Y-m-d') }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Waktu / Jam</label>
                <input type="time" name="waktu_booking" value="{{ old('waktu_booking') }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Metode Pembayaran</label>
                <select name="metode_pembayaran_pilihan" class="form-select" required>
                    <option value="transfer" {{ old('metode_pembayaran_pilihan') === 'transfer' ? 'selected' : '' }}>Transfer (TF)</option>
                    <option value="cash" {{ old('metode_pembayaran_pilihan') === 'cash' ? 'selected' : '' }}>Cash (Tunai)</option>
                </select>
            </div>
        </div>

        {{-- 4. PILIH PAKET --}}
        <h6 class="fw-bold mb-2"><span class="badge bg-dark me-1">4</span> Pilih Paket Foto ({{ $selectedLayanan }})</h6>
        <div class="alert alert-light border small mb-3">
            <strong>Keterangan Opsi Background / Kostum:</strong>
            • Standar: <strong>Gratis</strong> &nbsp;|&nbsp;
            • Penambahan Background: <strong>+ Rp 50.000</strong> &nbsp;|&nbsp;
            • Ganti Kostum / Custom: <strong>+ Rp 50.000</strong>
        </div>

        <div class="mb-4">
            @foreach($services as $index => $s)
            @php
                $checked = old('paket.' . $index . '.service_id') == $s->id;
            @endphp
            <div class="paket-card paket-row {{ $checked ? 'selected' : '' }}" data-harga="{{ $s->harga }}">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <label class="paket-check-label">
                        <input type="checkbox"
                               class="form-check-input paket-checkbox paket-check"
                               name="paket[{{ $index }}][service_id]"
                               value="{{ $s->id }}"
                               {{ $checked ? 'checked' : '' }}>
                        <div>
                            <div class="paket-nama">{{ $s->nama_paket }}</div>
                            <div class="paket-deskripsi">{{ $s->deskripsi_paket }}</div>
                        </div>
                    </label>
                    <div>
                        <span class="paket-harga-badge">Rp {{ number_format($s->harga, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="paket-controls">
                    <div class="row g-3 align-items-end">
                        <div class="col-6 col-md-2">
                            <label class="form-label">Jumlah</label>
                            <input type="number"
                                   name="paket[{{ $index }}][jumlah]"
                                   value="{{ old('paket.' . $index . '.jumlah', 1) }}"
                                   min="1"
                                   class="form-control form-control-sm jumlah-input">
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label">Opsi Background</label>
                            <select name="paket[{{ $index }}][opsi_background]" class="form-select form-select-sm opsi-bg">
                                <option value="standar" {{ old('paket.' . $index . '.opsi_background', 'standar') === 'standar' ? 'selected' : '' }}>Standar (Gratis)</option>
                                <option value="tambah_bg" {{ old('paket.' . $index . '.opsi_background') === 'tambah_bg' ? 'selected' : '' }}>Tambah Background (+50.000)</option>
                                <option value="custom_bg" {{ old('paket.' . $index . '.opsi_background') === 'custom_bg' ? 'selected' : '' }}>Ganti Kostum/Custom (+50.000)</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label">Catatan Background</label>
                            <input type="text"
                                   name="paket[{{ $index }}][catatan_background]"
                                   value="{{ old('paket.' . $index . '.catatan_background') }}"
                                   class="form-control form-control-sm"
                                   placeholder="Contoh: Background putih / Baju adat">
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Subtotal</label>
                            <div class="subtotal-box">
                                <span class="subtotal-cell">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- TOTAL --}}
        <div class="total-bar">
            <div>
                <div class="label">Estimasi Total Transaksi</div>
                <small style="font-size:.75rem; opacity:.8;">Termasuk opsi background/kostum yang dipilih</small>
            </div>
            <div class="amount" id="totalDisplay">Rp 0</div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn-dark-pill px-4">
                <i class="bi bi-send-check"></i> Kirim Booking
            </button>
            <a href="{{ route('pelanggan.dashboard') }}" class="btn-outline-pill">Kembali</a>
        </div>
    </form>
</div>

<script>
    document.getElementById('layananSelect').addEventListener('change', function () {
        window.location.href = "{{ route('pelanggan.booking.create') }}?layanan=" + encodeURIComponent(this.value);
    });

    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function hitungTotal() {
        let total = 0;
        document.querySelectorAll('.paket-row').forEach(function (row) {
            const check = row.querySelector('.paket-check');
            const jumlah = parseInt(row.querySelector('.jumlah-input').value) || 0;
            const harga = parseInt(row.dataset.harga) || 0;
            const opsi = row.querySelector('.opsi-bg').value;

            let biayaBg = 0;
            if (opsi === 'tambah_bg' || opsi === 'custom_bg') biayaBg = 50000;

            let subtotal = check.checked ? ((harga + biayaBg) * jumlah) : 0;

            row.querySelector('.subtotal-cell').innerText = formatRupiah(subtotal);
            row.classList.toggle('selected', check.checked);
            total += subtotal;
        });
        document.getElementById('totalDisplay').innerText = formatRupiah(total);
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.paket-check, .jumlah-input, .opsi-bg').forEach(function (el) {
            el.addEventListener('change', hitungTotal);
            el.addEventListener('input', hitungTotal);
        });
        hitungTotal();
    });
</script>
@endsection