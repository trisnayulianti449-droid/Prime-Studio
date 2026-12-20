@extends('layouts.admin')

@section('title', $layanan->exists ? 'Edit Layanan' : 'Tambah Layanan')

@section('content')
<div class="panel-card">
    <div class="eyebrow mb-1">Form Layanan</div>
    <h4 class="fw-bold mb-3">{{ $layanan->exists ? 'Edit Layanan' : 'Tambah Layanan Baru' }}</h4>

    <form method="POST"
          action="{{ $layanan->exists ? route('admin.services.update', $layanan) : route('admin.services.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if($layanan->exists) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Layanan</label>
            <input type="text" name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Kategori</label>
            <input type="text" name="kategori" value="{{ old('kategori', $layanan->kategori) }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi Layanan</label>
            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Foto Katalog Layanan</label>

            @if($layanan->gambar)
                @php
                    $isUrl = \Illuminate\Support\Str::startsWith($layanan->gambar, ['http://', 'https://']);
                    $src = $isUrl ? $layanan->gambar : asset(str_replace('\\', '/', $layanan->gambar));
                @endphp
                <div class="mb-2">
                    <img src="{{ $src }}"
                         style="height: 130px; border-radius: 10px; object-fit: cover; border: 1px solid #e2e8f0;"
                         onerror="this.style.display='none';">
                </div>
            @endif

            <input type="file" name="gambar_file" accept=".jpg,.jpeg,.png,.webp" class="form-control mb-2">
            <small class="text-secondary">Unggah foto katalog baru (JPG/PNG/WEBP, maks. 2 MB). Jika diunggah, akan menggantikan foto lama.</small>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Atau Path Foto (opsional)</label>
            <input type="text" name="gambar" value="{{ old('gambar', $layanan->gambar) }}"
                   class="form-control" placeholder="Contoh: images/prewedding.jpeg">
            <small class="text-secondary">Gunakan garis miring / (bukan \). Kosongkan jika tidak mengubah.</small>
        </div>

        <div class="form-check mb-4">
            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active"
                   {{ old('is_active', $layanan->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Aktifkan layanan di halaman pelanggan</label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn-dark-pill">Simpan Layanan</button>
            <a href="{{ route('admin.services.index') }}" class="btn-outline-pill">Kembali</a>
        </div>
    </form>
</div>
@endsection