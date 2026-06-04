@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Success/Error Alerts -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm animate-fade-in-up" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-check-circle me-3 fa-lg"></i>
            <div>{{ session('success') }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm animate-fade-in-up" role="alert">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-circle me-3 fa-lg"></i>
            <div>{{ session('error') }}</div>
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
                                <i class="fas fa-calendar-check me-3"></i>Sistem Absensi Magang
                            </h1>
                            <p class="hero-subtitle">Kelola kehadiran dan pantau aktivitas magang Anda</p>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            @if(!$todayAbsensi)

                                <button type="button" class="btn btn-success-custom" data-bs-toggle="modal" data-bs-target="#absenMasukModal">
                                    <i class="fas fa-sign-in-alt me-2"></i>Absen Masuk
                                </button>
                                <button type="button" class="btn btn-warning-custom" data-bs-toggle="modal" data-bs-target="#statusModal">
                                    <i class="fas fa-edit me-2"></i>Input Status
                                </button>
                            @elseif(!$todayAbsensi->waktu_keluar && !in_array($todayAbsensi->status, ['izin', 'sakit', 'alpha']))
                                <form action="{{ route('absensi.keluar') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-danger-custom">
                                        <i class="fas fa-sign-out-alt me-2"></i>Absen Keluar
                                    </button>
                                </form>
                            @else
                                <div class="alert alert-success rounded-pill mb-0 d-inline-block">
                                    <i class="fas fa-check-circle me-2"></i>Absensi Hari Ini Selesai
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Hari Ini -->
    @if($todayAbsensi)
    <div class="row mb-4">
        <div class="col-12">
            <div class="status-today-card">
                <div class="status-icon">
                    @php
                        $icon = match(strtolower($todayAbsensi->status)) {
                            'hadir' => 'fa-check-circle text-success',
                            'terlambat' => 'fa-clock text-warning',
                            'izin' => 'fa-info-circle text-info',
                            'sakit' => 'fa-thermometer-half text-secondary',
                            'alpha' => 'fa-times-circle text-danger',
                            default => 'fa-question-circle text-primary'
                        };
                    @endphp
                    <i class="fas {{ $icon }}"></i>
                </div>
                <div class="status-info">
                    <h5 class="status-title">Status Absensi Hari Ini</h5>
                    <div class="row">
                        <div class="col-md-4">
                            <small class="text-muted d-block">Waktu Masuk</small>
                            <strong>{{ $todayAbsensi->waktu_masuk ? \Carbon\Carbon::parse($todayAbsensi->waktu_masuk)->format('H:i') : '-' }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Waktu Keluar</small>
                            <strong>{{ $todayAbsensi->waktu_keluar ? \Carbon\Carbon::parse($todayAbsensi->waktu_keluar)->format('H:i') : '-' }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Status</small>
                            <span class="status-badge status-{{ strtolower($todayAbsensi->status) }}">
                                {{ ucfirst($todayAbsensi->status) }}
                            </span>
                        </div>
                    </div>
                    @if($todayAbsensi->keterangan)
                        <div class="mt-2">
                            <small class="text-muted">Keterangan: {{ $todayAbsensi->keterangan }}</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Riwayat Absensi -->
    <div class="row">
        <div class="col-12">
            <div class="history-card">
                <div class="history-header">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-history me-2"></i>Riwayat Absensi
                    </h5>
                </div>
                <div class="history-body">
                    @forelse($absensis as $a)
                    <div class="absensi-item">
                        <div class="absensi-date">
                            <div class="date-number">{{ \Carbon\Carbon::parse($a->tanggal)->format('d') }}</div>
                            <div class="date-month">{{ \Carbon\Carbon::parse($a->tanggal)->format('M') }}</div>
                            <div class="date-year">{{ \Carbon\Carbon::parse($a->tanggal)->format('Y') }}</div>
                        </div>
                        <div class="absensi-content">
                            <div class="absensi-times">
                                <div class="time-item">
                                    <i class="fas fa-sign-in-alt text-success"></i>
                                    <span>Masuk: {{ $a->waktu_masuk ? \Carbon\Carbon::parse($a->waktu_masuk)->format('H:i') : '-' }}</span>
                                </div>
                                <div class="time-item">
                                    <i class="fas fa-sign-out-alt text-danger"></i>
                                    <span>Keluar: {{ $a->waktu_keluar ? \Carbon\Carbon::parse($a->waktu_keluar)->format('H:i') : '-' }}</span>
                                </div>
                            </div>
                            @if($a->keterangan)
                            <div class="absensi-note">
                                <i class="fas fa-sticky-note text-warning"></i>
                                <span>{{ $a->keterangan }}</span>
                            </div>
                            @endif

                        </div>
                        <div class="absensi-status">
                            <span class="status-badge status-{{ strtolower($a->status) }}">
                                <i class="fas fa-circle"></i>
                                {{ ucfirst($a->status) }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                        <h4 class="empty-title">Belum Ada Data Absensi</h4>
                        <p class="empty-subtitle">Mulai absen untuk melihat riwayat kehadiran Anda</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Absen Masuk -->
<div class="modal fade" id="absenMasukModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-sign-in-alt me-2"></i>Absen Masuk
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('absensi.masuk') }}" method="POST">
                @csrf
                <div class="modal-body p-4 text-center">
                    <p class="lead">Klik tombol di bawah untuk melakukan absen masuk.</p>
                    <button type="submit" class="btn btn-success-custom btn-lg">
                        <i class="fas fa-check-circle me-2"></i>Absen Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Input Status -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-edit me-2"></i>Input Status Absensi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('absensi.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Pilih Status Absensi</label>
                        <div class="row g-3">
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="status" id="izin" value="izin" required>
                                <label class="btn btn-outline-info w-100 p-3 status-option" for="izin">
                                    <i class="fas fa-info-circle d-block mb-2" style="font-size: 1.5rem;"></i>
                                    <strong>Izin</strong>
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="status" id="sakit" value="sakit" required>
                                <label class="btn btn-outline-secondary w-100 p-3 status-option" for="sakit">
                                    <i class="fas fa-thermometer-half d-block mb-2" style="font-size: 1.5rem;"></i>
                                    <strong>Sakit</strong>
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="status" id="alpha" value="alpha" required>
                                <label class="btn btn-outline-danger w-100 p-3 status-option" for="alpha">
                                    <i class="fas fa-times-circle d-block mb-2" style="font-size: 1.5rem;"></i>
                                    <strong>Alpha</strong>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="4" placeholder="Masukkan alasan atau keterangan tambahan..." style="resize: none;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary-custom px-4">
                        <i class="fas fa-save me-1"></i>Simpan Status
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection



<!-- Modal Notifikasi Absen -->
<div class="modal fade" id="successModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0">
            <div class="modal-body text-center p-4">
                <div class="success-icon mb-3">
                    <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                </div>
                <h5 class="text-success mb-3" id="modalMessage">Absen Berhasil!</h5>
                <button type="button" class="btn btn-success btn-sm" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
    --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --danger-gradient: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
    --shadow-soft: 0 4px 20px rgba(0, 0, 0, 0.08);
    --shadow-hover: 0 12px 40px rgba(0, 0, 0, 0.15);
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

body {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.animate-fade-in-up {
    animation: fadeInUp 0.6s ease-out;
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

/* Custom Buttons */
.btn-success-custom, .btn-warning-custom, .btn-danger-custom, .btn-primary-custom {
    padding: 14px 28px;
    border-radius: 50px;
    font-weight: 600;
    transition: var(--transition);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
    position: relative;
    overflow: hidden;
    border: 2px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(20px);
}

.btn-success-custom {
    background: rgba(86, 171, 47, 0.2);
    color: white;
}

.btn-warning-custom {
    background: rgba(240, 147, 251, 0.2);
    color: white;
}

.btn-danger-custom {
    background: rgba(255, 107, 107, 0.2);
    color: white;
}

.btn-primary-custom {
    background: var(--primary-gradient);
    color: white;
    border: none;
}

.btn-success-custom:hover, .btn-warning-custom:hover, .btn-danger-custom:hover, .btn-primary-custom:hover {
    transform: translateY(-3px) scale(1.02);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    color: white;
}

/* Status Today Card */
.status-today-card {
    background: white;
    border-radius: 20px;
    box-shadow: var(--shadow-soft);
    padding: 2rem;
    display: flex;
    align-items: center;
    gap: 2rem;
    animation: fadeInUp 0.6s ease-out;
    transition: var(--transition);
}

.status-today-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}

.status-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
}

.status-title {
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 1rem;
}

/* History Card */
.history-card {
    background: white;
    border-radius: 20px;
    box-shadow: var(--shadow-soft);
    overflow: hidden;
    animation: fadeInUp 0.8s ease-out;
}

.history-header {
    background: var(--primary-gradient);
    color: white;
    padding: 1.5rem 2rem;
}

.history-body {
    padding: 0;
}

/* Absensi Items */
.absensi-item {
    display: flex;
    align-items: center;
    padding: 1.5rem 2rem;
    border-bottom: 1px solid #f1f3f4;
    transition: var(--transition);
}

.absensi-item:hover {
    background: #f8f9fa;
    transform: translateX(5px);
}

.absensi-item:last-child {
    border-bottom: none;
}

.absensi-date {
    min-width: 80px;
    text-align: center;
    margin-right: 2rem;
}

.date-number {
    font-size: 2rem;
    font-weight: 800;
    color: #2d3748;
    line-height: 1;
}

.date-month {
    font-size: 0.9rem;
    color: #718096;
    font-weight: 600;
    text-transform: uppercase;
}

.date-year {
    font-size: 0.8rem;
    color: #a0aec0;
}

.absensi-content {
    flex: 1;
}

.absensi-times {
    display: flex;
    gap: 2rem;
    margin-bottom: 0.5rem;
}

.time-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 500;
}

.absensi-note {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
    color: #6c757d;
    font-style: italic;
}

.absensi-status {
    margin-left: 1rem;
}

/* Status Badges */
.status-badge {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.status-hadir {
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
    color: #155724;
}

.status-terlambat {
    background: linear-gradient(135deg, #fff3cd, #ffeaa7);
    color: #856404;
}

.status-izin {
    background: linear-gradient(135deg, #d1ecf1, #bee5eb);
    color: #0c5460;
}

.status-sakit {
    background: linear-gradient(135deg, #e2e3e5, #d6d8db);
    color: #383d41;
}

.status-alpha {
    background: linear-gradient(135deg, #f8d7da, #f5c6cb);
    color: #721c24;
}

/* Modal Styles */
.modal-header-custom {
    background: var(--primary-gradient);
    color: white;
    border: none;
}

.status-option {
    transition: var(--transition);
}

.status-option:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-icon {
    width: 100px;
    height: 100px;
    margin: 0 auto 2rem;
    background: var(--primary-gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    color: white;
    animation: pulse 3s infinite;
}

.empty-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 1rem;
}

.empty-subtitle {
    font-size: 1.1rem;
    color: #4a5568;
    margin-bottom: 0;
}

/* Responsive */
/* Success Modal */
.success-icon i {
    animation: bounce 0.6s ease-in-out;
}

@keyframes bounce {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

/* Responsive */
@media (max-width: 768px) {
    .hero-content {
        padding: 2rem 1.5rem;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .status-today-card {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .absensi-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .absensi-date {
        margin-right: 0;
    }
    
    .absensi-times {
        flex-direction: column;
        gap: 0.5rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Fungsi utama yang akan dijalankan setelah DOM siap
function handleAbsenSuccess() {
    // Ambil pesan success dari session Laravel
    const successMessage = "{{ session('success') ? addslashes(session('success')) : '' }}";
    
    // Jika tidak ada pesan success, hentikan eksekusi
    if (!successMessage) return;
    
    // Cek apakah pesan terkait absen masuk/keluar
    const isAbsenMasuk = successMessage.includes('Absen masuk berhasil');
    const isAbsenKeluar = successMessage.includes('Absen keluar berhasil');
    
    if (isAbsenMasuk || isAbsenKeluar) {
        // Sembunyikan alert biasa jika ada
        const alertElement = document.querySelector('.alert-success');
        if (alertElement) {
            alertElement.style.display = 'none';
        }
        
        // Persiapkan modal
        const modalMessage = document.getElementById('modalMessage');
        const successModal = document.getElementById('successModal');
        
        if (modalMessage && successModal) {
            // Set pesan modal
            modalMessage.textContent = isAbsenMasuk 
                ? 'Absen Masuk Berhasil!' 
                : 'Absen Keluar Berhasil!';
            
            // Tampilkan modal jika Bootstrap tersedia
            if (window.bootstrap && bootstrap.Modal) {
                new bootstrap.Modal(successModal).show();
            }
        }
    }
}

// Jalankan setelah DOM siap
document.addEventListener('DOMContentLoaded', handleAbsenSuccess);
</script>
@endpush