@extends('layouts.admin')

@section('title', $package->exists ? 'Edit Paket Foto' : 'Tambah Paket Foto')

@section('content')
<div class="panel-card">
    <div class="eyebrow mb-1">Form Paket Foto</div>
    <h4 class="fw-bold mb-3">{{ $package->exists ? 'Edit Paket Foto' : 'Tambah Paket Foto Baru' }}</h4>

    <form method="POST" action="{{ $package->exists ? route('admin.packages.update', $package) : route('admin.packages.store') }}">
        @csrf
        @if($package->exists) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Layanan Terkait</label>
                <select name="layanan_id" class="form-select" required>
                    <option value="">-- Pilih Layanan --</option>
                    @foreach($layanans as $l)
                        <option value="{{ $l->id }}" {{ old('layanan_id', $package->layanan_id) == $l->id ? 'selected' : '' }}>
                            {{ $l->nama_layanan }}
                        </option>
                    @endforeach
                </select>
                <small class="text-secondary">Paket akan tampil di bawah layanan ini pada halaman pelanggan.</small>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Paket</label>
                <input type="text" name="nama_paket" value="{{ old('nama_paket', $package->nama_paket) }}"
                       class="form-control" placeholder="Contoh: Paket A" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga', $package->harga) }}"
                       min="0" class="form-control" required>
            </div>

            <div class="col-md-6 d-flex align-items-center">
                <div class="form-check mt-4">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="pkg_active"
                           {{ old('is_active', $package->is_active ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="pkg_active">Aktifkan paket di halaman pelanggan</label>
                </div>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Fasilitas / Deskripsi Paket</label>
                <textarea name="deskripsi_paket" class="form-control" rows="5"
                          placeholder="Contoh:&#10;1 Sesi & 1 Background&#10;7 Edited Photos&#10;1 Cetak 12R+Frame">{{ old('deskripsi_paket', $package->deskripsi_paket) }}</textarea>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn-dark-pill">Simpan Paket</button>
            <a href="{{ route('admin.packages.index') }}" class="btn-outline-pill">Kembali</a>
        </div>
    </form>
</div>
@endsection