@extends('layouts.admin')

@section('title', 'Notifikasi')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-1"><i class="fas fa-bell me-2"></i>Kelola Notifikasi</h3>
                <p class="text-muted mb-0">Kirim dan kelola pemberitahuan untuk mahasiswa</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.notifications.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Kirim Notifikasi
                </a>

            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body p-0">
                @forelse($notifications as $notification)
                    <div class="notification-item">
                        <div class="notification-icon">
                            <i class="fas {{ $notification->tipe == 'logbook' ? 'fa-book' : ($notification->tipe == 'absensi' ? 'fa-calendar-check' : ($notification->tipe == 'deadline' ? 'fa-clock' : 'fa-info-circle')) }}"></i>
                        </div>
                        <div class="notification-content">
                            <h6 class="notification-title-item">{{ ucfirst($notification->tipe) }} - {{ $notification->user->name }}</h6>
                            <p class="notification-message">{{ $notification->pesan }}</p>
                            <small class="notification-time">Dikirim {{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                        <div class="notification-status">
                            @if($notification->dibaca)
                                <span class="badge bg-success">Dibaca</span>
                            @else
                                <span class="badge bg-warning">Belum Dibaca</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-notifications">
                        <div class="empty-icon">
                            <i class="fas fa-bell-slash"></i>
                        </div>
                        <h4>Belum Ada Notifikasi</h4>
                        <p>Notifikasi sistem akan muncul di sini</p>
                    </div>
                @endforelse
                
                @if($notifications->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $notifications->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.notification-item {
    display: flex;
    align-items: center;
    padding: 1.25rem;
    border-bottom: 1px solid #e9ecef;
    transition: background-color 0.2s;
}

.notification-item:hover {
    background: #f8f9fa;
}

.notification-item.unread {
    background: rgba(13, 110, 253, 0.05);
    border-left: 3px solid #0d6efd;
}

.notification-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background: #0d6efd;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    margin-right: 1rem;
}

.notification-content {
    flex: 1;
}

.notification-title-item {
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.notification-message {
    color: #6c757d;
    margin-bottom: 0.25rem;
}

.notification-time {
    color: #adb5bd;
    font-size: 0.875rem;
}

.empty-notifications {
    text-align: center;
    padding: 3rem;
    color: #6c757d;
}
</style>
@endpush
@endsection