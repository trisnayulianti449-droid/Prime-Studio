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

    /* Kalender Interaktif */
    .cal-day {
        position: relative;
        aspect-ratio: 1/1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: .9rem;
        cursor: pointer;
        background: #f8fafc;
        color: #0f172a;
        user-select: none;
        transition: .15s;
    }
    .cal-day:hover {
        background: #e2e8f0;
    }
    .cal-day.muted {
        opacity: .3;
        cursor: default;
        pointer-events: none;
    }
    .cal-day.has-booking::after {
        content: '';
        position: absolute;
        bottom: 4px;
        left: 50%;
        transform: translateX(-50%);
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #0ea5e9;
    }
    .cal-day.blocked::after {
        content: '';
        position: absolute;
        bottom: 4px;
        left: 50%;
        transform: translateX(-50%);
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #ec4899;
    }
    .cal-day.selected {
        outline: 2px solid #0d9488;
        background: #ccfbf1;
        color: #0f766e;
        font-weight: 700;
    }
</style>

<div class="panel-card">
    <div class="eyebrow mb-1">Formulir Pemesanan</div>
    <h4 class="fw-bold mb-1">Form Booking Jadwal</h4>
    <p class="text-secondary small mb-4">
        Pilih layanan, centang paket foto, isi data pelanggan dan jadwal pemotretan. Booking baru akan berstatus <strong>Menunggu Persetujuan</strong>.
    </p>

    {{-- KALENDER + PANEL JADWAL --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <button type="button" class="btn btn-sm btn-light" id="prevMonth">&lt;</button>
                    <h6 class="fw-bold mb-0" id="calTitle">—</h6>
                    <button type="button" class="btn btn-sm btn-light" id="nextMonth">&gt;</button>
                </div>
                <div class="d-grid" style="grid-template-columns:repeat(7,1fr); gap:4px; text-align:center;">
                    <div class="small text-muted">Min</div>
                    <div class="small text-muted">Sen</div>
                    <div class="small text-muted">Sel</div>
                    <div class="small text-muted">Rab</div>
                    <div class="small text-muted">Kam</div>
                    <div class="small text-muted">Jum</div>
                    <div class="small text-muted">Sab</div>
                </div>
                <div id="calGrid" class="d-grid mt-1" style="grid-template-columns:repeat(7,1fr); gap:4px;"></div>
                <div class="d-flex flex-wrap gap-3 mt-3 small text-muted">
                    <span><span class="d-inline-block rounded-circle" style="width:8px;height:8px;background:#0ea5e9;"></span> Ada booking aktif</span>
                    <span><span class="d-inline-block rounded-circle" style="width:8px;height:8px;background:#ec4899;"></span> Diblokir admin</span>
                    <span><span class="d-inline-block rounded-circle" style="width:8px;height:8px;background:#0d9488;"></span> Tanggal dipilih</span>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <div class="text-teal small fw-bold text-uppercase mb-1">Jadwal Terpakai</div>
                <h6 class="fw-bold mb-2">Booking Aktif & Blokir</h6>
                <div class="text-muted small mb-3" id="jadwalTerpakaiSubtitle">
                    Pilih tanggal di kalender untuk melihat jadwal terpakai.
                </div>
                <div id="jadwalTerpakaiList"></div>
            </div>
        </div>
    </div>

    @if($blockedSchedules->isNotEmpty())
        <div class="alert alert-warning">
            <strong>Jadwal yang diblokir admin:</strong>
            <ul class="mb-0 small">
                @foreach($blockedSchedules as $bs)
                    <li>
                        {{ $bs['tanggal'] ?? ($bs->tanggal ?? '-') }}
                        @php
                            $wm = is_array($bs) ? ($bs['waktu_mulai'] ?? null) : ($bs->waktu_mulai ?? null);
                            $ws = is_array($bs) ? ($bs['waktu_selesai'] ?? null) : ($bs->waktu_selesai ?? null);
                            $al = is_array($bs) ? ($bs['alasan'] ?? null) : ($bs->alasan ?? null);
                        @endphp
                        @if($wm && $ws)
                            ({{ substr($wm, 0, 5) }} – {{ substr($ws, 0, 5) }})
                        @else
                            (Seharian)
                        @endif
                        — {{ $al ?? 'Tanpa alasan' }}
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
                <input type="date" name="tanggal_booking" id="tanggal_booking"
                       value="{{ old('tanggal_booking') }}" min="{{ date('Y-m-d') }}"
                       class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Waktu / Jam</label>
                <select name="waktu_booking" id="waktu_booking" class="form-select" required>
                    <option value="">-- Pilih Jam --</option>
                </select>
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
    // ==== LOGIKA PAKET ====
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

<script>
    // ==== KALENDER & JADWAL TERPAKAI ====
    const bookedSchedules  = @json($bookedSchedules ?? []);
    const blockedSchedules = @json($blockedSchedules ?? []);
    const JAM_OPERASIONAL  = ['09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00'];

    let currentMonth = new Date().getMonth();
    let currentYear  = new Date().getFullYear();
    let selectedDate = document.getElementById('tanggal_booking')?.value || '';

    function pad(n){ return String(n).padStart(2,'0'); }
    function formatDate(y,m,d){ return `${y}-${pad(m+1)}-${pad(d)}`; }

    function hasActiveBooking(tgl){
        return bookedSchedules.some(b => b.tanggal === tgl);
    }

    function hasAnyBlocked(tgl){
        return blockedSchedules.some(b => b.tanggal === tgl);
    }

    function isBlockedFullDay(tgl){
        return blockedSchedules.some(b => b.tanggal === tgl && (!b.waktu_mulai || !b.waktu_selesai));
    }

    function getJamTerisi(tgl){
        const terisi = [];
        bookedSchedules.filter(b => b.tanggal === tgl).forEach(b => {
            terisi.push({
                jam: b.waktu,
                tipe: 'booking',
                info: (b.layanan || 'Booking') + ' (' + (b.kode || '-') + ')'
            });
        });
        blockedSchedules.filter(b => b.tanggal === tgl && b.waktu_mulai && b.waktu_selesai).forEach(b => {
            JAM_OPERASIONAL.forEach(jam => {
                if (jam >= b.waktu_mulai && jam <= b.waktu_selesai) {
                    terisi.push({
                        jam: jam,
                        tipe: 'blokir',
                        info: b.alasan || 'Diblokir admin'
                    });
                }
            });
        });
        return terisi;
    }

    function renderCalendar(){
        const grid = document.getElementById('calGrid');
        const title = document.getElementById('calTitle');
        const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        title.textContent = monthNames[currentMonth] + ' ' + currentYear;

        const firstDay = new Date(currentYear, currentMonth, 1).getDay();
        const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();

        let html = '';
        for (let i = 0; i < firstDay; i++) html += '<div class="cal-day muted"></div>';

        const todayStr = formatDate(new Date().getFullYear(), new Date().getMonth(), new Date().getDate());

        for (let d = 1; d <= daysInMonth; d++) {
            const tgl = formatDate(currentYear, currentMonth, d);
            const cls = ['cal-day'];
            if (tgl < todayStr) cls.push('muted');
            if (hasActiveBooking(tgl)) cls.push('has-booking');
            if (hasAnyBlocked(tgl)) cls.push('blocked'); // Blokir full day maupun parsial tetap bertitik pink
            if (selectedDate === tgl) cls.push('selected');

            html += `<div class="${cls.join(' ')}" data-tanggal="${tgl}">${d}</div>`;
        }
        grid.innerHTML = html;
    }

    function renderJadwalTerpakai(tgl){
        const panel = document.getElementById('jadwalTerpakaiList');
        const subtitle = document.getElementById('jadwalTerpakaiSubtitle');
        if (!panel || !subtitle) return;
        subtitle.textContent = 'Tanggal dipilih: ' + (tgl || '-');

        if (!tgl) {
            panel.innerHTML = `<div class="text-muted small">Pilih tanggal di kalender.</div>`;
            return;
        }

        const blockedToday = blockedSchedules.filter(b => b.tanggal === tgl);

        if (blockedToday.length > 0) {
            const fullDay = blockedToday.find(b => !b.waktu_mulai || !b.waktu_selesai);
            if (fullDay) {
                panel.innerHTML = `<div class="alert alert-danger py-2 mb-0">
                    <strong>Tanggal ini diblokir penuh oleh admin.</strong><br>${fullDay.alasan || ''}
                </div>`;
                return;
            }

            const infoList = blockedToday.map(b =>
                `<li>${b.waktu_mulai} – ${b.waktu_selesai} — ${b.alasan || 'Diblokir admin'}</li>`
            ).join('');

            const terisi = getJamTerisi(tgl);
            let jamHtml = '<div class="d-flex flex-wrap gap-2 mt-2">';
            JAM_OPERASIONAL.forEach(jam => {
                const item = terisi.find(t => t.jam === jam);
                jamHtml += item
                    ? `<span class="badge bg-danger py-2 px-3" title="${item.info}">${jam} • Terisi</span>`
                    : `<span class="badge bg-success py-2 px-3">${jam} • Kosong</span>`;
            });
            jamHtml += '</div>';

            panel.innerHTML = `
                <div class="alert alert-warning py-2 mb-2">
                    <strong>Ada blokir admin pada jam berikut:</strong>
                    <ul class="mb-0 small">${infoList}</ul>
                </div>
                ${jamHtml}
            `;
            return;
        }

        const terisi = getJamTerisi(tgl);
        if (terisi.length === 0) {
            panel.innerHTML = `<div class="text-muted small">Belum ada jadwal terpakai di tanggal ini. Semua jam tersedia ✅</div>`;
            return;
        }

        let html = '<div class="d-flex flex-wrap gap-2">';
        JAM_OPERASIONAL.forEach(jam => {
            const item = terisi.find(t => t.jam === jam);
            html += item
                ? `<span class="badge bg-danger py-2 px-3" title="${item.info}">${jam} • Terisi</span>`
                : `<span class="badge bg-success py-2 px-3">${jam} • Kosong</span>`;
        });
        html += '</div>';
        html += '<div class="small text-muted mt-2">Klik tanggal lain di kalender untuk melihat jadwal.</div>';
        panel.innerHTML = html;
    }

    function refreshWaktuOptions(){
        const waktuSelect = document.getElementById('waktu_booking');
        const tgl = selectedDate;
        if (!waktuSelect) return;

        const terisiSet = new Set(getJamTerisi(tgl).map(t => t.jam));
        const blockedAll = isBlockedFullDay(tgl);
        const currentVal = waktuSelect.value;

        waktuSelect.innerHTML = '<option value="">-- Pilih Jam --</option>';
        JAM_OPERASIONAL.forEach(jam => {
            const opt = document.createElement('option');
            opt.value = jam;
            const terpakai = terisiSet.has(jam) || blockedAll;
            opt.textContent = jam + (terpakai ? ' (Terisi)' : ' (Kosong)');
            if (terpakai) opt.disabled = true;
            if (currentVal === jam) opt.selected = true;
            waktuSelect.appendChild(opt);
        });
    }

    document.getElementById('calGrid').addEventListener('click', function (e) {
        const el = e.target.closest('[data-tanggal]');
        if (!el || el.classList.contains('muted')) return;

        selectedDate = el.getAttribute('data-tanggal');
        const inputTgl = document.getElementById('tanggal_booking');
        if (inputTgl) inputTgl.value = selectedDate;

        renderCalendar();
        renderJadwalTerpakai(selectedDate);
        refreshWaktuOptions();
    });

    document.getElementById('prevMonth').addEventListener('click', () => {
        currentMonth--;
        if (currentMonth < 0) { currentMonth = 11; currentYear--; }
        renderCalendar();
    });
    document.getElementById('nextMonth').addEventListener('click', () => {
        currentMonth++;
        if (currentMonth > 11) { currentMonth = 0; currentYear++; }
        renderCalendar();
    });

    document.getElementById('tanggal_booking').addEventListener('change', function () {
        selectedDate = this.value;
        renderCalendar();
        renderJadwalTerpakai(selectedDate);
        refreshWaktuOptions();
    });

    document.getElementById('waktu_booking').addEventListener('change', function () {
        if (!selectedDate) return;
        if (getJamTerisi(selectedDate).some(t => t.jam === this.value)) {
            alert('Jam tersebut sudah terisi. Silakan pilih jam lain.');
            this.value = '';
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        renderCalendar();
        if (selectedDate) {
            renderJadwalTerpakai(selectedDate);
            refreshWaktuOptions();
        }
    });
</script>
@endsection