@extends(Auth::user()->role === 'admin' ? 'layouts.admin' : 'layouts.pelanggan')

@section('title', 'Notifikasi - Prime Studio')

@section('content')
<style>
    .notif-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .notif-icon.unread {
        background: #ccfbf1;
        color: #0d9488;
    }
    .notif-icon.read {
        background: #e2e8f0;
        color: #64748b;
    }
</style>

<div class="panel-card">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <div class="eyebrow mb-1">Pusat Informasi</div>
            <h4 class="fw-bold mb-0">Notifikasi Saya</h4>
            <small class="text-secondary">Aktivitas booking, pembayaran, dan foto Anda.</small>
        </div>

        <form action="{{ route('notifications.readAll') }}" method="POST">
            @csrf
            <button type="submit" class="btn-outline-pill btn-sm">
                <i class="bi bi-check2-all"></i> Tandai Semua Dibaca
            </button>
        </form>
    </div>

    @if($notifications->isEmpty())
        <div class="text-center py-5 border rounded-4 bg-light">
            <i class="bi bi-bell-slash fs-1 text-secondary"></i>
            <h6 class="mt-2 fw-bold">Belum Ada Notifikasi</h6>
            <p class="text-secondary small mb-0">
                Notifikasi akan muncul di sini setelah Anda melakukan booking atau aktivitas lainnya.
            </p>
        </div>
    @else
        <div class="d-flex flex-column gap-2">
            @foreach($notifications as $n)
                @php
                    $judul = $n->data['judul'] ?? 'Notifikasi';
                    $pesan = $n->data['pesan'] ?? '';
                    $kode = $n->data['kode_booking'] ?? null;
                    $isUnread = is_null($n->read_at);
                @endphp

                <div class="border rounded-4 p-3 {{ $isUnread ? 'bg-light' : 'bg-white' }}">
                    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                        <div class="d-flex gap-3">
                            <div class="notif-icon {{ $isUnread ? 'unread' : 'read' }}">
                                <i class="bi {{ $isUnread ? 'bi-bell-fill' : 'bi-bell' }}"></i>
                            </div>
                            <div>
                                <div class="fw-bold mb-1">
                                    {{ $judul }}
                                    @if($isUnread)
                                        <span class="badge bg-danger ms-1">Baru</span>
                                    @endif
                                </div>
                                <p class="text-secondary small mb-1">{{ $pesan }}</p>
                                <div class="small text-secondary">
                                    @if($kode)
                                        <i class="bi bi-ticket-perforated me-1"></i>
                                        Kode Booking: <strong>{{ $kode }}</strong>
                                        <span class="mx-1">&bull;</span>
                                    @endif
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $n->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>

                        <div class="flex-shrink-0">
                            @if($isUnread)
                                <form action="{{ route('notifications.read', $n->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success rounded-3">
                                        <i class="bi bi-check2"></i> Tandai Dibaca
                                    </button>
                                </form>
                            @else
                                <span class="badge bg-secondary">Dibaca</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection