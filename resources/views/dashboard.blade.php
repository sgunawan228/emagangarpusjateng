@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Welcome Hero Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="welcome-hero">
                <div class="hero-background"></div>
                <div class="hero-content">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <div class="welcome-text">
                                <h1 class="hero-title">
                                    <i class="fas fa-graduation-cap me-3"></i>
                                    Selamat Datang di E-Magang!
                                </h1>
                                <p class="hero-subtitle">
                                    Halo, <span class="user-name">{{ Auth::user()->name }}</span>! 
                                    Kelola aktivitas magang Anda dengan mudah dan efisien.
                                </p>
                                <div class="hero-stats">
                                    <div class="stat-item">
                                        <i class="fas fa-calendar-day"></i>
                                        <span>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-clock"></i>
                                        <span id="current-time">{{ now()->format('H:i') }} WIB</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 text-center">
                            <div class="hero-illustration">
                                <div class="floating-icon">
                                    <i class="fas fa-laptop-code"></i>
                                </div>
                                <div class="floating-icon delay-1">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="floating-icon delay-2">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Alert -->
    @php
        $mahasiswaDetail = Auth::user()->mahasiswaDetail;
        $isProfileComplete = $mahasiswaDetail &&
                             $mahasiswaDetail->nim &&
                             $mahasiswaDetail->jurusan &&
                             $mahasiswaDetail->universitas &&
                             $mahasiswaDetail->no_hp &&
                             $mahasiswaDetail->alamat;
    @endphp

    @if(!$isProfileComplete)
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert-card alert-warning">
                <div class="alert-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="alert-content">
                    <h5 class="alert-title">Selamat Datang di E-Magang!</h5>
                    <p class="alert-text">Ini adalah pertama kalinya Anda masuk ke dashboard. Silakan lengkapi data profil Anda untuk mengakses semua fitur magang.</p>
                    <a href="{{ route('mahasiswa.profile') }}" class="btn btn-warning-custom">
                        <i class="fas fa-user-edit me-2"></i>Lengkapi Profil
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Verification Status Alert -->
    @if(Auth::user()->role === 'mahasiswa' && $mahasiswaDetail && $mahasiswaDetail->status_verifikasi !== 'diterima')
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert-card {{ $mahasiswaDetail->status_verifikasi === 'pending' ? 'alert-info' : 'alert-danger' }}">
                <div class="alert-icon">
                    <i class="fas {{ $mahasiswaDetail->status_verifikasi === 'pending' ? 'fa-clock' : 'fa-times-circle' }}"></i>
                </div>
                <div class="alert-content">
                    <h5 class="alert-title">Status Verifikasi: {{ $mahasiswaDetail->status_verifikasi === 'pending' ? 'Menunggu Verifikasi' : 'Ditolak' }}</h5>
                    <p class="alert-text">
                        @if($mahasiswaDetail->status_verifikasi === 'pending')
                            Akun Anda sedang dalam proses verifikasi oleh admin. Beberapa fitur mungkin terbatas sampai akun Anda diverifikasi.
                        @else
                            Maaf, akun Anda ditolak oleh admin. Silakan lengkapi data profil Anda dengan benar dan hubungi admin untuk informasi lebih lanjut.
                        @endif
                    </p>
                    <a href="{{ route('mahasiswa.profile') }}" class="btn {{ $mahasiswaDetail->status_verifikasi === 'pending' ? 'btn-info-custom' : 'btn-danger-custom' }}">
                        <i class="fas fa-user-edit me-2"></i>Perbarui Profil
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Quick Actions -->
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <div class="action-card card-absensi">
                <div class="card-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="card-content">
                    <h4 class="card-title">Absensi</h4>
                    <p class="card-subtitle">Catat kehadiran harian</p>
                    <div class="card-stats">
                        <span class="stats-label">Total:</span>
                        <span class="stats-value">{{ $totalAbsensi }} Hari</span>
                    </div>
                </div>
                <a href="{{ route('absensi.index') }}" class="card-link">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="action-card card-logbook">
                <div class="card-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="card-content">
                    <h4 class="card-title">Logbook</h4>
                    <p class="card-subtitle">Catat aktivitas harian</p>
                    <div class="card-stats">
                        <span class="stats-label">Total:</span>
                        <span class="stats-value">{{ $totalLogbook }} Entri</span>
                    </div>
                </div>
                <a href="{{ route('logbooks.index') }}" class="card-link">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="action-card card-laporan">
                <div class="card-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="card-content">
                    <h4 class="card-title">Laporan Akhir</h4>
                    <p class="card-subtitle">Upload laporan magang</p>
                    <div class="card-stats">
                        <span class="stats-label">Total:</span>
                        <span class="stats-value">{{ $totalLaporan }} Laporan</span>
                    </div>
                </div>
                <a href="{{ route('laporan-akhir.index') }}" class="card-link">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="action-card card-profil">
                <div class="card-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="card-content">
                    <h4 class="card-title">Profil</h4>
                    <p class="card-subtitle">Kelola data pribadi</p>
                    <div class="card-stats">
                        <span class="stats-label">Status:</span>
                        <span class="stats-value">{{ $isProfileComplete ? 'Lengkap' : 'Belum Lengkap' }}</span>
                    </div>
                </div>
                <a href="{{ route('mahasiswa.profile') }}" class="card-link">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activity & Tips -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="activity-card">
                <div class="activity-header">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>Aktivitas Terbaru
                    </h5>
                </div>
                <div class="activity-body">
                    @forelse($recentActivities as $activity)
                    <div class="activity-item">
                        <div class="activity-icon bg-{{ match($activity->type) {
                            'absensi' => 'success',
                            'logbook' => 'info', 
                            'laporan' => 'primary',
                            default => 'secondary'
                        } }}">
                            <i class="fas fa-{{ $activity->icon }}"></i>
                        </div>
                        <div class="activity-content">
                            <h6 class="activity-title">{{ $activity->title }}</h6>
                            <p class="activity-time">{{ $activity->description }} • {{ $activity->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="activity-item">
                        <div class="activity-icon bg-success">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="activity-content">
                            <h6 class="activity-title">Akun Berhasil Dibuat</h6>
                            <p class="activity-time">{{ Auth::user()->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @if(!$mahasiswaDetail || !$isProfileComplete)
                    <div class="activity-item">
                        <div class="activity-icon bg-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="activity-content">
                            <h6 class="activity-title">Profil Belum Lengkap</h6>
                            <p class="activity-time">Lengkapi profil untuk mengakses semua fitur</p>
                        </div>
                    </div>
                    @endif
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="tips-card">
                <div class="tips-header">
                    <h5 class="mb-0">
                        <i class="fas fa-lightbulb me-2"></i>Tips Magang
                    </h5>
                </div>
                <div class="tips-body">
                    <div class="tip-item">
                        <div class="tip-number">1</div>
                        <div class="tip-content">
                            <h6>Absen Tepat Waktu</h6>
                            <p>Selalu absen sebelum jam 07:00 untuk menghindari status terlambat</p>
                        </div>
                    </div>
                    <div class="tip-item">
                        <div class="tip-number">2</div>
                        <div class="tip-content">
                            <h6>Catat Logbook Harian</h6>
                            <p>Dokumentasikan aktivitas setiap hari untuk evaluasi yang lebih baik</p>
                        </div>
                    </div>
                    <div class="tip-item">
                        <div class="tip-number">3</div>
                        <div class="tip-content">
                            <h6>Siapkan Laporan Akhir</h6>
                            <p>Mulai menyiapkan laporan akhir sejak awal magang</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --success-gradient: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%);
    --warning-gradient: linear-gradient(135deg, #f7b733 0%, #fc4a1a 100%);
    --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

/* Welcome Hero */
.welcome-hero {
    background: var(--primary-gradient);
    border-radius: 24px;
    overflow: hidden;
    position: relative;
    min-height: 300px;
    animation: fadeInUp 0.8s ease-out;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="50" cy="50" r="1" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    pointer-events: none;
}

.hero-content {
    position: relative;
    z-index: 2;
    padding: 3rem;
    color: white;
}

.hero-title {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 1rem;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    letter-spacing: -1px;
}

.hero-subtitle {
    font-size: 1.3rem;
    opacity: 0.95;
    margin-bottom: 2rem;
    font-weight: 300;
    line-height: 1.6;
}

.user-name {
    font-weight: 700;
    background: rgba(255, 255, 255, 0.2);
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    backdrop-filter: blur(10px);
}

.hero-stats {
    display: flex;
    gap: 2rem;
    flex-wrap: wrap;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(255, 255, 255, 0.15);
    padding: 0.75rem 1.25rem;
    border-radius: 50px;
    backdrop-filter: blur(10px);
    font-weight: 500;
}

.hero-illustration {
    position: relative;
    height: 200px;
}

.floating-icon {
    position: absolute;
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    backdrop-filter: blur(10px);
    animation: float 3s ease-in-out infinite;
}

.floating-icon:nth-child(1) {
    top: 20px;
    right: 50px;
}

.floating-icon:nth-child(2) {
    top: 80px;
    right: 20px;
    animation-delay: -1s;
}

.floating-icon:nth-child(3) {
    top: 140px;
    right: 80px;
    animation-delay: -2s;
}

/* Alert Card */
.alert-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: var(--shadow-soft);
    display: flex;
    align-items: center;
    gap: 1.5rem;
    animation: fadeInUp 0.6s ease-out;
    border-left: 4px solid #f7b733;
}

.alert-card.alert-info {
    border-left: 4px solid #3498db;
}

.alert-card.alert-danger {
    border-left: 4px solid #e74c3c;
}

.alert-icon {
    width: 60px;
    height: 60px;
    background: var(--warning-gradient);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    flex-shrink: 0;
}

.alert-info .alert-icon {
    background: linear-gradient(135deg, #3498db, #2980b9);
}

.alert-danger .alert-icon {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
}

.alert-title {
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 0.5rem;
}

.alert-text {
    color: #4a5568;
    margin-bottom: 1rem;
    line-height: 1.6;
}

.btn-warning-custom {
    background: var(--warning-gradient);
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    font-weight: 600;
    transition: var(--transition);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}

.btn-warning-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(247, 183, 51, 0.4);
    color: white;
}

.btn-info-custom {
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    font-weight: 600;
    transition: var(--transition);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}

.btn-info-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(52, 152, 219, 0.4);
    color: white;
}

.btn-danger-custom {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    font-weight: 600;
    transition: var(--transition);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}

.btn-danger-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(231, 76, 60, 0.4);
    color: white;
}

/* Action Cards */
.action-card {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: var(--shadow-soft);
    transition: var(--transition);
    position: relative;
    overflow: hidden;
    animation: fadeInUp 0.6s ease-out;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.action-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    transition: height 0.3s ease;
}

.card-absensi::before { background: var(--success-gradient); }
.card-logbook::before { background: var(--info-gradient); }
.card-laporan::before { background: var(--secondary-gradient); }
.card-profil::before { background: var(--warning-gradient); }

.action-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: var(--shadow-hover);
}

.action-card:hover::before {
    height: 6px;
}

.card-icon {
    width: 70px;
    height: 70px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
    margin-bottom: 1.5rem;
    transition: var(--transition);
}

.card-absensi .card-icon { background: var(--success-gradient); }
.card-logbook .card-icon { background: var(--info-gradient); }
.card-laporan .card-icon { background: var(--secondary-gradient); }
.card-profil .card-icon { background: var(--warning-gradient); }

.action-card:hover .card-icon {
    transform: rotate(5deg) scale(1.1);
    animation: pulse 2s infinite;
}

.card-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 0.5rem;
}

.card-subtitle {
    color: #4a5568;
    margin-bottom: 1rem;
    font-size: 0.95rem;
}

.card-stats {
    margin-top: auto;
    padding-top: 1rem;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.stats-label {
    font-size: 0.85rem;
    color: #718096;
    font-weight: 500;
}

.stats-value {
    font-size: 0.9rem;
    font-weight: 600;
    color: #2d3748;
}

.card-link {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    width: 40px;
    height: 40px;
    background: rgba(0, 0, 0, 0.05);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #4a5568;
    text-decoration: none;
    transition: var(--transition);
    opacity: 0;
}

.action-card:hover .card-link {
    opacity: 1;
    background: rgba(0, 0, 0, 0.1);
    transform: scale(1.1);
}

/* Activity & Tips Cards */
.activity-card, .tips-card {
    background: white;
    border-radius: 20px;
    box-shadow: var(--shadow-soft);
    overflow: hidden;
    animation: fadeInUp 0.8s ease-out;
    height: 100%;
}

.activity-header, .tips-header {
    background: var(--primary-gradient);
    color: white;
    padding: 1.5rem 2rem;
}

.activity-body, .tips-body {
    padding: 0;
}

.activity-item {
    display: flex;
    align-items: center;
    padding: 1.5rem 2rem;
    border-bottom: 1px solid #f1f3f4;
    transition: var(--transition);
}

.activity-item:hover {
    background: #f8f9fa;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    margin-right: 1rem;
    flex-shrink: 0;
}

.activity-title {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 0.25rem;
    font-size: 0.95rem;
}

.activity-time {
    color: #718096;
    font-size: 0.85rem;
    margin: 0;
}

.tip-item {
    display: flex;
    align-items: flex-start;
    padding: 1.5rem 2rem;
    border-bottom: 1px solid #f1f3f4;
}

.tip-item:last-child {
    border-bottom: none;
}

.tip-number {
    width: 30px;
    height: 30px;
    background: var(--primary-gradient);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.9rem;
    margin-right: 1rem;
    flex-shrink: 0;
}

.tip-content h6 {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

.tip-content p {
    color: #4a5568;
    font-size: 0.85rem;
    line-height: 1.5;
    margin: 0;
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
        font-size: 1.1rem;
    }
    
    .hero-stats {
        flex-direction: column;
        gap: 1rem;
    }
    
    .alert-card {
        flex-direction: column;
        text-align: center;
    }
    
    .action-card {
        margin-bottom: 1rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Update current time
function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        timeZone: 'Asia/Jakarta'
    }) + ' WIB';
    document.getElementById('current-time').textContent = timeString;
}

// Update time every minute
setInterval(updateTime, 60000);
updateTime();
</script>
@endpush