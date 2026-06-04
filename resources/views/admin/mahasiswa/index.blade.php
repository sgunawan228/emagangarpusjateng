@extends(isset($layout) && $layout == 'pembimbing' ? 'layouts.pembimbing' : 'layouts.admin')

@section('title', 'Data Mahasiswa')

@push('styles')
<style>
.mahasiswa-container {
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

.add-btn {
    background: rgba(255, 255, 255, 0.15);
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    font-weight: 600;
    backdrop-filter: blur(20px);
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.add-btn:hover {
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

.card-header-custom {
    background: linear-gradient(135deg, #f8fafc, #e2e8f0);
    padding: 1.5rem 2rem;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: between;
    align-items: center;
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
    border-radius: 0;
    padding-left: 2rem;
}

.modern-table th:last-child {
    border-radius: 0;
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
    width: 45px;
    height: 45px;
    border-radius: 12px;
    border: 2px solid #e2e8f0;
}

.student-details h6 {
    margin: 0;
    font-weight: 600;
    color: #1e293b;
}

.student-details p {
    margin: 0;
    font-size: 0.875rem;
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

.badge-primary {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
}

.badge-warning {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
}

.badge-secondary {
    background: linear-gradient(135deg, #6b7280, #4b5563);
    color: white;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.btn-action {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid;
    transition: all 0.3s ease;
    font-size: 0.875rem;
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

.btn-edit {
    color: #f59e0b;
    border-color: #f59e0b;
    background: rgba(245, 158, 11, 0.1);
}

.btn-edit:hover {
    background: #f59e0b;
    color: white;
}

.btn-delete {
    color: #ef4444;
    border-color: #ef4444;
    background: rgba(239, 68, 68, 0.1);
}

.btn-delete:hover {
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

.empty-subtitle {
    font-size: 1rem;
    color: #64748b;
    margin-bottom: 0;
}

@media (max-width: 768px) {
    .page-header {
        padding: 1.5rem;
    }
    
    .page-title {
        font-size: 1.5rem;
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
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
    
    .action-buttons {
        flex-direction: column;
    }
}
</style>
@endpush

@section('content')
<div class="mahasiswa-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-users"></i>
                    Data Mahasiswa
                </h1>
                <p class="page-subtitle">
                    Kelola data mahasiswa magang dengan mudah dan efisien
                </p>
            </div>
            @role('admin')
            <a href="{{ route('admin.mahasiswa.create') }}" class="add-btn">
                <i class="fas fa-plus"></i>
                Tambah Mahasiswa
            </a>
            @endrole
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
                            <th>NIM</th>
                            <th>Jurusan</th>
                            <th>Status Magang</th>
                            <th>Pembimbing</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mahasiswa as $index => $mhs)
                        <tr>
                            <td><strong>{{ $index + 1 }}</strong></td>
                            <td>
                                <div class="student-info">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($mhs->name) }}&background=667eea&color=fff&size=45" 
                                         class="student-avatar" alt="Avatar">
                                    <div class="student-details">
                                        <h6>{{ $mhs->name }}</h6>
                                        <p>{{ $mhs->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <strong>{{ $mhs->mahasiswaDetail->nim ?? '-' }}</strong>
                            </td>
                            <td>{{ $mhs->mahasiswaDetail->jurusan ?? '-' }}</td>
                            <td>
                                @if($mhs->mahasiswaDetail && $mhs->mahasiswaDetail->status_magang)
                                    <span class="modern-badge badge-{{ 
                                        $mhs->mahasiswaDetail->status_magang == 'berlangsung' ? 'success' : 
                                        ($mhs->mahasiswaDetail->status_magang == 'selesai' ? 'primary' : 
                                        ($mhs->mahasiswaDetail->status_magang == 'belum dimulai' ? 'warning' : 'secondary')) 
                                    }}">
                                        {{ ucwords(str_replace('_', ' ', $mhs->mahasiswaDetail->status_magang)) }}
                                    </span>
                                @else
                                    <span class="modern-badge badge-secondary">Belum Diatur</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $mhs->mahasiswaDetail->pembimbing->name ?? '-' }}</strong>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ isset($layout) && $layout == 'pembimbing' ? route('pembimbing.mahasiswa.show', $mhs->id) : route('admin.mahasiswa.show', $mhs->id) }}" class="btn-action btn-view" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @role('admin')
                                    <a href="{{ route('admin.mahasiswa.edit', $mhs->id) }}" class="btn-action btn-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.mahasiswa.delete', $mhs->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus mahasiswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endrole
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
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="empty-title">Belum Ada Data Mahasiswa</h3>
                <p class="empty-subtitle">Mulai tambahkan mahasiswa untuk mengelola data magang</p>
            </div>
        @endif
    </div>
</div>
@endsection