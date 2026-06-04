@extends('layouts.app')

@section('title', 'Upload Laporan Akhir')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Header Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body bg-gradient-primary text-white text-center py-4">
                    <i class="fas fa-file-upload fa-3x mb-3"></i>
                    <h3 class="mb-2">Upload Laporan Akhir</h3>
                    <p class="mb-0 opacity-75">Upload laporan akhir magang Anda dalam format PDF</p>
                </div>
            </div>

            <!-- Form Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('laporan-akhir.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="judul_laporan" class="form-label fw-semibold">
                                <i class="fas fa-heading me-2 text-primary"></i>Judul Laporan
                            </label>
                            <input type="text" class="form-control form-control-lg @error('judul_laporan') is-invalid @enderror" 
                                   id="judul_laporan" name="judul_laporan" value="{{ old('judul_laporan') }}" 
                                   placeholder="Masukkan judul laporan akhir..." required>
                            @error('judul_laporan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="file_laporan" class="form-label fw-semibold">
                                <i class="fas fa-file-pdf me-2 text-danger"></i>File Laporan (PDF)
                            </label>
                            <div class="border border-2 border-dashed rounded p-4 text-center">
                                <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-3"></i>
                                <input type="file" class="form-control @error('file_laporan') is-invalid @enderror" 
                                       id="file_laporan" name="file_laporan" accept=".pdf" required>
                                <div class="form-text mt-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Format: PDF | Maksimal: 10MB
                                </div>
                                @error('file_laporan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Guidelines -->
                        <div class="alert alert-info border-0 mb-4">
                            <h6 class="alert-heading">
                                <i class="fas fa-lightbulb me-2"></i>Panduan Upload
                            </h6>
                            <ul class="mb-0 small">
                                <li>Pastikan file dalam format PDF</li>
                                <li>Ukuran file maksimal 10MB</li>
                                <li>Judul laporan harus jelas dan deskriptif</li>
                                <li>File akan direview oleh pembimbing</li>
                            </ul>
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary btn-lg flex-fill">
                                <i class="fas fa-upload me-2"></i>Upload Laporan
                            </button>
                            <a href="{{ route('laporan-akhir.index') }}" class="btn btn-outline-secondary btn-lg">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.border-dashed {
    border-style: dashed !important;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}
</style>
@endpush