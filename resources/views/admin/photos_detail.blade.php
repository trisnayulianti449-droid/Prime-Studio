@extends('layouts.admin')

@section('title', 'Kelola Foto ' . $booking->kode_booking)

@section('content')
<a href="{{ route('admin.photos.index') }}" class="btn-outline-pill btn-sm mb-3">
    <i class="bi bi-arrow-left"></i> Kembali
</a>

<div class="panel-card mb-4">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <div class="eyebrow mb-1">Kelola Foto Booking</div>
            <h4 class="fw-bold mb-1">{{ $booking->kode_booking }}</h4>
            <div class="small text-secondary">
                Pelanggan: {{ $booking->nama_lengkap ?? optional($booking->user)->name }} |
                Status: {{ str_replace('_', ' ', $booking->status) }}
            </div>
        </div>
        <a href="{{ route('admin.bookings.show', $booking) }}" class="btn-outline-pill btn-sm">Detail Booking</a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="panel-card h-100">
            <h6 class="fw-bold mb-3">Upload Foto Baru (Private Storage)</h6>
            <form action="{{ route('admin.photos.store', $booking) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="photos[]" multiple accept=".jpg,.jpeg,.png,.webp" class="form-control mb-3" required>
                <small class="text-secondary d-block mb-2">Format JPG/PNG/WEBP, maks. 5 MB per file. Bisa pilih banyak sekaligus.</small>
                <button type="submit" class="btn-dark-pill">
                    <i class="bi bi-cloud-arrow-up"></i> Upload & Tandai Siap Diunduh
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="panel-card h-100">
            <h6 class="fw-bold mb-3">Status Pengerjaan & Penyerahan</h6>
            <form action="{{ route('admin.photos.updateStatus', $booking) }}" method="POST">
                @csrf
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Status Pengerjaan</label>
                        <select name="status_edit" class="form-select form-select-sm" required>
                            <option value="belum_dikerjakan" {{ $booking->status_edit === 'belum_dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                            <option value="sedang_diedit" {{ $booking->status_edit === 'sedang_diedit' ? 'selected' : '' }}>Sedang Proses Editing</option>
                            <option value="selesai" {{ $booking->status_edit === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="siap_diunduh" {{ $booking->status_edit === 'siap_diunduh' ? 'selected' : '' }}>Siap Diunduh</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Metode Penyerahan</label>
                        <select name="metode_penyerahan" class="form-select form-select-sm">
                            <option value="">-- Belum ditentukan --</option>
                            <option value="ambil_tempat" {{ $booking->metode_penyerahan === 'ambil_tempat' ? 'selected' : '' }}>Ambil di Tempat</option>
                            <option value="kirim_grab" {{ $booking->metode_penyerahan === 'kirim_grab' ? 'selected' : '' }}>Kirim via Grab</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Alamat Grab (jika kirim)</label>
                        <input type="text" name="alamat_penyerahan" value="{{ $booking->alamat_penyerahan }}" class="form-control form-control-sm">
                    </div>
                </div>
                <button type="submit" class="btn-dark-pill mt-3">
                    <i class="bi bi-save"></i> Simpan Status
                </button>
            </form>
        </div>
    </div>
</div>

<div class="panel-card">
    <h6 class="fw-bold mb-3">Daftar Foto ({{ $booking->photos->count() }})</h6>
    @if($booking->photos->isEmpty())
        <p class="text-secondary mb-0">Belum ada foto diunggah.</p>
    @else
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr><th>No</th><th>Nama File</th><th>Path Private</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($booking->photos as $i => $photo)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $photo->original_name }}</td>
                    <td><code>{{ $photo->file_path }}</code></td>
                    <td>
                        <a href="{{ \Illuminate\Support\Facades\URL::temporarySignedRoute('photos.download', now()->addMinutes(15), ['photo' => $photo->id]) }}"
                           target="_blank" class="btn btn-sm btn-success">Download</a>
                        <form action="{{ route('admin.photos.destroy', $photo) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus foto?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection