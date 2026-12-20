@extends('layouts.pelanggan')

@section('title', 'Detail Foto - Prime Studio')

@section('content')
<div class="panel-card">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <div class="eyebrow mb-1">Penyimpanan Foto</div>
            <h4 class="fw-bold mb-1">Foto Booking {{ $booking->kode_booking }}</h4>
            <p class="text-secondary small mb-0">
                {{ $booking->tanggal_booking }} — {{ substr($booking->waktu_booking, 0, 5) }}
            </p>
        </div>
        <a href="{{ route('pelanggan.penyimpanan') }}" class="btn-outline-pill btn-sm">Kembali</a>
    </div>

    <div class="alert alert-info small">
        <p class="mb-1">
            <strong>Status Pengerjaan:</strong>
            @if($booking->status === 'foto_siap' || in_array($booking->status_edit, ['selesai', 'siap_diunduh']))
                <span class="badge bg-success">Selesai — Siap Diunduh</span>
            @elseif($booking->status === 'diproses' || $booking->status_edit === 'sedang_diedit')
                <span class="badge bg-warning text-dark">Sedang Proses Editing</span>
            @else
                <span class="badge bg-secondary">Belum Dikerjakan</span>
            @endif
        </p>
        <p class="mb-1">
            <strong>Penyerahan Hasil:</strong>
            @if($booking->metode_penyerahan === 'kirim_grab')
                Dikirim ke Rumah via Grab — Alamat: {{ $booking->alamat_penyerahan }}
            @elseif($booking->metode_penyerahan === 'ambil_tempat')
                Ambil Sendiri ke Tempat (Depan SMAN 3 Subang, Kel. Pasirkareumbi, Subang)
            @else
                Belum ditentukan.
            @endif
        </p>
        <p class="mb-0">
            Demi keamanan, foto disimpan di penyimpanan privat. Tombol unduh menghasilkan <strong>link sementara 15 menit</strong> khusus akun Anda.
        </p>
    </div>

    @if($booking->photos->isEmpty())
        <div class="text-center py-5 border rounded-4 bg-light">
            <i class="bi bi-hourglass-split fs-1 text-secondary"></i>
            <h6 class="mt-2 fw-bold">Belum Ada File Foto</h6>
            <p class="text-secondary small mb-0">Foto akan muncul di sini setelah proses editing selesai dan diunggah admin.</p>
        </div>
    @else
        <div class="row g-3">
            @foreach($booking->photos as $photo)
                <div class="col-md-4">
                    <div class="panel-card h-100">
                        <p class="fw-bold mb-1 text-truncate">{{ $photo->original_name ?? basename($photo->file_path) }}</p>
                        <p class="text-secondary small mb-3">Tersimpan aman di private storage</p>
                        <a href="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('photos.download', now()->addMinutes(15), ['photo' => $photo->id]) }}"
                           class="btn-dark-pill w-100 justify-content-center">
                            <i class="bi bi-download"></i> Unduh Foto (Link 15 Menit)
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection