@extends('layouts.pelanggan')

@section('title', 'Pembayaran - Prime Studio')

@section('content')
<div class="panel-card">
    <div class="eyebrow mb-1">Pembayaran</div>
    <h4 class="fw-bold mb-3">Pembayaran Booking {{ $booking->kode_booking }}</h4>

    <div class="alert alert-info small">
        <p class="mb-1"><strong>Nama Pelanggan:</strong> {{ $booking->nama_lengkap ?? Auth::user()->name }}</p>
        <p class="mb-1"><strong>Jadwal:</strong> {{ $booking->tanggal_booking }} {{ substr($booking->waktu_booking, 0, 5) }}</p>
        <p class="mb-0"><strong>Total Tagihan:</strong> Rp {{ number_format($booking->total_transaksi, 0, ',', '.') }}</p>
    </div>

    <form method="POST" action="{{ route('pelanggan.booking.pay.store', $booking) }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Metode Pembayaran</label>
            <select name="metode_pembayaran" id="metodeBayar" class="form-select" required>
                <option value="transfer" {{ old('metode_pembayaran', $booking->metode_pembayaran_pilihan) === 'transfer' ? 'selected' : '' }}>Transfer (TF)</option>
                <option value="cash" {{ old('metode_pembayaran', $booking->metode_pembayaran_pilihan) === 'cash' ? 'selected' : '' }}>Cash (Tunai)</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Jumlah Bayar (Rp)</label>
            <input type="number" name="jumlah_bayar" value="{{ old('jumlah_bayar', $booking->total_transaksi) }}" min="1" class="form-control" required>
        </div>

        <div class="mb-4" id="buktiWrapper">
            <label class="form-label fw-semibold">Bukti Transfer (wajib untuk metode Transfer)</label>
            <input type="file" name="bukti_transfer" accept=".jpg,.jpeg,.png,.pdf" class="form-control">
            <small class="text-secondary d-block mt-1">
                Format JPG/PNG/PDF, maks. 2 MB. <strong>Unggah screenshot bukti transfer asli</strong>
                (terlihat nominal, tujuan, dan status berhasil). Bukti yang tidak valid akan ditolak admin.
            </small>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn-dark-pill">
                <i class="bi bi-credit-card"></i> Simpan Pembayaran & Lihat Struk
            </button>
            <a href="{{ route('pelanggan.booking.index') }}" class="btn-outline-pill">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </form>
</div>

<script>
    const metodeBayar = document.getElementById('metodeBayar');
    const buktiWrapper = document.getElementById('buktiWrapper');

    function toggleBukti() {
        buktiWrapper.style.display = metodeBayar.value === 'transfer' ? 'block' : 'none';
    }

    metodeBayar.addEventListener('change', toggleBukti);
    toggleBukti();
</script>
@endsection