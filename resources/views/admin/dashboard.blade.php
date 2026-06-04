@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
.dashboard-container {
    max-width: 1400px;
    margin: 0 auto;
}

.welcome-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2rem;
    color: white;
    box-shadow: 0 8px 32px rgba(102, 126, 234, 0.2);
}

.welcome-title {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.welcome-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.8);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    transition: height 0.3s ease;
}

.stat-card.primary::before { background: linear-gradient(135deg, #667eea, #764ba2); }
.stat-card.success::before { background: linear-gradient(135deg, #4facfe, #00f2fe); }
.stat-card.warning::before { background: linear-gradient(135deg, #43e97b, #38f9d7); }
.stat-card.danger::before { background: linear-gradient(135deg, #fa709a, #fee140); }

.stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
}

.stat-card:hover::before {
    height: 6px;
}

.stat-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    transition: transform 0.3s ease;
}

.stat-card:hover .stat-icon {
    transform: rotate(10deg) scale(1.1);
}

.stat-icon.primary { background: linear-gradient(135deg, #667eea, #764ba2); }
.stat-icon.success { background: linear-gradient(135deg, #4facfe, #00f2fe); }
.stat-icon.warning { background: linear-gradient(135deg, #43e97b, #38f9d7); }
.stat-icon.danger { background: linear-gradient(135deg, #fa709a, #fee140); }

.stat-content h3 {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 0.25rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stat-content p {
    color: #64748b;
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin: 0;
}

.activity-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
}

.activity-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    transition: all 0.3s ease;
}

.activity-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.activity-header {
    background: linear-gradient(135deg, #f8fafc, #e2e8f0);
    padding: 1.5rem 2rem;
    border-bottom: 1px solid #e2e8f0;
}

.activity-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.activity-body {
    padding: 2rem;
}

.modern-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.modern-table th {
    background: #f8fafc;
    color: #475569;
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 1rem;
    border: none;
    text-align: left;
}

.modern-table th:first-child {
    border-radius: 8px 0 0 8px;
}

.modern-table th:last-child {
    border-radius: 0 8px 8px 0;
}

.modern-table td {
    padding: 1rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

.modern-table tr:hover {
    background: #f8fafc;
}

.modern-badge {
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
}

.badge-success {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.badge-warning {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
}

.badge-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.empty-state {
    text-align: center;
    padding: 3rem 2rem;
    color: #64748b;
}

.empty-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

@media (max-width: 768px) {
    .activity-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .welcome-section {
        padding: 1.5rem;
    }
    
    .welcome-title {
        font-size: 1.5rem;
    }
}
</style>
@endpush

@section('content')
<div class="dashboard-container">
    <!-- Welcome Section -->
    <div class="welcome-section">
        <h1 class="welcome-title">
            <i class="fas fa-tachometer-alt me-3"></i>
            Selamat Datang di Dashboard Admin
        </h1>
        <p class="welcome-subtitle">
            Kelola sistem E-Magang dengan mudah dan efisien. Pantau aktivitas mahasiswa dan pembimbing dalam satu tempat.
        </p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-header">
                <div class="stat-content">
                    <h3>{{ $totalMahasiswa }}</h3>
                    <p>Total Mahasiswa</p>
                </div>
                <div class="stat-icon primary">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
        
        @role('admin')
        <div class="stat-card success">
            <div class="stat-header">
                <div class="stat-content">
                    <h3>{{ $totalPembimbing ?? 0 }}</h3>
                    <p>Total Pembimbing</p>
                </div>
                <div class="stat-icon success">
                    <i class="fas fa-user-tie"></i>
                </div>
            </div>
        </div>
        @endrole
        
        <div class="stat-card warning">
            <div class="stat-header">
                <div class="stat-content">
                    <h3>{{ $absensiHariIni }}</h3>
                    <p>Absensi Hari Ini</p>
                </div>
                <div class="stat-icon warning">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card danger">
            <div class="stat-header">
                <div class="stat-content">
                    <h3>{{ $logbookBelumDiverifikasi }}</h3>
                    <p>Logbook Pending</p>
                </div>
                <div class="stat-icon danger">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Cards -->
    <div class="activity-grid">
        <!-- Recent Absensi -->
        <div class="activity-card">
            <div class="activity-header">
                <h5 class="activity-title">
                    <i class="fas fa-clock"></i>
                    Absensi Terbaru
                </h5>
            </div>
            <div class="activity-body">
                @if($recentAbsensi->count() > 0)
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentAbsensi as $absen)
                            <tr>
                                <td><strong>{{ $absen->mahasiswa->name }}</strong></td>
                                <td>{{ $absen->tanggal->format('d/m/Y') }}</td>
                                <td>
                                    <span class="modern-badge badge-{{ $absen->status == 'hadir' ? 'success' : ($absen->status == 'terlambat' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($absen->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                        <p>Belum ada data absensi hari ini</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Logbooks -->
        <div class="activity-card">
            <div class="activity-header">
                <h5 class="activity-title">
                    <i class="fas fa-book-open"></i>
                    Logbook Terbaru
                </h5>
            </div>
            <div class="activity-body">
                @if($recentLogbooks->count() > 0)
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentLogbooks as $logbook)
                            <tr>
                                <td><strong>{{ $logbook->mahasiswa->name }}</strong></td>
                                <td>{{ $logbook->tanggal->format('d/m/Y') }}</td>
                                <td>
                                    <span class="modern-badge badge-{{ $logbook->status_verifikasi == 'disetujui' ? 'success' : ($logbook->status_verifikasi == 'menunggu' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($logbook->status_verifikasi) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <p>Belum ada logbook yang perlu direview</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection