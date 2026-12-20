@extends('layouts.app')

@section('title', 'Blokir Jadwal - Admin Prime Studio')

@section('content')
<div class="row g-3">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4>Tambah Jadwal Blokir</h4>
                <p class="text-muted small">Kosongkan jam mulai & selesai jika ingin memblokir seharian penuh.</p>

                <form method="POST" action="{{ route('admin.blocked.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal') }}" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Jam Mulai</label>
                            <input type="time" name="waktu_mulai" value="{{ old('waktu_mulai') }}" class="form-control">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Jam Selesai</label>
                            <input type="time" name="waktu_selesai" value="{{ old('waktu_selesai') }}" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alasan (opsional)</label>
                        <input type="text" name="alasan" value="{{ old('alasan') }}" class="form-control" placeholder="Contoh: Maintenance alat / Libur">
                    </div>
                    <button class="btn btn-warning">Simpan Jadwal Blokir</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4>Daftar Jadwal Diblokir</h4>
                @if($blockedSchedules->isEmpty())
                    <p class="text-muted mb-0">Belum ada jadwal yang diblokir.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Alasan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($blockedSchedules as $bs)
                                <tr>
                                    <td>{{ $bs->tanggal }}</td>
                                    <td>
                                        @if($bs->waktu_mulai && $bs->waktu_selesai)
                                            {{ substr($bs->waktu_mulai, 0, 5) }} – {{ substr($bs->waktu_selesai, 0, 5) }}
                                        @else
                                            Seharian
                                        @endif
                                    </td>
                                    <td>{{ $bs->alasan ?? '-' }}</td>
                                    <td>
                                        <form action="{{ route('admin.blocked.destroy', $bs) }}" method="POST" onsubmit="return confirm('Hapus jadwal blokir ini?')">
                                            @csrf
                                            @method('DELETE')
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
        </div>
    </div>
</div>
@endsection