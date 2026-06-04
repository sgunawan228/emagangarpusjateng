@extends('layouts.admin')

@section('title', 'Detail Pembimbing')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Pembimbing</h5>
        <a href="{{ route('admin.pembimbing') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Nama:</strong></td>
                        <td>{{ $pembimbing->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td>{{ $pembimbing->email }}</td>
                    </tr>
                    <tr>
                        <td><strong>NIP:</strong></td>
                        <td>{{ $pembimbing->pembimbingDetail->nip ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Jabatan:</strong></td>
                        <td>{{ $pembimbing->pembimbingDetail->jabatan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>No HP:</strong></td>
                        <td>{{ $pembimbing->pembimbingDetail->no_hp ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Jumlah Mahasiswa Bimbingan:</strong></td>
                        <td>{{ $pembimbing->mahasiswaBimbingan->count() ?? 0 }} Mahasiswa</td>
                    </tr>
                    <tr>
                        <td><strong>Bergabung:</strong></td>
                        <td>{{ $pembimbing->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection