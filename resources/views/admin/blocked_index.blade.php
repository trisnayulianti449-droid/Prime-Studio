@extends('layouts.admin')

@section('title', 'Jadwal Blokir - Admin Prime Studio')

@section('content')
<div class="panel-card">
    <div class="eyebrow mb-1">Panel Administrator</div>
    <h4 class="fw-bold mb-1">Jadwal Blokir</h4>
    <p class="text-secondary small mb-4">
        Atur tanggal atau jam yang tidak tersedia untuk booking, misalnya hari libur, maintenance, atau acara internal.
    </p>

    @if(session('success'))
        <div class="alert alert-success small">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        {{-- FORM TAMBAH --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h6 class="fw-bold mb-3">Tambah Jadwal Blokir</h6>
                <p class="text-secondary small mb-4">
                    Kosongkan jam mulai & selesai jika ingin memblokir seharian penuh.
                </p>

                <form action="{{ route('admin.blocked.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Jam Mulai</label>
                            <input type="time" name="waktu_mulai" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Jam Selesai</label>
                            <input type="time" name="waktu_selesai" class="form-control">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Alasan (opsional)</label>
                        <input type="text" name="alasan" class="form-control" placeholder="Contoh: Maintenance alat / Libur">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-teal px-4" style="background:#0d9488;color:#fff;">
                            Simpan Jadwal Blokir
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- DAFTAR BLOKIR --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h6 class="fw-bold mb-3">Daftar Jadwal Diblokir</h6>

                @if($blockedSchedules->isEmpty())
                    <div class="text-secondary small">Belum ada jadwal yang diblokir.</div>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle small mb-0">
                            <thead>
                                <tr class="text-secondary">
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Alasan</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($blockedSchedules as $b)
                                    <tr>
                                        <td class="fw-semibold">{{ $b->tanggal }}</td>
                                        <td>
                                            @if($b->waktu_mulai && $b->waktu_selesai)
                                                {{ substr($b->waktu_mulai, 0, 5) }} – {{ substr($b->waktu_selesai, 0, 5) }}
                                            @else
                                                <span class="badge bg-danger">Seharian</span>
                                            @endif
                                        </td>
                                        <td>{{ $b->alasan ?? '-' }}</td>
                                        <td class="text-end">
                                            <form action="{{ route('admin.blocked.destroy', $b) }}" method="POST" onsubmit="return confirm('Hapus jadwal blokir ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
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