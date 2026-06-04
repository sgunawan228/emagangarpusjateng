@extends('layouts.app')

@section('title', 'Edit Laporan Akhir')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="mb-0">Edit Laporan Akhir</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('laporan-akhir.update', $laporan->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="judul_laporan" class="form-label">Judul Laporan</label>
                            <input type="text" class="form-control @error('judul_laporan') is-invalid @enderror" 
                                   id="judul_laporan" name="judul_laporan" 
                                   value="{{ old('judul_laporan', $laporan->judul_laporan) }}" required>
                            @error('judul_laporan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">File Saat Ini</label>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="fas fa-file-pdf text-danger"></i>
                                <a href="{{ asset('storage/'.$laporan->file_laporan) }}" target="_blank" class="text-decoration-none">
                                    {{ basename($laporan->file_laporan) }}
                                </a>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="file_laporan" class="form-label">Ganti File Laporan (Opsional)</label>
                            <input type="file" class="form-control @error('file_laporan') is-invalid @enderror" 
                                   id="file_laporan" name="file_laporan" accept=".pdf">
                            <div class="form-text">Kosongkan jika tidak ingin mengganti file. Format: PDF, Maksimal 10MB</div>
                            @error('file_laporan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Laporan
                            </button>
                            <a href="{{ route('laporan-akhir.index') }}" class="btn btn-secondary">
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