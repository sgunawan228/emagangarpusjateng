<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MahasiswaDetail;
use Illuminate\Http\Request;

class VerifikasiAkunController extends Controller
{
    // Tampilkan daftar mahasiswa yang status verifikasinya belum diterima
    public function index()
    {
        $mahasiswa = User::where('role', 'mahasiswa')
                         ->with('mahasiswaDetail')
                         ->whereHas('mahasiswaDetail', function($query) {
                             $query->whereNot('status_verifikasi', 'diterima');
                         })
                         ->get();

        return view('admin.verifikasi-akun', compact('mahasiswa'));
    }

    // Update status verifikasi
    public function update(Request $request, $id)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:pending,diterima,ditolak',
        ]);

        $user = User::findOrFail($id);
        $mahasiswaDetail = MahasiswaDetail::where('user_id', $id)->firstOrFail();
        $mahasiswaDetail->status_verifikasi = $request->status_verifikasi;
        $mahasiswaDetail->save();

        return redirect()->route('admin.verifikasi.index')->with('success', 'Status verifikasi berhasil diperbarui.');
    }

    // Hapus akun mahasiswa
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $mahasiswaDetail = MahasiswaDetail::where('user_id', $id)->firstOrFail();

        $mahasiswaDetail->delete(); // Hapus MahasiswaDetail
        $user->delete(); // Hapus User

        return redirect()->route('admin.verifikasi.index')->with('success', 'Akun mahasiswa berhasil dihapus.');
    }
}
