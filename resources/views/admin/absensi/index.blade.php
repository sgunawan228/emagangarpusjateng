@extends(isset($layout) && $layout == 'pembimbing' ? 'layouts.pembimbing' : 'layouts.admin')

@section('title', 'Data Absensi')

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

.student-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.student-avatar {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    border: 2px solid #e2e8f0;
}

.student-details h6 {
    margin: 0;
    font-weight: 600;
    color: #1e293b;
    font-size: 0.95rem;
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

.export-btn {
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
}

.export-btn:hover {
    background: white;
    color: #43e97b;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

@media (max-width: 768px) {
    .page-header {
        padding: 1.5rem;
    }
    
    .page-title {
        font-size: 1.5rem;
    }
    
    .modern-table th,
    .modern-table td {
        padding: 1rem 0.5rem;
    }
    
    .student-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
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
                    Data Absensi
                </h1>
                <p class="page-subtitle">
                    Pantau kehadiran mahasiswa magang secara real-time
                </p>
            </div>
            <button type="button" class="export-btn" data-bs-toggle="modal" data-bs-target="#exportModal">
                <i class="fas fa-file-pdf"></i>
                Export PDF
            </button>
        </div>
    </div>

    <!-- Data Card -->
    <div class="data-card">
        @if($mahasiswa->count() > 0)
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Mahasiswa</th>
                            <th>Total Absensi</th>
                            <th>Hadir</th>
                            <th>Alpha</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mahasiswa as $index => $student)
                        <tr>
                            <td><strong>{{ $index + 1 }}</strong></td>
                            <td>
                                <div class="student-info">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=43e97b&color=fff&size=40" 
                                         class="student-avatar" alt="Avatar">
                                    <div class="student-details">
                                        <h6>{{ $student->name }}</h6>
                                        <small class="text-muted">{{ $student->mahasiswaDetail->nim ?? 'NIM belum diisi' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><strong>{{ $student->absensi_count }}</strong></td>
                            <td>
                                <span class="modern-badge badge-success">
                                    {{ \App\Models\Absensi::where('mahasiswa_id', $student->id)->whereIn('status', ['hadir', 'terlambat'])->count() }}
                                </span>
                            </td>
                            <td>
                                <span class="modern-badge badge-danger">
                                    {{ \App\Models\Absensi::where('mahasiswa_id', $student->id)->where('status', 'alpha')->count() }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ isset($layout) && $layout == 'pembimbing' ? route('pembimbing.absensi.detail', $student->id) : route('admin.absensi.detail', $student->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3 class="empty-title">Belum Ada Data Mahasiswa</h3>
                <p>Mahasiswa akan muncul di sini setelah terdaftar</p>
            </div>
        @endif
    </div>
</div>

<!-- Modal Export PDF -->
<div class="modal fade" id="exportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Export Absensi ke PDF</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ isset($layout) && $layout == 'pembimbing' ? route('pembimbing.absensi.export-pdf') : route('admin.absensi.export-pdf') }}" method="GET">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Mahasiswa (Opsional)</label>
                        <select name="mahasiswa_id" class="form-select">
                            <option value="">Semua Mahasiswa</option>
                            @foreach($mahasiswa as $student)
                                <option value="{{ $student->id }}">{{ $student->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" name="tanggal_mulai" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Selesai</label>
                                <input type="date" name="tanggal_selesai" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-download"></i> Download PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection