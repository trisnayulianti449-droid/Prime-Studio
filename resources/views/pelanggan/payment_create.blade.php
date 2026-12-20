@extends('layouts.app')

@section('title', 'Pembayaran - Prime Studio')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="fw-bold mb-3">Pembayaran Booking</h3>

        <div class="alert alert-info">
            <p class="mb-1"><strong>Kode Booking:</strong> {{ $booking->kode_booking }}</p>
            <p class="mb-1"><strong>Nama:</strong> {{ $booking->nama_lengkap ?? Auth::user()->name }}</p>
            <p class="mb-0"><strong>Total Tagihan:</strong> Rp {{ number_format($booking->total_transaksi, 0, ',', '.') }}</p>
        </div>

        <form method="POST" action="{{ route('pelanggan.booking.pay.store', $booking) }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Metode Pembayaran</label>
                <select name="metode_pembayaran" id="metode" class="form-select" required>
                    <option value="transfer" {{ $booking->metode_pembayaran_pilihan === 'transfer' ? 'selected' : '' }}>Transfer Bank (TF)</option>
                    <option value="cash" {{ $booking->metode_pembayaran_pilihan === 'cash' ? 'selected' : '' }}>Cash (Bayar di Studio)</option>
                    <option value="qris" {{ $booking->metode_pembayaran_pilihan === 'qris' ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Bayar (Rp)</label>
                <input type="number" name="jumlah_bayar" value="{{ old('jumlah_bayar', $booking->total_transaksi) }}" min="1" class="form-control" required>
            </div>

            <div class="mb-3" id="buktiWrapper">
                <label class="form-label fw-semibold">Bukti Transfer (wajib untuk TF, opsional QRIS/Cash)</label>
                <input type="file" name="bukti_transfer" accept=".jpg,.jpeg,.png,.pdf" class="form-control">
                <small class="text-muted">Format JPG/PNG/PDF, maks. 2 MB.</small>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Pembayaran & Lihat Struk</button>
            <a href="{{ route('pelanggan.booking.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection