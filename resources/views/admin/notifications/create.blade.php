@extends('layouts.admin')

@section('title', 'Kirim Notifikasi')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2><i class="fas fa-paper-plane me-2"></i>Kirim Notifikasi</h2>
                <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.notifications.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Notifikasi</label>
                            <select name="tipe" class="form-select" required>
                                <option value="">Pilih Jenis</option>
                                <option value="info">Informasi Umum</option>
                                <option value="deadline">Tenggat Waktu</option>
                                <option value="absensi">Pengingat Absensi</option>
                                <option value="logbook">Pengingat Logbook</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Target Penerima</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="target" id="all" value="all" checked>
                                <label class="form-check-label" for="all">
                                    Semua Mahasiswa
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="target" id="specific" value="specific">
                                <label class="form-check-label" for="specific">
                                    Mahasiswa Tertentu
                                </label>
                            </div>
                        </div>

                        <div class="mb-3" id="mahasiswa-select" style="display: none;">
                            <label class="form-label fw-bold">Pilih Mahasiswa</label>
                            <select name="mahasiswa_ids[]" class="form-select" multiple size="5">
                                @foreach($mahasiswa as $mhs)
                                    <option value="{{ $mhs->id }}">{{ $mhs->name }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Tahan Ctrl untuk memilih beberapa mahasiswa</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Pesan Notifikasi</label>
                            <textarea name="pesan" class="form-control" rows="4" placeholder="Tulis pesan notifikasi..." required></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Notifikasi
                            </button>
                            <a href="{{ route('admin.notifications.index') }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Template Pesan</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Tenggat Laporan:</strong>
                        <p class="small text-muted">Pengingat: Batas pengumpulan laporan akhir adalah tanggal [tanggal]. Pastikan laporan sudah lengkap dan sesuai format.</p>
                    </div>
                    <div class="mb-3">
                        <strong>Pengingat Absensi:</strong>
                        <p class="small text-muted">Mohon diingat untuk melakukan absensi hari ini. Batas waktu absensi adalah pukul 07:00 WIB</p>
                    </div>
                    <div class="mb-3">
                        <strong>Pengingat Logbook:</strong>
                        <p class="small text-muted">Harap lengkapi logbook harian Anda. Logbook yang belum diisi: [tanggal].</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const targetRadios = document.querySelectorAll('input[name="target"]');
    const mahasiswaSelect = document.getElementById('mahasiswa-select');
    
    targetRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'specific') {
                mahasiswaSelect.style.display = 'block';
                mahasiswaSelect.querySelector('select').required = true;
            } else {
                mahasiswaSelect.style.display = 'none';
                mahasiswaSelect.querySelector('select').required = false;
            }
        });
    });
});
</script>
@endpush
@endsection