@extends(isset($layout) && $layout == 'pembimbing' ? 'layouts.pembimbing' : 'layouts.admin')

@section('title', 'Detail Mahasiswa')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Mahasiswa</h5>
        <a href="{{ isset($layout) && $layout == 'pembimbing' ? route('pembimbing.mahasiswa') : route('admin.mahasiswa') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Nama:</strong></td>
                        <td>{{ $mahasiswa->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td>{{ $mahasiswa->email }}</td>
                    </tr>
                    <tr>
                        <td><strong>NIM:</strong></td>
                        <td>{{ $mahasiswa->mahasiswaDetail->nim ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Jurusan:</strong></td>
                        <td>{{ $mahasiswa->mahasiswaDetail->jurusan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Status Magang:</strong></td>
                        <td>
                            @if($mahasiswa->mahasiswaDetail && $mahasiswa->mahasiswaDetail->status_magang)
                                <span class="badge bg-{{ 
                                    $mahasiswa->mahasiswaDetail->status_magang == 'berlangsung' ? 'success' : 
                                    ($mahasiswa->mahasiswaDetail->status_magang == 'selesai' ? 'primary' : 
                                    ($mahasiswa->mahasiswaDetail->status_magang == 'belum dimulai' ? 'warning' : 'danger')) 
                                }}">
                                    {{ ucwords(str_replace('_', ' ', $mahasiswa->mahasiswaDetail->status_magang)) }}
                                </span>
                            @else
                                <span class="badge bg-secondary">Belum Diatur</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Pembimbing:</strong></td>
                        <td>{{ $mahasiswa->mahasiswaDetail->pembimbing->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Mulai:</strong></td>
                        <td>{{ $mahasiswa->mahasiswaDetail->tanggal_mulai_magang ? \Carbon\Carbon::parse($mahasiswa->mahasiswaDetail->tanggal_mulai_magang)->format('d/m/Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Selesai:</strong></td>
                        <td>{{ $mahasiswa->mahasiswaDetail->tanggal_selesai_magang ? \Carbon\Carbon::parse($mahasiswa->mahasiswaDetail->tanggal_selesai_magang)->format('d/m/Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Bergabung:</strong></td>
                        <td>{{ $mahasiswa->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection