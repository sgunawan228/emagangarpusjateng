@extends(isset($layout) && $layout == 'pembimbing' ? 'layouts.pembimbing' : 'layouts.admin')

@section('title', 'Detail Absensi - ' . $mahasiswa->name)

@push('styles')
<style>
.absensi-container {
    max-width: 1400px;
    margin: 0 auto;
}

.page-header {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2rem;
    color: white;
    box-shadow: 0 8px 32px rgba(67, 233, 123, 0.2);
}

.page-title {
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.page-subtitle {
    font-size: 1rem;
    opacity: 0.9;
    margin: 0;
}

.back-btn {
    background: rgba(255, 255, 255, 0.15);
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    font-weight: 600;
    backdrop-filter: blur(20px);
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
}

.back-btn:hover {
    background: white;
    color: #43e97b;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.data-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.8);
    overflow: hidden;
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
    padding: 1.25rem 1rem;
    border: none;
    text-align: left;
    position: sticky;
    top: 0;
}

.modern-table th:first-child {
    padding-left: 2rem;
}

.modern-table th:last-child {
    padding-right: 2rem;
}

.modern-table td {
    padding: 1.25rem 1rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}

.modern-table td:first-child {
    padding-left: 2rem;
}

.modern-table td:last-child {
    padding-right: 2rem;
}

.modern-table tr:hover {
    background: #f8fafc;
    transform: scale(1.001);
    transition: all 0.2s ease;
}

.time-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.time-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
}

.time-item i {
    width: 16px;
    color: #43e97b;
}

.modern-badge {
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.badge-success {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.badge-warning {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
}

.badge-info {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
}

.badge-secondary {
    background: linear-gradient(135deg, #6b7280, #4b5563);
    color: white;
}

.badge-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: #64748b;
}

.empty-icon {
    width: 120px;
    height: 120px;
    margin: 0 auto 2rem;
    background: linear-gradient(135deg, #43e97b, #38f9d7);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: white;
    box-shadow: 0 10px 30px rgba(67, 233, 123, 0.3);
}

.empty-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1rem;
}
</style>
@endpush

@section('content')
<div class="absensi-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-calendar-check"></i>
                    Detail Absensi - {{ $mahasiswa->name }}
                </h1>
                <p class="page-subtitle">
                    Pantau kehadiran mahasiswa magang
                </p>
            </div>
            <a href="{{ isset($layout) && $layout == 'pembimbing' ? route('pembimbing.absensi') : route('admin.absensi') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>

    <!-- Data Card -->
    <div class="data-card">
        @if($absensi->count() > 0)
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Status</th>
                            <th>Keterangan</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach($absensi as $index => $abs)
                        <tr>
                            <td><strong>{{ ($absensi->currentPage() - 1) * $absensi->perPage() + $index + 1 }}</strong></td>
                            <td><strong>{{ $abs->tanggal->format('d/m/Y') }}</strong></td>
                            <td>
                                <div class="time-info">
                                    <div class="time-item">
                                        <i class="fas fa-sign-in-alt"></i>
                                        <span>{{ $abs->waktu_masuk ? $abs->waktu_masuk->format('H:i') : '-' }}</span>
                                    </div>
                                    <div class="time-item">
                                        <i class="fas fa-sign-out-alt"></i>
                                        <span>{{ $abs->waktu_keluar ? $abs->waktu_keluar->format('H:i') : '-' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="modern-badge badge-{{ 
                                    $abs->status == 'hadir' ? 'success' : 
                                    ($abs->status == 'terlambat' ? 'warning' : 
                                    ($abs->status == 'izin' ? 'info' : 
                                    ($abs->status == 'sakit' ? 'secondary' : 'danger'))) 
                                }}">
                                    {{ ucfirst($abs->status) }}
                                </span>
                            </td>
                            <td>{{ $abs->keterangan ?? '-' }}</td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center p-3">
                {{ $absensi->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3 class="empty-title">Belum Ada Absensi</h3>
                <p>{{ $mahasiswa->name }} belum melakukan absensi</p>
            </div>
        @endif
    </div>
</div>
@endsection