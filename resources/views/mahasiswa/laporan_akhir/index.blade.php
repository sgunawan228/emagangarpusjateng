@extends('layouts.app')

@section('title', 'Laporan Akhir')

@section('content')
<div class="container-fluid px-4">
    <!-- Success Alert -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle me-3 fa-lg"></i>
            <div>{{ session('success') }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="hero-card">
                <div class="hero-content">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <h1 class="hero-title">
                                <i class="fas fa-graduation-cap me-3"></i>Laporan Akhir Magang
                            </h1>
                            <p class="hero-subtitle">Kelola dan pantau status laporan akhir magang Anda dengan mudah</p>
                        </div>
                        <a href="{{ route('laporan-akhir.create') }}" class="btn btn-upload">
                            <i class="fas fa-cloud-upload-alt me-2"></i>Upload Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    @if($laporans->count() > 0)
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <div class="stat-card stat-total">
                <div class="stat-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">{{ $laporans->count() }}</h3>
                    <p class="stat-label">Total Laporan</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card stat-approved">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">{{ $laporans->where('status_verifikasi', 'disetujui')->count() }}</h3>
                    <p class="stat-label">Disetujui</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card stat-pending">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">{{ $laporans->where('status_verifikasi', 'menunggu')->count() }}</h3>
                    <p class="stat-label">Menunggu Review</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="stat-card stat-rejected">
                <div class="stat-icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">{{ $laporans->where('status_verifikasi', 'ditolak')->count() }}</h3>
                    <p class="stat-label">Ditolak</p>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Laporan Cards -->
    <div class="row g-4">
        @forelse ($laporans as $laporan)
        <div class="col-12">
            <div class="report-card report-card-horizontal">
                <div class="report-header">
                    <div class="report-title-section">
                        <h5 class="report-title">{{ Str::limit($laporan->judul_laporan, 50) }}</h5>
                        <div class="report-meta">
                            <span class="meta-item">
                                <i class="fas fa-calendar-alt"></i>
                                {{ \Carbon\Carbon::parse($laporan->tanggal_upload)->format('d M Y') }}
                            </span>
                            <span class="meta-item">
                                <i class="fas fa-file-pdf"></i>
                                {{ Str::limit(basename($laporan->file_laporan), 30) }}
                            </span>
                        </div>
                    </div>
                    <div class="report-status">
                        @if($laporan->status_verifikasi == 'disetujui')
                            <span class="status-badge status-approved">
                                <i class="fas fa-check"></i> Disetujui
                            </span>
                        @elseif($laporan->status_verifikasi == 'ditolak')
                            <span class="status-badge status-rejected">
                                <i class="fas fa-times"></i> Ditolak
                            </span>
                        @else
                            <span class="status-badge status-pending">
                                <i class="fas fa-clock"></i> Menunggu
                            </span>
                        @endif
                    </div>
                </div>
                
                @if($laporan->komentar_pembimbing)
                <div class="report-comment">
                    <div class="comment-header">
                        <i class="fas fa-comment-dots"></i>
                        <span>Komentar Pembimbing</span>
                    </div>
                    <p class="comment-text">{{ $laporan->komentar_pembimbing }}</p>
                </div>
                @endif
                
                <div class="report-actions">
                    <a href="{{ asset('storage/'.$laporan->file_laporan) }}" target="_blank" class="btn-action btn-download">
                        <i class="fas fa-download"></i>
                        <span>Download PDF</span>
                    </a>
                    @if($laporan->status_verifikasi != 'disetujui')
                    <a href="{{ route('laporan-akhir.edit', $laporan->id) }}" class="btn-action btn-edit">
                        <i class="fas fa-edit"></i>
                        <span>Edit</span>
                    </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h4 class="empty-title">Belum Ada Laporan Akhir</h4>
                <p class="empty-subtitle">Mulai upload laporan akhir magang Anda untuk menyelesaikan program magang</p>
                <a href="{{ route('laporan-akhir.create') }}" class="btn btn-upload">
                    <i class="fas fa-plus me-2"></i>Upload Laporan Pertama
                </a>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection

@push('styles')
<style>
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --success-gradient: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
    --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --danger-gradient: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
    --shadow-soft: 0 4px 20px rgba(0, 0, 0, 0.08);
    --shadow-hover: 0 12px 40px rgba(0, 0, 0, 0.15);
    --border-radius: 16px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

body {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInLeft {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.animate-fade-in-up {
    animation: fadeInUp 0.6s ease-out;
}

.animate-slide-in-left {
    animation: slideInLeft 0.6s ease-out;
}

/* Hero Section */
.hero-card {
    background: var(--primary-gradient);
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(102, 126, 234, 0.3);
    overflow: hidden;
    position: relative;
    animation: fadeInUp 0.8s ease-out;
}

.hero-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    pointer-events: none;
}

.hero-content {
    padding: 3rem;
    color: white;
    position: relative;
    z-index: 2;
}

.hero-title {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 0.75rem;
    color: white;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    letter-spacing: -0.5px;
}

.hero-subtitle {
    font-size: 1.2rem;
    opacity: 0.95;
    margin-bottom: 0;
    font-weight: 300;
    line-height: 1.6;
}

.btn-upload {
    background: rgba(255, 255, 255, 0.15);
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 14px 28px;
    border-radius: 50px;
    font-weight: 600;
    backdrop-filter: blur(20px);
    transition: var(--transition);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
    position: relative;
    overflow: hidden;
}

.btn-upload::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.btn-upload:hover::before {
    left: 100%;
}

.btn-upload:hover {
    background: white;
    color: #667eea;
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    border-color: white;
}

/* Statistics Cards */
.stat-card {
    background: white;
    border-radius: var(--border-radius);
    padding: 2rem 1.5rem;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(255, 255, 255, 0.8);
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 1.25rem;
    position: relative;
    overflow: hidden;
    animation: fadeInUp 0.6s ease-out;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: var(--primary-gradient);
    transition: width 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow: var(--shadow-hover);
}

.stat-card:hover::before {
    width: 8px;
}

.stat-icon {
    width: 70px;
    height: 70px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    color: white;
    position: relative;
    transition: var(--transition);
}

.stat-card:hover .stat-icon {
    transform: rotate(5deg) scale(1.1);
    animation: pulse 2s infinite;
}

.stat-total .stat-icon { background: var(--primary-gradient); }
.stat-approved .stat-icon { background: var(--success-gradient); }
.stat-pending .stat-icon { background: var(--warning-gradient); }
.stat-rejected .stat-icon { background: var(--danger-gradient); }

.stat-total::before { background: var(--primary-gradient); }
.stat-approved::before { background: var(--success-gradient); }
.stat-pending::before { background: var(--warning-gradient); }
.stat-rejected::before { background: var(--danger-gradient); }

.stat-number {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 0.25rem;
    color: #2d3748;
    line-height: 1;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stat-label {
    font-size: 1rem;
    color: #4a5568;
    margin-bottom: 0;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Report Cards */
.report-card {
    background: white;
    border-radius: 20px;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(255, 255, 255, 0.8);
    overflow: hidden;
    transition: var(--transition);
    height: 100%;
    display: flex;
    flex-direction: column;
    position: relative;
    animation: slideInLeft 0.6s ease-out;
}

.report-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: var(--primary-gradient);
    transition: height 0.3s ease;
}

.report-card-horizontal {
    flex-direction: row;
    align-items: stretch;
}

.report-card:hover {
    transform: translateY(-8px) scale(1.01);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
}

.report-card:hover::before {
    height: 6px;
}

.report-header {
    padding: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
    flex-grow: 1;
}

.report-card-horizontal .report-header {
    flex: 1;
    min-width: 0;
}

.report-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 1rem;
    line-height: 1.4;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.report-meta {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
    color: #718096;
}

.meta-item i {
    width: 14px;
    color: #a0aec0;
}

.status-badge {
    padding: 10px 20px;
    border-radius: 25px;
    font-size: 0.85rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    white-space: nowrap;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: var(--transition);
}

.status-badge:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}

.status-approved {
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-pending {
    background: linear-gradient(135deg, #fff3cd, #ffeaa7);
    color: #856404;
    border: 1px solid #ffeaa7;
}

.status-rejected {
    background: linear-gradient(135deg, #f8d7da, #f5c6cb);
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.report-comment {
    background: #f8f9fa;
    padding: 1rem 1.5rem;
    border-top: 1px solid #e9ecef;
}

.report-card-horizontal .report-comment {
    border-top: none;
    border-left: 1px solid #e9ecef;
    flex: 0 0 300px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.comment-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
}

.comment-text {
    font-size: 0.9rem;
    color: #6c757d;
    margin-bottom: 0;
    line-height: 1.5;
}

.report-actions {
    padding: 1rem 1.5rem;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
    display: flex;
    gap: 0.75rem;
}

.report-card-horizontal .report-actions {
    border-top: none;
    border-left: 1px solid #e9ecef;
    flex: 0 0 200px;
    flex-direction: column;
    justify-content: center;
}

.btn-action {
    flex: 1;
    padding: 12px 20px;
    border-radius: 12px;
    text-decoration: none;
    font-size: 0.95rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    transition: var(--transition);
    position: relative;
    overflow: hidden;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-action::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.btn-action:hover::before {
    left: 100%;
}

.btn-download {
    background: var(--primary-gradient);
    color: white;
    border: none;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-download:hover {
    color: white;
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
}

.btn-edit {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    color: #495057;
    border: 2px solid #dee2e6;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.btn-edit:hover {
    background: linear-gradient(135deg, #e9ecef, #dee2e6);
    color: #343a40;
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    border-color: #adb5bd;
}

/* Empty State */
.empty-state {
    background: white;
    border-radius: 24px;
    padding: 5rem 3rem;
    text-align: center;
    box-shadow: var(--shadow-soft);
    border: 1px solid rgba(255, 255, 255, 0.8);
    position: relative;
    overflow: hidden;
    animation: fadeInUp 0.8s ease-out;
}

.empty-state::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, transparent 30%, rgba(102, 126, 234, 0.03) 50%, transparent 70%);
    pointer-events: none;
}

.empty-icon {
    width: 120px;
    height: 120px;
    margin: 0 auto 2rem;
    background: var(--primary-gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: white;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    animation: pulse 3s infinite;
}

.empty-title {
    font-size: 2rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 1rem;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.empty-subtitle {
    font-size: 1.2rem;
    color: #4a5568;
    margin-bottom: 2.5rem;
    line-height: 1.7;
    font-weight: 300;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-content {
        padding: 2rem 1.5rem;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .hero-subtitle {
        font-size: 1rem;
    }
    
    .stat-card {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
        padding: 1.5rem;
    }
    
    .stat-number {
        font-size: 2rem;
    }
    
    .report-card-horizontal {
        flex-direction: column;
    }
    
    .report-card-horizontal .report-comment,
    .report-card-horizontal .report-actions {
        border-left: none;
        border-top: 1px solid #e9ecef;
        flex: none;
    }
    
    .report-card-horizontal .report-actions {
        flex-direction: row;
    }
    
    .empty-state {
        padding: 3rem 2rem;
    }
    
    .empty-icon {
        width: 100px;
        height: 100px;
        font-size: 2.5rem;
    }
    
    .empty-title {
        font-size: 1.5rem;
    }
}
</style>
@endpush
