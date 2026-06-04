@extends('layouts.admin')

@section('title', 'Edit Pembimbing')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Data Pembimbing</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.pembimbing.update', $pembimbing->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nip" class="form-label">NIP</label>
                        <input type="text" class="form-control" id="nip" name="nip" 
                               value="{{ $pembimbing->pembimbingDetail->nip ?? '' }}">
                    </div>
                    
                    <div class="mb-3">
                        <label for="jabatan" class="form-label">Jabatan</label>
                        <input type="text" class="form-control" id="jabatan" name="jabatan" 
                               value="{{ $pembimbing->pembimbingDetail->jabatan ?? '' }}">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="no_hp" class="form-label">No HP</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" 
                               value="{{ $pembimbing->pembimbingDetail->no_hp ?? '' }}">
                    </div>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.pembimbing') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection