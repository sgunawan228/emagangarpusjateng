@extends(isset($layout) && $layout == 'pembimbing' ? 'layouts.pembimbing' : 'layouts.admin')

@section('title', 'Detail Laporan Akhir - ' . $mahasiswa->name)

@push('styles')
<style>
.laporan-container {
    max-width: 1400px;
    margin: 0 auto;
}

.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2rem;
    color: white;
    box-shadow: 0 8px 32px rgba(102, 126, 234, 0.2);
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
    color: #667eea;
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

.laporan-preview {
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

.btn-download {
    color: #667eea;
    border-color: #667eea;
    background: rgba(102, 126, 234, 0.1);
}

.btn-download:hover {
    background: #667eea;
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
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: white;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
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
<div class="laporan-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-file-alt"></i>
                    Detail Laporan Akhir - {{ $mahasiswa->name }}
                </h1>
                <p class="page-subtitle">
                    Kelola dan verifikasi laporan akhir mahasiswa
                </p>
            </div>
            <a href="{{ isset($layout) && $layout == 'pembimbing' ? route('pembimbing.laporan-akhir') : route('admin.laporan-akhir') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
        </div>
    </div>

    <!-- Data Card -->
    <div class="data-card">
        @if($laporans->count() > 0)
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Laporan</th>
                            <th>Tanggal Upload</th>
                            <th>File</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($laporans as $index => $laporan)
                        <tr>
                            <td><strong>{{ $index + 1 }}</strong></td>
                            <td><strong>{{ $laporan->judul_laporan }}</strong></td>
                            <td><strong>{{ $laporan->created_at->format('d/m/Y H:i') }}</strong></td>
                            <td>{{ basename($laporan->file_laporan) }}</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view" title="Detail" data-bs-toggle="modal" data-bs-target="#laporanModal{{ $laporan->id }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="{{ asset('storage/' . $laporan->file_laporan) }}" target="_blank" class="btn-action btn-download" title="Download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3 class="empty-title">Belum Ada Laporan</h3>
                <p>{{ $mahasiswa->name }} belum mengupload laporan akhir</p>
            </div>
        @endif
    </div>
</div>

<!-- Detail Modals -->
@foreach($laporans as $laporan)
<div class="modal fade" id="laporanModal{{ $laporan->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Laporan Akhir - {{ $mahasiswa->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Nama Mahasiswa:</strong>
                        <p>{{ $mahasiswa->name }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>NIM:</strong>
                        <p>{{ $mahasiswa->mahasiswaDetail->nim ?? 'Belum diisi' }}</p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Judul Laporan:</strong>
                        <p>{{ $laporan->judul_laporan }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Tanggal Upload:</strong>
                        <p>{{ $laporan->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
                <div class="mb-3">
                    <strong>File Laporan:</strong>
                    <p>
                        <a href="{{ asset('storage/' . $laporan->file_laporan) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-download"></i> Download File
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection