@extends('layouts.admin')

@section('title', 'Verifikasi Akun Mahasiswa')

@push('styles')
<style>
.verifikasi-container {
    max-width: 1400px;
    margin: 0 auto;
}

.page-header {
    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
    border-radius: 16px;
    padding: 2rem;
    margin-bottom: 2rem;
    color: white;
    box-shadow: 0 8px 32px rgba(99, 102, 241, 0.2);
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

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    color: #64748b;
}

.empty-icon {
    width: 120px;
    height: 120px;
    margin: 0 auto 2rem;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: white;
}

.empty-state h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1rem;
}

.empty-state p {
    font-size: 1rem;
    color: #64748b;
    max-width: 500px;
    margin: 0 auto;
}
</style>
@endpush

@section('content')
<div class="verifikasi-container">
<div class="page-header mb-4">
    <div class="row align-items-center">
        <div class="col">
            <h1 class="page-title">
                <i class="fas fa-user-check"></i>
                Verifikasi Akun Mahasiswa
            </h1>
            <p class="page-subtitle">
                Kelola dan verifikasi akun mahasiswa baru
            </p>
        </div>
    </div>
</div>

<div class="data-card">
    @if ($mahasiswa->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3>Tidak Ada Data</h3>
            <p>Tidak ada akun mahasiswa yang perlu diverifikasi saat ini.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>NIM</th>
                        <th>Status Verifikasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mahasiswa as $index => $mhs)
                    <tr>
                        <td><strong>{{ $index + 1 }}</strong></td>
                        <td><strong>{{ $mhs->name }}</strong></td>
                        <td>{{ $mhs->email }}</td>
                        <td>{{ $mhs->mahasiswaDetail->nim ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ 
                                $mhs->mahasiswaDetail->status_verifikasi == 'pending' ? 'warning' : 
                                ($mhs->mahasiswaDetail->status_verifikasi == 'diterima' ? 'success' : 'danger') 
                            }}">
                                {{ ucfirst($mhs->mahasiswaDetail->status_verifikasi) }}
                            </span>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.verifikasi.update', $mhs->id) }}" class="d-flex align-items-center gap-2">
                                @csrf
                                <select name="status_verifikasi" class="form-select form-select-sm">
                                    <option value="pending" {{ $mhs->mahasiswaDetail->status_verifikasi == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="diterima" {{ $mhs->mahasiswaDetail->status_verifikasi == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                    <option value="ditolak" {{ $mhs->mahasiswaDetail->status_verifikasi == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fa-save"></i> Update
                                </button>
                            </form>
                            @if ($mhs->mahasiswaDetail->status_verifikasi == 'ditolak')
                                <form method="POST" action="{{ route('admin.verifikasi.destroy', $mhs->id) }}" class="d-inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
</div>
@endsection
