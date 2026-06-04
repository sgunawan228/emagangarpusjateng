@extends(isset($layout) && $layout == 'pembimbing' ? 'layouts.pembimbing' : 'layouts.admin')

@section('title', 'Detail Laporan Akhir')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Laporan Akhir</h5>
        <a href="{{ isset($layout) && $layout == 'pembimbing' ? route('pembimbing.laporan-akhir') : route('admin.laporan-akhir') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <strong>Nama Mahasiswa:</strong>
                    <p>{{ $laporan->mahasiswa->name }}</p>
                </div>
                <div class="mb-3">
                    <strong>NIM:</strong>
                    <p>{{ $laporan->mahasiswa->mahasiswaDetail->nim ?? '-' }}</p>
                </div>
                <div class="mb-3">
                    <strong>Jurusan:</strong>
                    <p>{{ $laporan->mahasiswa->mahasiswaDetail->jurusan ?? '-' }}</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <strong>Tanggal Upload:</strong>
                    <p>{{ $laporan->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="mb-3">
                    <strong>Status:</strong>
                    <p><span class="badge bg-success">Uploaded</span></p>
                </div>
            </div>
        </div>
        
        <div class="mb-3">
            <strong>Judul Laporan:</strong>
            <div class="border rounded p-3 bg-light">
                {{ $laporan->judul_laporan ?? $laporan->judul }}
            </div>
        </div>
        
        <div class="mb-3">
            <strong>Deskripsi:</strong>
            <div class="border rounded p-3 bg-light">
                {{ $laporan->deskripsi }}
            </div>
        </div>
        
        @if($laporan->file_laporan)
        <div class="mb-3">
            <strong>File Laporan:</strong>
            <p>
                <a href="{{ asset('storage/' . $laporan->file_laporan) }}" target="_blank" class="btn btn-primary">
                    <i class="fas fa-download"></i> Download Laporan
                </a>
            </p>
        </div>
        @endif
        
        @if(isset($layout) && $layout == 'pembimbing' && $laporan->status_verifikasi == 'menunggu')
        <div class="mb-3">
            <strong>Aksi Pembimbing:</strong>
            <div class="d-flex gap-2 mt-2">
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#approveLaporanModal">
                    <i class="fas fa-check"></i> Setujui
                </button>
                <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectLaporanModal">
                    <i class="fas fa-times"></i> Tolak
                </button>
            </div>
        </div>
        @endif
        
        @if($laporan->komentar_pembimbing)
        <div class="mb-3">
            <strong>Komentar Pembimbing:</strong>
            <div class="border rounded p-3 bg-warning bg-opacity-10">
                {{ $laporan->komentar_pembimbing }}
            </div>
        </div>
        @endif
    </div>
</div>

@if(isset($layout) && $layout == 'pembimbing')
<!-- Approve Modal -->
<div class="modal fade" id="approveLaporanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Setujui Laporan Akhir</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pembimbing.laporan-akhir.approve', $laporan->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menyetujui laporan akhir dari <strong>{{ $laporan->mahasiswa->name }}</strong>?</p>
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
<div class="modal fade" id="rejectLaporanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tolak Laporan Akhir</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pembimbing.laporan-akhir.reject', $laporan->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menolak laporan akhir dari <strong>{{ $laporan->mahasiswa->name }}</strong>?</p>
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
@endif
@endsection