<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Absensi;
use App\Models\Logbook;
use App\Models\LaporanAkhir;

class DashboardController extends Controller
{
    public function index()
    {
        // Redirect admin ke dashboard admin
        if (Auth::user()->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }
        
        // Redirect pembimbing ke dashboard pembimbing
        if (Auth::user()->hasRole('pembimbing')) {
            return redirect()->route('pembimbing.dashboard');
        }
        
        $userId = Auth::id();
        
        // Cek apakah ini pertama kali user masuk dashboard
        $mahasiswaDetail = Auth::user()->mahasiswaDetail;
        if ($mahasiswaDetail && is_null($mahasiswaDetail->waktu_pertama_login)) {
            // Update waktu pertama kali login
            $mahasiswaDetail->waktu_pertama_login = now();
            $mahasiswaDetail->save();
        }
        
        // Ambil data absensi
        $totalAbsensi = Absensi::where('mahasiswa_id', $userId)->count();
        $absensiHadir = Absensi::where('mahasiswa_id', $userId)
            ->whereIn('status', ['hadir', 'terlambat'])->count();
        $todayAbsensi = Absensi::where('mahasiswa_id', $userId)
            ->whereDate('tanggal', today())->first();
        
        // Ambil data logbook
        $totalLogbook = Logbook::where('mahasiswa_id', $userId)->count();
        $logbookDisetujui = Logbook::where('mahasiswa_id', $userId)
            ->where('status_verifikasi', 'disetujui')->count();
        
        // Ambil data laporan akhir
        $totalLaporan = LaporanAkhir::where('mahasiswa_id', $userId)->count();
        $laporanDisetujui = LaporanAkhir::where('mahasiswa_id', $userId)
            ->where('status_verifikasi', 'disetujui')->count();
        
        // Recent activities
        $recentActivities = collect();
        
        // Tambah aktivitas absensi terbaru
        $recentAbsensi = Absensi::where('mahasiswa_id', $userId)
            ->latest('created_at')->first();
        if ($recentAbsensi) {
            $recentActivities->push((object) [
                'title' => 'Absensi ' . ucfirst($recentAbsensi->status),
                'description' => 'Absensi pada ' . $recentAbsensi->tanggal->format('d M Y'),
                'created_at' => $recentAbsensi->created_at,
                'type' => 'absensi',
                'icon' => 'calendar-check'
            ]);
        }
        
        // Tambah aktivitas logbook terbaru
        $recentLogbook = Logbook::where('mahasiswa_id', $userId)
            ->latest('created_at')->first();
        if ($recentLogbook) {
            $recentActivities->push((object) [
                'title' => 'Logbook Ditambahkan',
                'description' => 'Aktivitas pada ' . $recentLogbook->tanggal->format('d M Y'),
                'created_at' => $recentLogbook->created_at,
                'type' => 'logbook',
                'icon' => 'book'
            ]);
        }
        
        // Tambah aktivitas laporan terbaru
        $recentLaporan = LaporanAkhir::where('mahasiswa_id', $userId)
            ->latest('created_at')->first();
        if ($recentLaporan) {
            $recentActivities->push((object) [
                'title' => 'Laporan Akhir Diupload',
                'description' => 'Status: ' . ucfirst($recentLaporan->status_verifikasi),
                'created_at' => $recentLaporan->created_at,
                'type' => 'laporan',
                'icon' => 'file-alt'
            ]);
        }
        
        // Sort by created_at desc
        $recentActivities = $recentActivities->sortByDesc('created_at')->take(5);
        
        return view('dashboard', [
            'totalAbsensi' => $totalAbsensi,
            'absensiHadir' => $absensiHadir,
            'todayAbsensi' => $todayAbsensi,
            'totalLogbook' => $totalLogbook,
            'logbookDisetujui' => $logbookDisetujui,
            'totalLaporan' => $totalLaporan,
            'laporanDisetujui' => $laporanDisetujui,
            'recentActivities' => $recentActivities
        ]);
    }
}