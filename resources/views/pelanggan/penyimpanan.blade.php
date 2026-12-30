@extends('layouts.pelanggan')

@section('title', 'Penyimpanan Foto - Prime Studio')

@section('content')
<div class="panel-card mb-4">
    <div class="eyebrow mb-1">Penyimpanan & Penyerahan</div>
    <h4 class="fw-bold mb-1">Penyimpanan Foto Anda</h4>
    <p class="text-secondary small mb-0">
        Hanya booking yang telah disetujui admin yang ditampilkan di sini. Pantau status pengerjaan foto, tentukan metode penyerahan, serta buka/unduh foto dan struk.
    </p>
</div>

@if($bookings->isEmpty())
    <div class="panel-card text-center py-5">
        <i class="bi bi-folder2-open fs-1 text-secondary"></i>
        <h6 class="mt-3 fw-bold">Belum Ada Booking Disetujui</h6>
        <p class="text-secondary small mb-0">Penyimpanan foto akan muncul setelah booking Anda disetujui admin.</p>
    </div>
@else
    <div class="row g-4">
        @foreach($bookings as $b)
        @php
            if (in_array($b->status_edit, ['siap_diunduh']) || $b->status === 'selesai') {
                $statusKerja = 'Siap Diunduh';
                $badgeKerja = 'bg-success';
            } elseif ($b->status === 'foto_siap' || $b->status_edit === 'selesai') {
                $statusKerja = 'Selesai';
                $badgeKerja = 'bg-primary';
            } elseif ($b->status === 'diproses' || $b->status_edit === 'sedang_diedit') {
                $statusKerja = 'Sedang Proses Editing';
                $badgeKerja = 'bg-warning text-dark';
            } else {
                $statusKerja = 'Belum Dikerjakan';
                $badgeKerja = 'bg-secondary';
            }
        @endphp
        <div class="col-lg-6">
            <div class="panel-card h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <div class="eyebrow mb-1">Kode Booking</div>
                        <h5 class="fw-bold mb-1">{{ $b->kode_booking }}</h5>
                        <div class="text-secondary small">{{ $b->tanggal_booking }} — {{ substr($b->waktu_booking, 0, 5) }}</div>
                    </div>
                    <span class="badge {{ $badgeKerja }}">{{ $statusKerja }}</span>
                </div>

                <div class="border rounded-4 p-3 bg-light mb-3">
                    <div class="small fw-semibold text-secondary mb-1">Status Pengerjaan Foto</div>
                    <div class="fw-bold">{{ $statusKerja }}</div>
                    <div class="small text-secondary mt-1">Jumlah foto tersedia: <strong>{{ $b->photos->count() }} foto</strong></div>
                </div>

                <div class="border rounded-4 p-3 bg-light mb-3">
                    <div class="small fw-semibold text-secondary mb-2">Metode Penyerahan Hasil</div>

                    @if($b->metode_penyerahan)
                        @if($b->metode_penyerahan === 'kirim_grab')
                            <span class="badge bg-primary">Kirim via Grab</span>
                            <div class="small text-secondary mt-1">Alamat: {{ $b->alamat_penyerahan ?? '-' }}</div>
                        @else
                            <span class="badge bg-secondary">Ambil Sendiri di Studio</span>
                            <div class="small text-secondary mt-1">Jl. Emo Kurniaatmaja No. 14, Pasirkareumbi, Subang</div>
                        @endif
                    @else
                        <div class="small text-secondary mb-2">Belum ditentukan. Silakan pilih setelah foto siap diunduh.</div>
                    @endif

                    <form method="POST" action="{{ route('pelanggan.booking.penyerahan', $b) }}" class="mt-2">
                        @csrf
                        <div class="row g-2">
                            <div class="col-md-6">
                                <select name="metode_penyerahan" class="form-select form-select-sm penyerahan-select" required>
                                    <option value="ambil_tempat" {{ $b->metode_penyerahan === 'ambil_tempat' ? 'selected' : '' }}>Ambil di Tempat</option>
                                    <option value="kirim_grab" {{ $b->metode_penyerahan === 'kirim_grab' ? 'selected' : '' }}>Kirim via Grab</option>
                                </select>
                            </div>
                            <div class="col-md-6 alamat-wrap" style="{{ $b->metode_penyerahan === 'kirim_grab' ? '' : 'display:none;' }}">
                                <input type="text" name="alamat_penyerahan" value="{{ $b->alamat_penyerahan }}" class="form-control form-control-sm" placeholder="Alamat via Grab">
                            </div>
                        </div>
                        <button class="btn btn-sm btn-outline-dark mt-2 rounded-3">Simpan Penyerahan</button>
                    </form>
                </div>

                <div class="mt-auto d-flex flex-wrap gap-2">
                    <a href="{{ route('pelanggan.booking.photos', $b) }}" class="btn-dark-pill">
                        <i class="bi bi-folder2-open"></i> Buka Foto
                    </a>

                    @if($b->photos->count() > 0)
                        @php $firstPhoto = $b->photos->first(); @endphp
                        <a href="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('photos.download', now()->addMinutes(15), ['photo' => $firstPhoto->id]) }}"
                           class="btn btn-success rounded-3 fw-semibold">
                            <i class="bi bi-download me-1"></i> Unduh Foto
                        </a>
                    @else
                        <button class="btn btn-secondary rounded-3 fw-semibold" disabled>
                            <i class="bi bi-download me-1"></i> Unduh Foto
                        </button>
                    @endif

                    @if($b->payment && $b->payment->status_pembayaran === 'terverifikasi')
                        <a href="{{ route('pelanggan.booking.receipt', $b) }}" class="btn-outline-pill">
                            <i class="bi bi-receipt"></i> Buka Struk
                        </a>
                        <a href="{{ route('pelanggan.booking.receipt', ['booking' => $b, 'auto_print' => 1]) }}" class="btn-outline-pill" target="_blank">
                            <i class="bi bi-file-earmark-pdf"></i> Unduh Struk
                        </a>
                    @elseif($b->payment && $b->payment->status_pembayaran === 'menunggu')
                        <span class="badge bg-warning text-dark">Menunggu Konfirmasi Admin</span>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif

<script>
    document.querySelectorAll('.penyerahan-select').forEach(function (sel) {
        sel.addEventListener('change', function () {
            const wrap = this.closest('form').querySelector('.alamat-wrap');
            if (!wrap) return;
            wrap.style.display = this.value === 'kirim_grab' ? 'block' : 'none';
        });
    });
</script>
@endsection