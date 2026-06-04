@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="notification-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="notification-title">
                            <i class="fas fa-bell me-3"></i>Notifikasi
                        </h1>
                        <p class="notification-subtitle">Pantau semua pemberitahuan penting</p>
                    </div>
                    @if($notifications->where('dibaca', false)->count() > 0)
                        <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-light">
                                <i class="fas fa-check-double me-2"></i>Tandai Semua Dibaca
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="notification-card">
                @forelse($notifications as $notification)
                    <div class="notification-item {{ !$notification->dibaca ? 'unread' : '' }}">
                        <div class="notification-icon">
                            <i class="fas {{ $notification->tipe == 'logbook' ? 'fa-book' : ($notification->tipe == 'absensi' ? 'fa-calendar-check' : 'fa-info-circle') }}"></i>
                        </div>
                        <div class="notification-content">
                            <h6 class="notification-title-item">{{ ucfirst($notification->tipe) }}</h6>
                            <p class="notification-message">{{ $notification->pesan }}</p>
                            <small class="notification-time">{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                        <div class="notification-actions">
                            @if(!$notification->dibaca)
                                <form action="{{ route('notifications.mark-read', $notification->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Tandai Dibaca">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-notifications">
                        <div class="empty-icon">
                            <i class="fas fa-bell-slash"></i>
                        </div>
                        <h4>Belum Ada Notifikasi</h4>
                        <p>Notifikasi akan muncul di sini</p>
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
.notification-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 16px;
    padding: 2rem;
    color: white;
    box-shadow: 0 8px 32px rgba(102, 126, 234, 0.2);
}

.notification-title {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.notification-subtitle {
    font-size: 1rem;
    opacity: 0.9;
    margin: 0;
}

.notification-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}

.notification-item {
    display: flex;
    align-items: center;
    padding: 1.5rem;
    border-bottom: 1px solid #f1f5f9;
    transition: all 0.3s ease;
}

.notification-item:hover {
    background: #f8fafc;
}

.notification-item.unread {
    background: rgba(102, 126, 234, 0.05);
    border-left: 4px solid #667eea;
}

.notification-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    margin-right: 1rem;
}

.notification-content {
    flex: 1;
}

.notification-title-item {
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 0.5rem;
}

.notification-message {
    color: #64748b;
    margin-bottom: 0.5rem;
    line-height: 1.5;
}

.notification-time {
    color: #94a3b8;
    font-size: 0.875rem;
}

.empty-notifications {
    text-align: center;
    padding: 4rem 2rem;
    color: #64748b;
}

.empty-icon {
    width: 100px;
    height: 100px;
    margin: 0 auto 2rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: white;
}
</style>
@endpush
@endsection