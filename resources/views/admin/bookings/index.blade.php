@extends('layouts.admin')

@section('title', 'Kelola Booking')

@section('content')
<style>
    /* Kalender Admin */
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

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <div class="eyebrow mb-1">Manajemen Booking</div>
        <h4 class="fw-bold mb-0">Kelola Booking</h4>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.blocked.index') }}" class="btn-outline-pill btn-sm">
            <i class="bi bi-calendar-x"></i> Blokir Jadwal
        </a>
    </div>
</div>

{{-- KALENDER BOOKING ADMIN --}}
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
                <span><i class="box" style="background:#e0f2fe;"></i> Booking Aktif</span>
                <span><i class="box" style="background:#fee2e2;"></i> Diblokir Admin</span>
                <span><i class="box" style="background:#0d9488;"></i> Tanggal Dipilih</span>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="panel-card h-100">
            <div class="eyebrow mb-1">Jadwal Terpakai</div>
            <h6 class="fw-bold mb-2">Booking & Blokir pada Tanggal Terpilih</h6>
            <div id="jadwalList" class="d-flex flex-column gap-2" style="max-height:260px; overflow-y:auto;"></div>
        </div>
    </div>
</div>

{{-- TABEL BOOKING --}}
<div class="panel-card">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Status --</option>
                <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                <option value="foto_siap" {{ request('status') === 'foto_siap' ? 'selected' : '' }}>Selesai / Foto Siap</option>
            </select>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Layanan / Paket</th>
                    <th>Jadwal</th>
                    <th>Total</th>
                    <th>Status Booking</th>
                    <th>Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                <tr>
                    <td><strong>{{ $b->kode_booking }}</strong></td>
                    <td>
                        {{ $b->nama_lengkap ?? optional($b->user)->name }}<br>
                        <small class="text-secondary">WA: {{ $b->no_whatsapp ?? optional($b->user)->no_whatsapp ?? '-' }}</small>
                    </td>
                    <td>
                        @if($b->bookingServices->isNotEmpty())
                            @foreach($b->bookingServices as $bs)
                                <div class="small">{{ $bs->nama_paket }} (x{{ $bs->jumlah }})</div>
                            @endforeach
                        @else
                            {{ $b->service->nama_layanan ?? '-' }}
                        @endif
                    </td>
                    <td>{{ $b->tanggal_booking }} {{ substr($b->waktu_booking, 0, 5) }}</td>
                    <td>Rp {{ number_format($b->total_transaksi, 0, ',', '.') }}</td>
                    <td>
                        @php
                            $lbl = match($b->status) {
                                'menunggu' => 'Menunggu Persetujuan',
                                'disetujui', 'dikonfirmasi' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                                'diproses' => 'Sedang Diproses',
                                'foto_siap', 'selesai' => 'Selesai',
                                default => ucfirst(str_replace('_', ' ', $b->status)),
                            };
                        @endphp
                        <span class="badge bg-info text-dark">{{ $lbl }}</span>
                    </td>
                    <td>
                        @if($b->payment)
                            <span class="badge bg-{{ $b->payment->status_pembayaran === 'terverifikasi' ? 'success' : ($b->payment->status_pembayaran === 'ditolak' ? 'danger' : 'warning text-dark') }}">
                                {{ ucfirst($b->payment->status_pembayaran) }}
                            </span>
                        @else
                            <span class="text-secondary small">Belum ada</span>
                        @endif
                    </td>
                    <td style="min-width: 190px;">
                        <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-outline-dark rounded-3 mb-1">Detail</a>

                        @if($b->status === 'menunggu')
                            <form action="{{ route('admin.bookings.approve', $b) }}" method="POST" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-success rounded-3 mb-1">Setujui</button>
                            </form>
                            <form action="{{ route('admin.bookings.reject', $b) }}" method="POST" class="d-flex gap-1 mt-1">
                                @csrf
                                <input type="text" name="alasan_penolakan" class="form-control form-control-sm" placeholder="Alasan tolak" required>
                                <button class="btn btn-sm btn-danger">Tolak</button>
                            </form>
                        @endif

                        <a href="{{ route('pelanggan.booking.receipt', $b) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-3 mt-1">Struk</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-secondary">Belum ada booking.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    const bookedSchedules = @json($bookedSchedules);
    const blockedSchedules = @json($blockedSchedules);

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
            return;
        }

        const items = [];

        (bookedMap[selectedDate] || []).forEach(function (b) {
            items.push('<div class="jadwal-item"><span><span class="jam">' + b.waktu + '</span> • ' + b.layanan + ' • ' + b.pelanggan + '</span><span class="badge bg-info text-dark">' + b.kode + '</span></div>');
        });

        (blockedMap[selectedDate] || []).forEach(function (bs) {
            let jam = (bs.waktu_mulai && bs.waktu_selesai)
                ? bs.waktu_mulai + '–' + bs.waktu_selesai
                : 'Seharian';
            items.push('<div class="jadwal-item"><span><span class="jam" style="color:#b91c1c;">' + jam + '</span> • ' + (bs.alasan || 'Diblokir admin') + '</span><span class="badge bg-danger">Blokir</span></div>');
        });

        if (items.length === 0) {
            list.innerHTML = '<p class="text-secondary small mb-0">Tidak ada jadwal pada tanggal ini.</p>';
        } else {
            list.innerHTML = items.join('');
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

    document.addEventListener('DOMContentLoaded', function () {
        renderCalendar();
        renderJadwal();
    });
</script>
@endsection