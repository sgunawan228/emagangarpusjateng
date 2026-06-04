@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header dengan Gradient Background -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-4 text-white">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('absensi.index') }}" class="btn btn-light btn-sm rounded-circle me-3 shadow-sm" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-arrow-left text-primary"></i>
                        </a>
                        <div>
                            <h2 class="fw-bold mb-1"><i class="fas fa-user-clock me-2"></i>Tambah Absensi</h2>
                            <p class="mb-0 opacity-75">Catat kehadiran magang Anda dengan mudah</p>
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
                <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                    <i class="fas fa-clipboard-list text-primary fs-4"></i>
                </div>
                <div>
                    <h5 class="mb-1 fw-bold">Form Absensi</h5>
                    <p class="text-muted mb-0 small">Lengkapi data kehadiran Anda</p>
                </div>
            </div>
        </div>
        
        <div class="card-body p-4">
            <form action="{{ route('absensi.store') }}" method="POST" id="absensiForm">
                @csrf
                
                <!-- Tanggal & Status -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="date" name="tanggal" id="tanggal" class="form-control form-control-lg border-2" value="{{ date('Y-m-d') }}" required>
                            <label for="tanggal"><i class="fas fa-calendar text-primary me-2"></i>Tanggal <span class="text-danger">*</span></label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <select name="status" id="status" class="form-select form-select-lg border-2" required>
                                <option value="hadir" selected>✅ Hadir</option>
                                <option value="terlambat">⏰ Terlambat</option>
                                <option value="izin">📝 Izin</option>
                                <option value="sakit">🏥 Sakit</option>
                                <option value="alpha">❌ Alpha</option>
                            </select>
                            <label for="status"><i class="fas fa-user-check text-success me-2"></i>Status Kehadiran <span class="text-danger">*</span></label>
                        </div>
                    </div>
                </div>

                <!-- Waktu Masuk & Keluar -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="time" name="waktu_masuk" id="waktu_masuk" class="form-control form-control-lg border-2" value="{{ date('H:i') }}" required>
                            <label for="waktu_masuk"><i class="fas fa-clock text-success me-2"></i>Waktu Masuk <span class="text-danger">*</span></label>
                        </div>
                        <div class="form-text mt-2">
                            <i class="fas fa-info-circle text-info me-1"></i>Waktu saat ini: <span class="fw-semibold" id="currentTime">{{ date('H:i:s') }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="time" name="waktu_keluar" id="waktu_keluar" class="form-control form-control-lg border-2">
                            <label for="waktu_keluar"><i class="fas fa-clock text-danger me-2"></i>Waktu Keluar</label>
                        </div>
                        <div class="form-text mt-2">
                            <i class="fas fa-lightbulb text-warning me-1"></i>Kosongkan jika belum pulang
                        </div>
                    </div>
                </div>

                <!-- Lokasi dengan Suggestions -->
                <div class="mb-4">
                    <div class="form-floating">
                        <input type="text" name="lokasi" id="lokasi" class="form-control form-control-lg border-2" value="Kantor" placeholder="Masukkan lokasi absensi" list="lokasiSuggestions">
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
                        <i class="fas fa-map text-info me-1"></i>Pilih atau ketik lokasi absensi Anda
                    </div>
                </div>

                <!-- Keterangan dengan Counter -->
                <div class="mb-4">
                    <div class="form-floating">
                        <textarea name="keterangan" id="keterangan" class="form-control border-2" style="height: 120px" placeholder="Tambahkan keterangan jika diperlukan" maxlength="500"></textarea>
                        <label for="keterangan"><i class="fas fa-comment-alt text-info me-2"></i>Keterangan Tambahan</label>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <div class="form-text">
                            <i class="fas fa-pen text-secondary me-1"></i>Opsional - Jelaskan kondisi khusus jika ada
                        </div>
                        <small class="text-muted"><span id="charCount">0</span>/500</small>
                    </div>
                </div>

                <!-- Photo Proof -->
                <div class="mb-4">
                    <label for="photo_proof" class="form-label fw-bold"><i class="fas fa-camera text-primary me-2"></i>Bukti Foto Kehadiran <span class="text-danger">*</span></label>
                    <div class="border rounded p-3">
                        <video id="cameraFeed" class="w-100 rounded mb-3" autoplay style="display: none;"></video>
                        <canvas id="photoCanvas" class="w-100 rounded mb-3" style="display: none;"></canvas>
                        <input type="hidden" name="photo_data" id="photoData">
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" id="startCameraButton" class="btn btn-info btn-sm" style="display: none;"><i class="fas fa-video me-2"></i>Buka Kamera</button>
                            <button type="button" id="takePictureButton" class="btn btn-success btn-sm" style="display: none;"><i class="fas fa-camera me-2"></i>Ambil Foto</button>
                            <button type="button" id="retakePictureButton" class="btn btn-warning btn-sm" style="display: none;"><i class="fas fa-redo me-2"></i>Ambil Ulang</button>
                        </div>
                        <div class="form-text mt-2 text-center">
                            <i class="fas fa-info-circle text-info me-1"></i>Ambil foto diri Anda sebagai bukti kehadiran.
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-3 pt-3">
                    <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill shadow-sm" style="background: linear-gradient(45deg, #667eea, #764ba2); border: none;">
                        <i class="fas fa-save me-2"></i>Simpan Absensi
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
    border-color: #667eea;
    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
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
// Update current time
setInterval(function() {
    const now = new Date();
    document.getElementById('currentTime').textContent = now.toLocaleTimeString('id-ID');
}, 1000);

// Character counter
document.getElementById('keterangan').addEventListener('input', function() {
    document.getElementById('charCount').textContent = this.value.length;
});

// Auto-fill current time button
document.getElementById('waktu_masuk').addEventListener('focus', function() {
    if (!this.value) {
        const now = new Date();
        this.value = now.toTimeString().slice(0, 5);
    }
});

// Camera and Photo Proof Logic
const cameraFeed = document.getElementById('cameraFeed');
const photoCanvas = document.getElementById('photoCanvas');
const photoData = document.getElementById('photoData');
const startCameraButton = document.getElementById('startCameraButton');
const takePictureButton = document.getElementById('takePictureButton');
const retakePictureButton = document.getElementById('retakePictureButton');
const context = photoCanvas.getContext('2d');
let stream;

async function startCamera() {
    console.log('startCamera function called');
    try {
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
        cameraFeed.srcObject = stream;
        cameraFeed.style.display = 'block';
        startCameraButton.style.display = 'none';
        takePictureButton.style.display = 'inline-block';
        photoCanvas.style.display = 'none';
        photoData.value = '';
    } catch (err) {
        console.error("Error accessing camera or starting function: ", err);
        alert('Terjadi kesalahan saat memulai kamera. Pastikan Anda memberikan izin.');
        startCameraButton.style.display = 'inline-block'; // Show button if auto-start fails
        console.log('Camera started successfully, hiding start button.');
    }
}

startCameraButton.addEventListener('click', () => {
    console.log('Start Camera Button clicked.');
    startCamera();
}); // Keep event listener for manual retry

// Auto-start camera on page load
window.addEventListener('load', () => {
    console.log('Window loaded, attempting to auto-start camera.');
    startCamera();
});

takePictureButton.addEventListener('click', () => {
    photoCanvas.width = cameraFeed.videoWidth;
    photoCanvas.height = cameraFeed.videoHeight;
    context.drawImage(cameraFeed, 0, 0, photoCanvas.width, photoCanvas.height);
    const dataURL = photoCanvas.toDataURL('image/jpeg', 0.8);
    photoData.value = dataURL;

    cameraFeed.style.display = 'none';
    photoCanvas.style.display = 'block';
    takePictureButton.style.display = 'none';
    retakePictureButton.style.display = 'inline-block';

    if (stream) {
        stream.getTracks().forEach(track => track.stop());
    }
});

retakePictureButton.addEventListener('click', () => {
    cameraFeed.style.display = 'block';
    photoCanvas.style.display = 'none';
    takePictureButton.style.display = 'inline-block';
    retakePictureButton.style.display = 'none';
    photoData.value = '';
    startCameraButton.click(); // Re-open camera
});

// Form submission validation for photo
document.getElementById('absensiForm').addEventListener('submit', function(event) {
    if (!photoData.value) {
        event.preventDefault();
        alert('Mohon ambil foto sebagai bukti kehadiran sebelum menyimpan.');
    }
});
</script>
@endsection
