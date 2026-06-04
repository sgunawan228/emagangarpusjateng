<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Absensi;
use App\Models\Logbook;
use App\Models\LaporanAkhir;
use App\Models\MahasiswaDetail;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PembimbingController extends Controller
{
    public function dashboard()
    {
        $pembimbing = Auth::user();
        
        // Ambil mahasiswa yang dibimbing
        $mahasiswaBimbingan = MahasiswaDetail::where('pembimbing_id', $pembimbing->id)->with('user')->get();
        $mahasiswaIds = $mahasiswaBimbingan->pluck('user_id');
        
        $totalMahasiswa = $mahasiswaBimbingan->count();
        $absensiHariIni = $mahasiswaIds->count() > 0 ? Absensi::whereIn('mahasiswa_id', $mahasiswaIds)
            ->whereDate('tanggal', Carbon::today())
            ->count() : 0;
        $logbookBelumDiverifikasi = $mahasiswaIds->count() > 0 ? Logbook::whereIn('mahasiswa_id', $mahasiswaIds)
            ->where('status_verifikasi', 'menunggu')
            ->count() : 0;
        
        $recentAbsensi = $mahasiswaIds->count() > 0 ? Absensi::with('mahasiswa')
            ->whereIn('mahasiswa_id', $mahasiswaIds)
            ->latest()
            ->take(5)
            ->get() : collect();
            
        $recentLogbooks = $mahasiswaIds->count() > 0 ? Logbook::with('mahasiswa')
            ->whereIn('mahasiswa_id', $mahasiswaIds)
            ->latest()
            ->take(5)
            ->get() : collect();

        return view('pembimbing.dashboard', compact(
            'totalMahasiswa',
            'absensiHariIni',
            'logbookBelumDiverifikasi',
            'recentAbsensi',
            'recentLogbooks'
        ));
    }

    public function mahasiswa()
    {
        $pembimbing = Auth::user();
        $mahasiswaBimbingan = MahasiswaDetail::where('pembimbing_id', $pembimbing->id)->with('user')->get();
        
        // Transform data agar sesuai dengan format yang diharapkan view
        $mahasiswa = $mahasiswaBimbingan->map(function($detail) {
            $user = $detail->user;
            $user->mahasiswaDetail = $detail;
            return $user;
        });
        
        return view('admin.mahasiswa.index', compact('mahasiswa'))->with('layout', 'pembimbing');
    }

    public function absensi()
    {
        $pembimbing = Auth::user();
        $mahasiswaIds = MahasiswaDetail::where('pembimbing_id', $pembimbing->id)->pluck('user_id');
        
        $mahasiswa = $mahasiswaIds->count() > 0 ? User::role('mahasiswa')
            ->whereIn('id', $mahasiswaIds)
            ->with(['mahasiswaDetail', 'absensi' => function($query) {
                $query->latest()->take(1);
            }])
            ->withCount('absensi')
            ->get() : collect();
            
        return view('admin.absensi.index', compact('mahasiswa'))->with('layout', 'pembimbing');
    }

    public function absensiDetail($userId)
    {
        $pembimbing = Auth::user();
        $mahasiswaIds = MahasiswaDetail::where('pembimbing_id', $pembimbing->id)->pluck('user_id');
        
        if (!$mahasiswaIds->contains($userId)) {
            abort(403, 'Anda tidak memiliki akses ke absensi mahasiswa ini.');
        }
        
        $mahasiswa = User::role('mahasiswa')->findOrFail($userId);
        $absensi = Absensi::where('mahasiswa_id', $userId)
            ->with('mahasiswa')
            ->latest()
            ->paginate(20);
        return view('admin.absensi.detail', compact('absensi', 'mahasiswa'))->with('layout', 'pembimbing');
    }

    public function logbook()
    {
        $pembimbing = Auth::user();
        $mahasiswaIds = MahasiswaDetail::where('pembimbing_id', $pembimbing->id)->pluck('user_id');
        
        $mahasiswa = $mahasiswaIds->count() > 0 ? User::role('mahasiswa')
            ->whereIn('id', $mahasiswaIds)
            ->with(['mahasiswaDetail', 'logbooks' => function($query) {
                $query->latest()->take(1);
            }])
            ->withCount('logbooks')
            ->get() : collect();
            
        return view('admin.logbook.index', compact('mahasiswa'))->with('layout', 'pembimbing');
    }

    public function logbookDetail($userId)
    {
        $pembimbing = Auth::user();
        $mahasiswaIds = MahasiswaDetail::where('pembimbing_id', $pembimbing->id)->pluck('user_id');
        
        if (!$mahasiswaIds->contains($userId)) {
            abort(403, 'Anda tidak memiliki akses ke logbook mahasiswa ini.');
        }
        
        $mahasiswa = User::role('mahasiswa')->findOrFail($userId);
        $logbooks = Logbook::where('mahasiswa_id', $userId)
            ->with('mahasiswa')
            ->latest()
            ->paginate(20);
        return view('admin.logbook.detail', compact('logbooks', 'mahasiswa'))->with('layout', 'pembimbing');
    }

    public function laporanAkhir()
    {
        $pembimbing = Auth::user();
        $mahasiswaIds = MahasiswaDetail::where('pembimbing_id', $pembimbing->id)->pluck('user_id');
        
        $mahasiswa = $mahasiswaIds->count() > 0 ? User::role('mahasiswa')
            ->whereIn('id', $mahasiswaIds)
            ->with(['mahasiswaDetail', 'laporanAkhir'])
            ->get() : collect();
            
        return view('admin.laporan-akhir.index', compact('mahasiswa'))->with('layout', 'pembimbing');
    }

    public function laporanAkhirDetail($userId)
    {
        $pembimbing = Auth::user();
        $mahasiswaIds = MahasiswaDetail::where('pembimbing_id', $pembimbing->id)->pluck('user_id');
        
        if (!$mahasiswaIds->contains($userId)) {
            abort(403, 'Anda tidak memiliki akses ke laporan mahasiswa ini.');
        }
        
        $mahasiswa = User::role('mahasiswa')->findOrFail($userId);
        $laporans = LaporanAkhir::where('mahasiswa_id', $userId)
            ->with('mahasiswa')
            ->latest()
            ->get();
        return view('admin.laporan-akhir.detail', compact('laporans', 'mahasiswa'))->with('layout', 'pembimbing');
    }

    public function showMahasiswa($id)
    {
        $pembimbing = Auth::user();
        $mahasiswaIds = MahasiswaDetail::where('pembimbing_id', $pembimbing->id)->pluck('user_id');
        
        if (!$mahasiswaIds->contains($id)) {
            abort(403, 'Anda tidak memiliki akses ke mahasiswa ini.');
        }
        
        $mahasiswa = User::with('mahasiswaDetail')->findOrFail($id);
        
        if (!$mahasiswa->mahasiswaDetail) {
            return redirect()->route('pembimbing.mahasiswa')->with('error', 'Mahasiswa belum melengkapi data profil.');
        }
        
        return view('admin.mahasiswa.show', compact('mahasiswa'))->with('layout', 'pembimbing');
    }

    public function showLaporanAkhir($id)
    {
        $pembimbing = Auth::user();
        $mahasiswaIds = MahasiswaDetail::where('pembimbing_id', $pembimbing->id)->pluck('user_id');
        
        $laporan = LaporanAkhir::with('mahasiswa')->findOrFail($id);
        
        if (!$mahasiswaIds->contains($laporan->mahasiswa_id)) {
            abort(403, 'Anda tidak memiliki akses ke laporan ini.');
        }
        
        return view('admin.laporan-akhir.show', compact('laporan'))->with('layout', 'pembimbing');
    }

    public function approveLogbook(Request $request, $id)
    {
        $pembimbing = Auth::user();
        $mahasiswaIds = MahasiswaDetail::where('pembimbing_id', $pembimbing->id)->pluck('user_id');
        
        $logbook = Logbook::findOrFail($id);
        
        if (!$mahasiswaIds->contains($logbook->mahasiswa_id)) {
            abort(403, 'Anda tidak memiliki akses ke logbook ini.');
        }
        
        $logbook->update([
            'status_verifikasi' => 'disetujui',
            'komentar_pembimbing' => $request->komentar
        ]);
        
        // Kirim notifikasi ke mahasiswa
        Notification::create([
            'user_id' => $logbook->mahasiswa_id,
            'judul' => 'Logbook Disetujui',
            'pesan' => 'Logbook Anda tanggal ' . $logbook->tanggal->format('d/m/Y') . ' telah disetujui oleh pembimbing.',
            'tipe' => 'success',
            'dibaca' => false
        ]);
        
        return redirect()->back()->with('success', 'Logbook berhasil disetujui.');
    }

    public function rejectLogbook(Request $request, $id)
    {
        $pembimbing = Auth::user();
        $mahasiswaIds = MahasiswaDetail::where('pembimbing_id', $pembimbing->id)->pluck('user_id');
        
        $logbook = Logbook::findOrFail($id);
        
        if (!$mahasiswaIds->contains($logbook->mahasiswa_id)) {
            abort(403, 'Anda tidak memiliki akses ke logbook ini.');
        }
        
        $logbook->update([
            'status_verifikasi' => 'ditolak',
            'komentar_pembimbing' => $request->komentar
        ]);
        
        // Kirim notifikasi ke mahasiswa
        Notification::create([
            'user_id' => $logbook->mahasiswa_id,
            'judul' => 'Logbook Ditolak',
            'pesan' => 'Logbook Anda tanggal ' . $logbook->tanggal->format('d/m/Y') . ' ditolak. Alasan: ' . $request->komentar,
            'tipe' => 'error',
            'dibaca' => false
        ]);
        
        return redirect()->back()->with('success', 'Logbook berhasil ditolak.');
    }

    public function approveLaporan(Request $request, $id)
    {
        $pembimbing = Auth::user();
        $mahasiswaIds = MahasiswaDetail::where('pembimbing_id', $pembimbing->id)->pluck('user_id');
        
        $laporan = LaporanAkhir::findOrFail($id);
        
        if (!$mahasiswaIds->contains($laporan->mahasiswa_id)) {
            abort(403, 'Anda tidak memiliki akses ke laporan ini.');
        }
        
        $laporan->update([
            'status_verifikasi' => 'disetujui',
            'komentar_pembimbing' => $request->komentar
        ]);
        
        // Kirim notifikasi ke mahasiswa
        Notification::create([
            'user_id' => $laporan->mahasiswa_id,
            'tipe' => 'laporan',
            'pesan' => 'Laporan akhir Anda "' . $laporan->judul_laporan . '" telah disetujui oleh pembimbing.',
            'dibaca' => false
        ]);
        
        return redirect()->back()->with('success', 'Laporan akhir berhasil disetujui.');
    }

    public function rejectLaporan(Request $request, $id)
    {
        $pembimbing = Auth::user();
        $mahasiswaIds = MahasiswaDetail::where('pembimbing_id', $pembimbing->id)->pluck('user_id');
        
        $laporan = LaporanAkhir::findOrFail($id);
        
        if (!$mahasiswaIds->contains($laporan->mahasiswa_id)) {
            abort(403, 'Anda tidak memiliki akses ke laporan ini.');
        }
        
        $laporan->update([
            'status_verifikasi' => 'ditolak',
            'komentar_pembimbing' => $request->komentar
        ]);
        
        // Kirim notifikasi ke mahasiswa
        Notification::create([
            'user_id' => $laporan->mahasiswa_id,
            'tipe' => 'laporan',
            'pesan' => 'Laporan akhir Anda "' . $laporan->judul_laporan . '" ditolak. Alasan: ' . $request->komentar,
            'dibaca' => false
        ]);
        
        return redirect()->back()->with('success', 'Laporan akhir berhasil ditolak.');
    }
}