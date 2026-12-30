@extends('layouts.pelanggan')

@section('title', 'Booking Jadwal - Prime Studio')

@section('content')
<style>
    .cal-wrap { background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:14px; }
    .cal-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:10px; }
    .cal-title { font-weight:800; font-size:1rem; color:#0f172a; }
    .cal-nav { border:1px solid #e2e8f0; background:#fff; border-radius:8px; padding:4px 10px; cursor:pointer; color:#334155; }
    .cal-nav:hover { background:#f0fdfa; border-color:#99f6e4; color:#0f766e; }
    .cal-grid { display:grid; grid-template-columns:repeat(7, minmax(0,1fr)); gap:4px; }
    .cal-day-name { text-align:center; font-size:.7rem; font-weight:700; color:#94a3b8; padding:4px 0; }
    .cal-cell {
        position:relative; text-align:center; padding:8px 0; border-radius:10px; font-size:.82rem;
        font-weight:600; color:#334155; cursor:pointer; border:1px solid transparent; background:#f8fafc;
    }
    .cal-cell:hover { border-color:#99f6e4; background:#f0fdfa; }
    .cal-cell.other-month { color:#cbd5e1; background:#fff; cursor:default; }
    .cal-cell.today { border-color:#0284c7; color:#0284c7; }
    .cal-cell.booked { background:#e0f2fe; color:#0369a1; }
    .cal-cell.blocked { background:#fee2e2; color:#b91c1c; }
    .cal-cell.selected { background:#0d9488; color:#fff; }
    .cal-dots { display:flex; justify-content:center; gap:2px; margin-top:3px; }
    .cal-dot { width:5px; height:5px; border-radius:50%; background:#0284c7; }
    .cal-dot.block { background:#dc2626; }

    .jadwal-item {
        display:flex; justify-content:space-between; align-items:center; gap:8px;
        border:1px solid #e2e8f0; border-radius:10px; padding:8px 10px; background:#f8fafc; font-size:.8rem;
    }
    .jadwal-item .jam { font-weight:800; color:#0f766e; }

    .legenda { display:flex; flex-wrap:wrap; gap:10px; font-size:.75rem; color:#64748b; margin-top:10px; }
    .legenda span { display:inline-flex; align-items:center; gap:5px; }
    .legenda .box { width:10px; height:10px; border-radius:3px; display:inline-block; }
</style>

<div class="panel-card">
    <div class="eyebrow mb-1">Formulir Pemesanan</div>
    <h4 class="fw-bold mb-1">Form Booking Jadwal</h4>
    <p class="text-secondary small mb-4">
        Pilih layanan, centang paket foto, isi data pelanggan dan jadwal pemotretan. Booking baru akan berstatus <strong>Menunggu Persetujuan</strong>.
    </p>

    {{-- KALENDER & JADWAL --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="cal-wrap">
                <div class="cal-header">
                    <button type="button" class="cal-nav" id="prevMonth"><i class="bi bi-chevron-left"></i></button>
                    <div class="cal-title" id="calTitle">-</div>
                    <button type="button" class="cal-nav" id="nextMonth"><i class="bi bi-chevron-right"></i></button>
                </div>
                <div class="cal-grid" id="calGrid"></div>
                <div class="legenda">
                    <span><i class="box" style="background:#e0f2fe;"></i> Ada booking aktif</span>
                    <span><i class="box" style="background:#fee2e2;"></i> Diblokir admin</span>
                    <span><i class="box" style="background:#0d9488;"></i> Tanggal dipilih</span>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="panel-card h-100">
                <div class="eyebrow mb-1">Jadwal Terpakai</div>
                <h6 class="fw-bold mb-2">Booking Aktif & Blokir</h6>
                <div id="jadwalList" class="d-flex flex-column gap-2" style="max-height:260px; overflow-y:auto;"></div>
                <div class="alert alert-warning small mt-3 mb-0 d-none" id="blockedInfo"></div>
            </div>
        </div>
    </div>

    @if($blockedSchedules->isNotEmpty())
        <div class="alert alert-warning">
            <strong>Jadwal yang diblokir admin:</strong>
            <ul class="mb-0 small">
                @foreach($blockedSchedules as $bs)
                    <li>
                        {{ $bs['tanggal'] }}
                        @if(! empty($bs['waktu_mulai']) && ! empty($bs['waktu_selesai']))
                            ({{ substr($bs['waktu_mulai'], 0, 5) }} – {{ substr($bs['waktu_selesai'], 0, 5) }})
                        @else
                            (Seharian)
                        @endif
                        — {{ $bs['alasan'] ?? 'Tanpa alasan' }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pelanggan.booking.store') }}" id="bookingForm">
        @csrf

        <h6 class="fw-bold mb-3">1. Pilih Layanan</h6>
        <div class="mb-4">
            <label class="form-label fw-semibold">Layanan Foto</label>
            <select id="layananSelect" class="form-select form-select-lg">
                @foreach($layananList as $lyn)
                    <option value="{{ $lyn }}" {{ $selectedLayanan === $lyn ? 'selected' : '' }}>{{ $lyn }}</option>
                @endforeach
            </select>
            <small class="text-secondary">Mengubah layanan akan menampilkan paket sesuai layanan tersebut.</small>
        </div>

        <h6 class="fw-bold mb-3">2. Data Pelanggan</h6>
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

        <h6 class="fw-bold mb-3">3. Jadwal & Metode Pembayaran</h6>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Tanggal Pemotretan</label>
                <input type="date" id="tanggalBooking" name="tanggal_booking" value="{{ old('tanggal_booking') }}" min="{{ date('Y-m-d') }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Waktu / Jam</label>
                <input type="time" id="waktuBooking" name="waktu_booking" value="{{ old('waktu_booking') }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Metode Pembayaran</label>
                <select name="metode_pembayaran_pilihan" class="form-select" required>
                    <option value="transfer" {{ old('metode_pembayaran_pilihan') === 'transfer' ? 'selected' : '' }}>Transfer (TF)</option>
                    <option value="cash" {{ old('metode_pembayaran_pilihan') === 'cash' ? 'selected' : '' }}>Cash (Tunai)</option>
                </select>
            </div>
        </div>

        <h6 class="fw-bold mb-3">4. Pilih Paket Foto ({{ $selectedLayanan }})</h6>
        <div class="alert alert-light border small">
            <strong>Keterangan Opsi Background / Kostum:</strong>
            • Standar: <strong>Gratis</strong> &nbsp;|&nbsp;
            • Penambahan Background: <strong>+ Rp 50.000</strong> &nbsp;|&nbsp;
            • Ganti Kostum / Custom: <strong>+ Rp 50.000</strong>
        </div>

        <div class="mb-4">
            @foreach($services as $index => $s)
            @php $checked = old('paket.' . $index . '.service_id') == $s->id; @endphp
            <div class="paket-card paket-row mb-3 border rounded-4 p-3 {{ $checked ? 'border-success bg-light' : '' }}" data-harga="{{ $s->harga }}">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <label class="d-flex align-items-start gap-2" style="cursor:pointer;">
                        <input type="checkbox" class="form-check-input paket-checkbox paket-check mt-1"
                               name="paket[{{ $index }}][service_id]" value="{{ $s->id }}" {{ $checked ? 'checked' : '' }}>
                        <div>
                            <div class="fw-bold">{{ $s->nama_paket }}</div>
                            <div class="small text-secondary" style="white-space: pre-line;">{{ $s->deskripsi_paket }}</div>
                        </div>
                    </label>
                    <span class="badge bg-light text-dark border">Rp {{ number_format($s->harga, 0, ',', '.') }}</span>
                </div>

                <div class="row g-2 mt-2 align-items-end">
                    <div class="col-6 col-md-2">
                        <label class="form-label small">Jumlah</label>
                        <input type="number" name="paket[{{ $index }}][jumlah]" value="{{ old('paket.' . $index . '.jumlah', 1) }}" min="1" class="form-control form-control-sm jumlah-input">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small">Opsi Background</label>
                        <select name="paket[{{ $index }}][opsi_background]" class="form-select form-select-sm opsi-bg">
                            <option value="standar" {{ old('paket.' . $index . '.opsi_background', 'standar') === 'standar' ? 'selected' : '' }}>Standar (Gratis)</option>
                            <option value="tambah_bg" {{ old('paket.' . $index . '.opsi_background') === 'tambah_bg' ? 'selected' : '' }}>Tambah Background (+50.000)</option>
                            <option value="custom_bg" {{ old('paket.' . $index . '.opsi_background') === 'custom_bg' ? 'selected' : '' }}>Ganti Kostum/Custom (+50.000)</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small">Catatan Background</label>
                        <input type="text" name="paket[{{ $index }}][catatan_background]" value="{{ old('paket.' . $index . '.catatan_background') }}" class="form-control form-control-sm" placeholder="Contoh: Background putih / Baju adat">
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small">Subtotal</label>
                        <div class="form-control form-control-sm bg-white text-end fw-bold subtotal-cell">Rp 0</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-3 mb-4">
            <span class="fw-bold">Estimasi Total Transaksi</span>
            <span class="fw-bold fs-4" id="totalDisplay">Rp 0</span>
        </div>

        <button type="submit" class="btn-dark-pill px-4">Kirim Booking</button>
        <a href="{{ route('pelanggan.dashboard') }}" class="btn-outline-pill">Kembali</a>
    </form>
</div>

<script>
    // ===== Data dari controller =====
    const bookedSchedules = @json($bookedSchedules ?? []);
    const blockedSchedules = @json($blockedSchedules ?? []);

    // ===== Kalender =====
    let currentDate = new Date();
    let selectedDate = null;

    function pad(n) { return n < 10 ? '0' + n : '' + n; }
    function ymd(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()); }

    const bookedMap = {};
    bookedSchedules.forEach(function (b) {
        if (!bookedMap[b.tanggal]) bookedMap[b.tanggal] = [];
        bookedMap[b.tanggal].push(b);
    });

    const blockedMap = {};
    blockedSchedules.forEach(function (bs) {
        if (!blockedMap[bs.tanggal]) blockedMap[bs.tanggal] = [];
        blockedMap[bs.tanggal].push(bs);
    });

    function renderCalendar() {
        const grid = document.getElementById('calGrid');
        const title = document.getElementById('calTitle');
        grid.innerHTML = '';

        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        title.textContent = monthNames[month] + ' ' + year;

        ['Min','Sen','Sel','Rab','Kam','Jum','Sab'].forEach(function (d) {
            const el = document.createElement('div');
            el.className = 'cal-day-name';
            el.textContent = d;
            grid.appendChild(el);
        });

        for (let i = 0; i < firstDay; i++) {
            const el = document.createElement('div');
            el.className = 'cal-cell other-month';
            grid.appendChild(el);
        }

        const today = ymd(new Date());

        for (let d = 1; d <= daysInMonth; d++) {
            const dateStr = year + '-' + pad(month + 1) + '-' + pad(d);
            const cell = document.createElement('div');
            cell.className = 'cal-cell';
            cell.textContent = d;

            if (dateStr === today) cell.classList.add('today');
            if (bookedMap[dateStr]) cell.classList.add('booked');
            if (blockedMap[dateStr]) cell.classList.add('blocked');
            if (selectedDate === dateStr) cell.classList.add('selected');

            cell.dataset.date = dateStr;
            cell.addEventListener('click', function () {
                selectedDate = dateStr;
                document.getElementById('tanggalBooking').value = dateStr;
                renderCalendar();
                renderJadwal();
            });

            if (bookedMap[dateStr] || blockedMap[dateStr]) {
                const dots = document.createElement('div');
                dots.className = 'cal-dots';
                if (bookedMap[dateStr]) {
                    const dot = document.createElement('span');
                    dot.className = 'cal-dot';
                    dots.appendChild(dot);
                }
                if (blockedMap[dateStr]) {
                    const dot = document.createElement('span');
                    dot.className = 'cal-dot block';
                    dots.appendChild(dot);
                }
                cell.appendChild(dots);
            }

            grid.appendChild(cell);
        }
    }

    function renderJadwal() {
        const list = document.getElementById('jadwalList');
        list.innerHTML = '';

        if (!selectedDate) {
            list.innerHTML = '<p class="text-secondary small mb-0">Pilih tanggal di kalender untuk melihat jadwal terpakai.</p>';
            document.getElementById('blockedInfo').classList.add('d-none');
            return;
        }

        const items = [];

        (bookedMap[selectedDate] || []).forEach(function (b) {
            items.push('<div class="jadwal-item"><span><span class="jam">' + b.waktu + '</span> • ' + b.layanan + '</span><span class="badge bg-info text-dark">' + b.kode + '</span></div>');
        });

        (blockedMap[selectedDate] || []).forEach(function (bs) {
            let jam = (bs.waktu_mulai && bs.waktu_selesai)
                ? bs.waktu_mulai + '–' + bs.waktu_selesai
                : 'Seharian';
            items.push('<div class="jadwal-item"><span><span class="jam" style="color:#b91c1c;">' + jam + '</span> • ' + (bs.alasan || 'Diblokir admin') + '</span><span class="badge bg-danger">Blokir</span></div>');
        });

        if (items.length === 0) {
            list.innerHTML = '<p class="text-secondary small mb-0">Tidak ada jadwal terpakai pada tanggal ini. Anda bisa memilih jadwal ini.</p>';
        } else {
            list.innerHTML = items.join('');
        }

        const info = document.getElementById('blockedInfo');
        if (blockedMap[selectedDate]) {
            info.classList.remove('d-none');
            info.innerHTML = 'Tanggal ini diblokir oleh admin. Silakan pilih tanggal lain.';
        } else {
            info.classList.add('d-none');
        }
    }

    document.getElementById('prevMonth').addEventListener('click', function () {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
    });
    document.getElementById('nextMonth').addEventListener('click', function () {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
    });

    // ===== Layanan & Hitung Total =====
    document.getElementById('layananSelect').addEventListener('change', function () {
        window.location.href = "{{ route('pelanggan.booking.create') }}?layanan=" + encodeURIComponent(this.value);
    });

    function formatRupiah(angka) { return 'Rp ' + angka.toLocaleString('id-ID'); }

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
            total += subtotal;
        });
        document.getElementById('totalDisplay').innerText = formatRupiah(total);
    }

    document.addEventListener('DOMContentLoaded', function () {
        renderCalendar();
        renderJadwal();

        const tglInput = document.getElementById('tanggalBooking');
        if (tglInput.value) {
            selectedDate = tglInput.value;
            renderCalendar();
            renderJadwal();
        }

        tglInput.addEventListener('change', function () {
            selectedDate = this.value;
            renderCalendar();
            renderJadwal();
        });

        document.querySelectorAll('.paket-check, .jumlah-input, .opsi-bg').forEach(function (el) {
            el.addEventListener('change', hitungTotal);
            el.addEventListener('input', hitungTotal);
        });
        hitungTotal();
    });
</script>
@endsection