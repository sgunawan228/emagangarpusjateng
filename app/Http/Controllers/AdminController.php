<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Absensi;
use App\Models\Logbook;
use App\Models\LaporanAkhir;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalMahasiswa = User::role('mahasiswa')->count();
        $totalPembimbing = User::role('pembimbing')->count();
        $absensiHariIni = Absensi::whereDate('tanggal', Carbon::today())->count();
        $logbookBelumDiverifikasi = Logbook::where('status_verifikasi', 'menunggu')->count();
        
        $recentAbsensi = Absensi::with('mahasiswa')
            ->latest()
            ->take(5)
            ->get();
            
        $recentLogbooks = Logbook::with('mahasiswa')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalMahasiswa',
            'totalPembimbing', 
            'absensiHariIni',
            'logbookBelumDiverifikasi',
            'recentAbsensi',
            'recentLogbooks'
        ));
    }

    public function mahasiswa()
    {
        $mahasiswa = User::role('mahasiswa')->with('mahasiswaDetail')->get();
        return view('admin.mahasiswa.index', compact('mahasiswa'));
    }

    public function pembimbing()
    {
        $pembimbing = User::role('pembimbing')->with('pembimbingDetail')->get();
        return view('admin.pembimbing.index', compact('pembimbing'));
    }

    public function absensi()
    {
        $mahasiswa = User::role('mahasiswa')
            ->with(['mahasiswaDetail', 'absensi' => function($query) {
                $query->latest()->take(1);
            }])
            ->withCount('absensi')
            ->get();
        return view('admin.absensi.index', compact('mahasiswa'));
    }

    public function absensiDetail($userId)
    {
        $mahasiswa = User::role('mahasiswa')->findOrFail($userId);
        $absensi = Absensi::where('mahasiswa_id', $userId)
            ->with('mahasiswa')
            ->latest()
            ->paginate(20);
        return view('admin.absensi.detail', compact('absensi', 'mahasiswa'));
    }

    public function logbook()
    {
        $mahasiswa = User::role('mahasiswa')
            ->with(['mahasiswaDetail', 'logbooks' => function($query) {
                $query->latest()->take(1);
            }])
            ->withCount('logbooks')
            ->get();
        return view('admin.logbook.index', compact('mahasiswa'));
    }

    public function logbookDetail($userId)
    {
        $mahasiswa = User::role('mahasiswa')->findOrFail($userId);
        $logbooks = Logbook::where('mahasiswa_id', $userId)
            ->with('mahasiswa')
            ->latest()
            ->paginate(20);
        return view('admin.logbook.detail', compact('logbooks', 'mahasiswa'));
    }

    public function laporanAkhir()
    {
        $mahasiswa = User::role('mahasiswa')
            ->with(['mahasiswaDetail', 'laporanAkhir'])
            ->get();
        return view('admin.laporan-akhir.index', compact('mahasiswa'));
    }

    public function laporanAkhirDetail($userId)
    {
        $mahasiswa = User::role('mahasiswa')->findOrFail($userId);
        $laporans = LaporanAkhir::where('mahasiswa_id', $userId)
            ->with('mahasiswa')
            ->latest()
            ->get();
        return view('admin.laporan-akhir.detail', compact('laporans', 'mahasiswa'));
    }

    public function showLaporanAkhir($id)
    {
        $laporan = LaporanAkhir::with('mahasiswa')->findOrFail($id);
        return view('admin.laporan-akhir.show', compact('laporan'));
    }

    public function createMahasiswa()
    {
        return view('admin.mahasiswa.create');
    }

    public function storeMahasiswa(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'mahasiswa'  // Set field role manual
        ]);
        
        // Pastikan role mahasiswa diberikan menggunakan Spatie
        $user->assignRole('mahasiswa');
        
        return redirect()->route('admin.mahasiswa')->with('success', 'Mahasiswa berhasil ditambahkan');
    }

    public function deleteMahasiswa($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        
        return redirect()->route('admin.mahasiswa')->with('success', 'Mahasiswa berhasil dihapus');
    }

    public function createPembimbing()
    {
        return view('admin.pembimbing.create');
    }

    public function storePembimbing(Request $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'pembimbing'  // Set field role manual
        ]);
        
        // Pastikan role pembimbing diberikan menggunakan Spatie
        $user->assignRole('pembimbing');
        
        return redirect()->route('admin.pembimbing')->with('success', 'Pembimbing berhasil ditambahkan');
    }

    public function deletePembimbing($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        
        return redirect()->route('admin.pembimbing')->with('success', 'Pembimbing berhasil dihapus');
    }

    public function editPembimbing($id)
    {
        $pembimbing = User::with('pembimbingDetail')->findOrFail($id);
        return view('admin.pembimbing.edit', compact('pembimbing'));
    }

    public function updatePembimbing(Request $request, $id)
    {
        $pembimbing = User::findOrFail($id);
        
        // Update atau create pembimbing detail
        $pembimbing->pembimbingDetail()->updateOrCreate(
            ['user_id' => $pembimbing->id],
            [
                'nip' => $request->nip,
                'jabatan' => $request->jabatan,
                'no_hp' => $request->no_hp ?? '0',
            ]
        );
        
        return redirect()->route('admin.pembimbing')->with('success', 'Data pembimbing berhasil diupdate');
    }

    public function showMahasiswa($id)
    {
        $mahasiswa = User::with('mahasiswaDetail')->findOrFail($id);
        
        if (!$mahasiswa->mahasiswaDetail) {
            return redirect()->back()->with('error', 'Mahasiswa belum melengkapi data profil. Data tidak dapat ditampilkan.');
        }
        
        return view('admin.mahasiswa.show', compact('mahasiswa'));
    }

    public function showPembimbing($id)
    {
        $pembimbing = User::with(['pembimbingDetail', 'mahasiswaBimbingan.user'])->findOrFail($id);
        return view('admin.pembimbing.show', compact('pembimbing'));
    }

    public function editMahasiswa($id)
    {
        $mahasiswa = User::with('mahasiswaDetail')->findOrFail($id);
        $pembimbing = User::role('pembimbing')->get();
        return view('admin.mahasiswa.edit', compact('mahasiswa', 'pembimbing'));
    }

    public function updateMahasiswa(Request $request, $id)
    {
        $mahasiswa = User::findOrFail($id);
        
        // Cek kelengkapan data mahasiswa
        $mahasiswaDetail = $mahasiswa->mahasiswaDetail;
        if (!$mahasiswaDetail || 
            !$mahasiswaDetail->nim || 
            !$mahasiswaDetail->jurusan || 
            !$mahasiswaDetail->universitas || 
            !$mahasiswaDetail->no_hp) {
            return redirect()->back()->with('error', 'Mahasiswa belum melengkapi data profil. Silakan minta mahasiswa untuk melengkapi data terlebih dahulu.');
        }
        
        // Update atau create mahasiswa detail
        $mahasiswa->mahasiswaDetail()->updateOrCreate(
            ['user_id' => $mahasiswa->id],
            [
                'nim' => $request->nim,
                'jurusan' => $request->jurusan,
                'status_magang' => $request->status,
                'pembimbing_id' => $request->pembimbing_id,
                'tanggal_mulai_magang' => $request->tanggal_mulai,
                'tanggal_selesai_magang' => $request->tanggal_selesai,
            ]
        );
        
        return redirect()->route('admin.mahasiswa')->with('success', 'Data mahasiswa berhasil diupdate');
    }
}