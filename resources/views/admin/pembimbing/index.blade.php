@extends('layouts.admin')

@section('title', 'Data Pembimbing')

@push('styles')
<style>
.pembimbing-container {
    max-width: 1400px;
    margin: 0 auto;
}

.page-header {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2rem;
    color: white;
    box-shadow: 0 8px 32px rgba(79, 172, 254, 0.2);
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
    color: #4facfe;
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

.supervisor-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.supervisor-avatar {
    width: 45px;
    height: 45px;
    border-radius: 12px;
    border: 2px solid #e2e8f0;
}

.supervisor-details h6 {
    margin: 0;
    font-weight: 600;
    color: #1e293b;
}

.supervisor-details p {
    margin: 0;
    font-size: 0.875rem;
    color: #64748b;
}

.contact-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.875rem;
    color: #64748b;
}

.contact-item i {
    width: 16px;
    color: #4facfe;
}

.position-badge {
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 8px rgba(79, 172, 254, 0.3);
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
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: white;
    box-shadow: 0 10px 30px rgba(79, 172, 254, 0.3);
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
    
    .supervisor-info {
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
<div class="pembimbing-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 class="page-title">
                    <i class="fas fa-user-tie"></i>
                    Data Pembimbing
                </h1>
                <p class="page-subtitle">
                    Kelola data pembimbing magang dengan mudah dan efisien
                </p>
            </div>
            <a href="{{ route('admin.pembimbing.create') }}" class="add-btn">
                <i class="fas fa-plus"></i>
                Tambah Pembimbing
            </a>
        </div>
    </div>

    <!-- Data Card -->
    <div class="data-card">
        @if($pembimbing->count() > 0)
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pembimbing</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Kontak</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pembimbing as $index => $pmb)
                        <tr>
                            <td><strong>{{ $index + 1 }}</strong></td>
                            <td>
                                <div class="supervisor-info">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($pmb->name) }}&background=4facfe&color=fff&size=45" 
                                         class="supervisor-avatar" alt="Avatar">
                                    <div class="supervisor-details">
                                        <h6>{{ $pmb->name }}</h6>
                                        <p>{{ $pmb->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <strong>{{ $pmb->pembimbingDetail->nip ?? '-' }}</strong>
                            </td>
                            <td>
                                @if($pmb->pembimbingDetail && $pmb->pembimbingDetail->jabatan)
                                    <span class="position-badge">{{ $pmb->pembimbingDetail->jabatan }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="contact-info">
                                    <div class="contact-item">
                                        <i class="fas fa-phone"></i>
                                        <span>{{ $pmb->pembimbingDetail->no_hp ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.pembimbing.show', $pmb->id) }}" class="btn-action btn-view" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.pembimbing.edit', $pmb->id) }}" class="btn-action btn-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.pembimbing.delete', $pmb->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin hapus pembimbing ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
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
                    <i class="fas fa-user-tie"></i>
                </div>
                <h3 class="empty-title">Belum Ada Data Pembimbing</h3>
                <p class="empty-subtitle">Mulai tambahkan pembimbing untuk mengelola bimbingan magang</p>
            </div>
        @endif
    </div>
</div>
@endsection