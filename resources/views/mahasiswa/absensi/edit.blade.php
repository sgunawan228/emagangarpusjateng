@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header dengan Gradient Background -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('absensi.index') }}" class="btn btn-light btn-sm rounded-circle me-3 shadow-sm" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-arrow-left text-primary"></i>
                        </a>
                        <div>
                            <h2 class="fw-bold mb-1"><i class="fas fa-edit me-2"></i>Edit Absensi</h2>
                            <p class="mb-0 opacity-75">Perbarui data kehadiran tanggal {{ \Carbon\Carbon::parse($absensi->tanggal)->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Card dengan Animasi -->
    <div class="card border-0 shadow-lg rounded-4" style="animation: slideUp 0.5s ease-out;">
        <div class="card-header bg-white border-0 rounded-top-4 p-4">
            <div class="d-flex align-items-center">
                <div class="bg-warning bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="fas fa-user-edit text-warning fs-4"></i>
                </div>
                <div>
                    <h5 class="mb-1 fw-bold">Edit Data Absensi</h5>
                    <p class="text-muted mb-0 small">Perbarui informasi kehadiran Anda</p>
                </div>
            </div>
        </div>
        
        <div class="card-body p-4">
            <form action="{{ route('absensi.update', $absensi->id) }}" method="POST" id="editAbsensiForm">
                @csrf
                @method('PUT')
                
                <!-- Tanggal & Status -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" name="tanggal" id="tanggal" class="form-control form-control-lg border-2" value="{{ $absensi->tanggal }}" required>
                            <label for="tanggal"><i class="fas fa-calendar text-primary me-2"></i>Tanggal <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="status" id="status" class="form-select form-select-lg border-2" required>
                                <option value="hadir" {{ $absensi->status == 'hadir' ? 'selected' : '' }}>✅ Hadir</option>
                                <option value="terlambat" {{ $absensi->status == 'terlambat' ? 'selected' : '' }}>⏰ Terlambat</option>
                                <option value="izin" {{ $absensi->status == 'izin' ? 'selected' : '' }}>📝 Izin</option>
                                <option value="sakit" {{ $absensi->status == 'sakit' ? 'selected' : '' }}>🏥 Sakit</option>
                                <option value="alpha" {{ $absensi->status == 'alpha' ? 'selected' : '' }}>❌ Alpha</option>
                            </select>
                            <label for="status"><i class="fas fa-user-check text-success me-2"></i>Status Kehadiran <span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>

                <!-- Waktu Masuk & Keluar -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="time" name="waktu_masuk" id="waktu_masuk" class="form-control form-control-lg border-2" value="{{ $absensi->waktu_masuk ? \Carbon\Carbon::parse($absensi->waktu_masuk)->format('H:i') : '' }}" required>
                            <label for="waktu_masuk"><i class="fas fa-clock text-success me-2"></i>Waktu Masuk <span class="text-danger">*</span></label>
                        </div>
                        <div class="form-text mt-2">
                            <i class="fas fa-info-circle text-info me-1"></i>Waktu masuk saat ini: <span class="fw-semibold">{{ $absensi->waktu_masuk ? \Carbon\Carbon::parse($absensi->waktu_masuk)->format('H:i') : 'Belum diisi' }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="time" name="waktu_keluar" id="waktu_keluar" class="form-control form-control-lg border-2" value="{{ $absensi->waktu_keluar ? \Carbon\Carbon::parse($absensi->waktu_keluar)->format('H:i') : '' }}">
                            <label for="waktu_keluar"><i class="fas fa-clock text-danger me-2"></i>Waktu Keluar</label>
                        </div>
                        <div class="form-text mt-2">
                            @if($absensi->waktu_keluar)
                                <i class="fas fa-check-circle text-success me-1"></i>Sudah absen keluar: <span class="fw-semibold">{{ \Carbon\Carbon::parse($absensi->waktu_keluar)->format('H:i') }}</span>
                            @else
                                <i class="fas fa-clock text-warning me-1"></i>Belum absen keluar
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Lokasi dengan Suggestions -->
                <div class="mb-4">
                    <div class="form-floating">
                        <input type="text" name="lokasi" id="lokasi" class="form-control form-control-lg border-2" value="{{ $absensi->lokasi }}" placeholder="Masukkan lokasi absensi" list="lokasiSuggestions">
                        <label for="lokasi"><i class="fas fa-map-marker-alt text-warning me-2"></i>Lokasi Absensi</label>
                    </div>
                    <datalist id="lokasiSuggestions">
                        <option value="Kantor Pusat">
                        <option value="Kantor Cabang">
                        <option value="Work From Home">
                        <option value="Client Office">
                        <option value="Lapangan">
                    </datalist>
                    <div class="form-text mt-2">
                        <i class="fas fa-map text-info me-1"></i>Lokasi saat ini: <span class="fw-semibold">{{ $absensi->lokasi ?: 'Tidak ada' }}</span>
                    </div>
                </div>

                <!-- Keterangan dengan Counter -->
                <div class="mb-4">
                    <div class="form-floating">
                        <textarea name="keterangan" id="keterangan" class="form-control border-2" style="height: 120px" placeholder="Tambahkan keterangan jika diperlukan" maxlength="500">{{ $absensi->keterangan }}</textarea>
                        <label for="keterangan"><i class="fas fa-comment-alt text-info me-2"></i>Keterangan Tambahan</label>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <div class="form-text">
                            <i class="fas fa-pen text-secondary me-1"></i>Opsional - Jelaskan perubahan atau kondisi khusus
                        </div>
                        <small class="text-muted"><span id="charCount">{{ strlen($absensi->keterangan ?? '') }}</span>/500</small>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-3 pt-3">
                    <button type="submit" class="btn btn-warning btn-lg px-5 rounded-pill shadow-sm" style="background: linear-gradient(45deg, #f093fb, #f5576c); border: none; color: white;">
                        <i class="fas fa-save me-2"></i>Perbarui Data
                    </button>
                    <a href="{{ route('absensi.index') }}" class="btn btn-outline-secondary btn-lg px-5 rounded-pill">
                        <i class="fas fa-times me-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form-floating > .form-control:focus,
.form-floating > .form-select:focus {
    border-color: #f5576c;
    box-shadow: 0 0 0 0.25rem rgba(245, 87, 108, 0.25);
}

.form-floating > label {
    color: #6c757d;
    font-weight: 500;
}

.btn:hover {
    transform: translateY(-2px);
    transition: all 0.3s ease;
}
</style>

<script>
// Character counter
document.getElementById('keterangan').addEventListener('input', function() {
    document.getElementById('charCount').textContent = this.value.length;
});
</script>
@endsection