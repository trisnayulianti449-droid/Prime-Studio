@extends('layouts.app')

@section('title', 'Notifikasi - Prime Studio')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Notifikasi Saya</h3>
            <form action="{{ route('notifications.readAll') }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-outline-primary">Tandai Semua Dibaca</button>
            </form>
        </div>

        @if($notifications->isEmpty())
            <p class="text-muted mb-0">Belum ada notifikasi.</p>
        @else
            <div class="list-group">
                @foreach($notifications as $n)
                    <div class="list-group-item {{ $n->read_at ? '' : 'bg-light' }}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1">{{ $n->data['judul'] ?? 'Notifikasi' }}</h6>
                                <p class="mb-1 small">{{ $n->data['pesan'] ?? '' }}</p>
                                <small class="text-muted">
                                    Kode Booking: {{ $n->data['kode_booking'] ?? '-' }} |
                                    {{ $n->created_at->diffForHumans() }}
                                </small>
                            </div>
                            <div>
                                @if(! $n->read_at)
                                    <form action="{{ route('notifications.read', $n->id) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-success">Tandai Dibaca</button>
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
</div>
@endsection