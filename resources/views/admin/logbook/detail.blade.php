@extends(isset($layout) && $layout == 'pembimbing' ? 'layouts.pembimbing' : 'layouts.admin')

@section('title', 'Detail Logbook - ' . $mahasiswa->name)

@push('styles')
<style>
.logbook-container {
    max-width: 1400px;
    margin: 0 auto;
}

.page-header {
    background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2rem;
    color: white;
    box-shadow: 0 8px 32px rgba(250, 112, 154, 0.2);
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
    color: #fa709a;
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

.activity-preview {
    max-width: 300px;
    line-height: 1.4;
    color: #64748b;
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

.badge-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.btn-action {
    width: 35px;
    height: 35px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid;
    transition: all 0.3s ease;
    font-size: 0.8rem;
}

.btn-action:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.btn-view {
    color: #3b82f6;
    border-color: #3b82f6;
    background: rgba(59, 130, 246, 0.1);
}

.btn-view:hover {
    background: #3b82f6;
    color: white;
}

.btn-approve {
    color: #10b981;
    border-color: #10b981;
    background: rgba(16, 185, 129, 0.1);
}

.btn-approve:hover {
    background: #10b981;
    color: white;
}

.btn-reject {
    color: #ef4444;
    border-color: #ef4444;
    background: rgba(239, 68, 68, 0.1);
}

.btn-reject:hover {
    background: #ef4444;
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
    background: linear-gradient(135deg, #fa709a, #fee140);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: white;
    box-shadow: 0 10px 30px rgba(250, 112, 154, 0.3);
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
<div class="logbook-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-book"></i>
                    Detail Logbook - {{ $mahasiswa->name }}
                </h1>
                <p class="page-subtitle">
                    Kelola dan verifikasi logbook mahasiswa
                </p>
            </div>
            <a href="{{ isset($layout) && $layout == 'pembimbing' ? route('pembimbing.logbook') : route('admin.logbook') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>

    <!-- Data Card -->
    <div class="data-card">
        @if($logbooks->count() > 0)
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Aktivitas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logbooks as $index => $logbook)
                        <tr>
                            <td><strong>{{ ($logbooks->currentPage() - 1) * $logbooks->perPage() + $index + 1 }}</strong></td>
                            <td><strong>{{ $logbook->tanggal->format('d/m/Y') }}</strong></td>
                            <td>
                                <div class="activity-preview">
                                    {{ Str::limit($logbook->aktivitas, 60) }}
                                </div>
                            </td>
                            <td>
                                <span class="modern-badge badge-{{ 
                                    $logbook->status_verifikasi == 'disetujui' ? 'success' : 
                                    ($logbook->status_verifikasi == 'menunggu' ? 'warning' : 'danger') 
                                }}">
                                    {{ ucfirst($logbook->status_verifikasi) }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view" title="Detail" data-bs-toggle="modal" data-bs-target="#logbookModal{{ $logbook->id }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @if($logbook->status_verifikasi == 'menunggu' && isset($layout) && $layout == 'pembimbing')
                                        <button class="btn-action btn-approve" title="Approve" data-bs-toggle="modal" data-bs-target="#approveModal{{ $logbook->id }}">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn-action btn-reject" title="Reject" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $logbook->id }}">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center p-3">
                {{ $logbooks->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h3 class="empty-title">Belum Ada Logbook</h3>
                <p>{{ $mahasiswa->name }} belum membuat logbook</p>
            </div>
        @endif
    </div>
</div>

<!-- Detail Modals -->
@foreach($logbooks as $logbook)
<div class="modal fade" id="logbookModal{{ $logbook->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Logbook - {{ $logbook->mahasiswa->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Nama Mahasiswa:</strong>
                        <p>{{ $logbook->mahasiswa->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Tanggal:</strong>
                        <p>{{ $logbook->tanggal->format('d/m/Y') }}</p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Status:</strong>
                        <p>
                            <span class="badge bg-{{ 
                                $logbook->status_verifikasi == 'disetujui' ? 'success' : 
                                ($logbook->status_verifikasi == 'menunggu' ? 'warning' : 'danger') 
                            }}">
                                {{ ucfirst($logbook->status_verifikasi) }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <strong>Dibuat:</strong>
                        <p>{{ $logbook->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                <div class="mb-3">
                    <strong>Aktivitas:</strong>
                    <div class="border rounded p-3 bg-light">
                        {{ $logbook->aktivitas }}
                    </div>
                </div>
                @if($logbook->bukti_aktivitas)
                <div class="mb-3">
                    <strong>Bukti Aktivitas:</strong>
                    <p>
                        <a href="{{ asset('storage/' . $logbook->bukti_aktivitas) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-download"></i> Lihat File
                        </a>
                    </p>
                </div>
                @endif
                @if($logbook->komentar_pembimbing)
                <div class="mb-3">
                    <strong>Komentar Pembimbing:</strong>
                    <div class="border rounded p-3 bg-warning bg-opacity-10">
                        {{ $logbook->komentar_pembimbing }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endforeach

<!-- Approve/Reject Modals -->
@if(isset($layout) && $layout == 'pembimbing')
@foreach($logbooks as $logbook)
<!-- Approve Modal -->
<div class="modal fade" id="approveModal{{ $logbook->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Setujui Logbook</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pembimbing.logbook.approve', $logbook->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menyetujui logbook dari <strong>{{ $logbook->mahasiswa->name }}</strong>?</p>
                    <div class="mb-3">
                        <label class="form-label">Komentar (Opsional)</label>
                        <textarea name="komentar" class="form-control" rows="3" placeholder="Berikan komentar untuk mahasiswa..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Setujui</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal{{ $logbook->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Logbook</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pembimbing.logbook.reject', $logbook->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menolak logbook dari <strong>{{ $logbook->mahasiswa->name }}</strong>?</p>
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="komentar" class="form-control" rows="3" placeholder="Berikan alasan penolakan..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endif
@endsection