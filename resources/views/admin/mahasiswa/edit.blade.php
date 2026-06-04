@extends('layouts.admin')

@section('title', 'Edit Mahasiswa')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Data Mahasiswa</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.mahasiswa.update', $mahasiswa->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" class="form-control" id="nim" name="nim" 
                               value="{{ $mahasiswa->mahasiswaDetail->nim ?? '' }}">
                    </div>
                    
                    <div class="mb-3">
                        <label for="jurusan" class="form-label">Jurusan</label>
                        <input type="text" class="form-control" id="jurusan" name="jurusan" 
                               value="{{ $mahasiswa->mahasiswaDetail->jurusan ?? '' }}">
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status Magang</label>
                        <select class="form-control" id="status" name="status">
                            <option value="belum dimulai" {{ ($mahasiswa->mahasiswaDetail->status_magang ?? '') == 'belum dimulai' ? 'selected' : '' }}>Belum Dimulai</option>
                            <option value="berlangsung" {{ ($mahasiswa->mahasiswaDetail->status_magang ?? '') == 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                            <option value="selesai" {{ ($mahasiswa->mahasiswaDetail->status_magang ?? '') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ ($mahasiswa->mahasiswaDetail->status_magang ?? '') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="pembimbing_id" class="form-label">Pembimbing</label>
                        <select class="form-control" id="pembimbing_id" name="pembimbing_id">
                            <option value="">Pilih Pembimbing</option>
                            @foreach($pembimbing as $p)
                                <option value="{{ $p->id }}" 
                                    {{ ($mahasiswa->mahasiswaDetail->pembimbing_id ?? '') == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" 
                               value="{{ $mahasiswa->mahasiswaDetail->tanggal_mulai_magang ?? '' }}">
                    </div>
                    
                    <div class="mb-3">
                        <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" 
                               value="{{ $mahasiswa->mahasiswaDetail->tanggal_selesai_magang ?? '' }}">
                    </div>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.mahasiswa') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection