<?php

namespace App\Http\Controllers;

use App\Models\LaporanAkhir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanAkhirController extends Controller
{
    // Tampilkan daftar laporan milik mahasiswa yang login
    public function index()
    {
        $laporans = LaporanAkhir::where('mahasiswa_id', Auth::id())->get();
        return view('mahasiswa.laporan_akhir.index', compact('laporans'));
    }

    // Tampilkan form upload laporan baru
    public function create()
    {
        return view('mahasiswa.laporan_akhir.create');
    }

    // Simpan laporan baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'judul_laporan' => 'required|string|max:255',
            'file_laporan' => 'required|mimes:pdf|max:2048',
        ]);

        // Upload file
        $file = $request->file('file_laporan');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('laporan_akhir', $fileName, 'public');

        LaporanAkhir::create([
            'mahasiswa_id' => Auth::id(),
            'judul_laporan' => $request->judul_laporan,
            'file_laporan' => $path,
            'tanggal_upload' => now(),
            'status_verifikasi' => 'menunggu',
            'komentar_pembimbing' => null,
        ]);

        return redirect()->route('laporan-akhir.index')->with('success', 'Laporan berhasil diupload!');
    }

    // Tampilkan form edit laporan
    public function edit($id)
    {
        $laporan = LaporanAkhir::where('mahasiswa_id', Auth::id())->findOrFail($id);
        return view('mahasiswa.laporan_akhir.edit', compact('laporan'));
    }

    // Update laporan
    public function update(Request $request, $id)
    {
        $laporan = LaporanAkhir::where('mahasiswa_id', Auth::id())->findOrFail($id);

        $request->validate([
            'judul_laporan' => 'required|string|max:255',
            'file_laporan' => 'nullable|mimes:pdf|max:2048',
        ]);

        // Jika ada file baru
        if ($request->hasFile('file_laporan')) {
            // Hapus file lama jika ada
            if ($laporan->file_laporan && Storage::disk('public')->exists($laporan->file_laporan)) {
                Storage::disk('public')->delete($laporan->file_laporan);
            }

            // Upload file baru
            $file = $request->file('file_laporan');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('laporan_akhir', $fileName, 'public');

            $laporan->file_laporan = $path;
            $laporan->status_verifikasi = 'menunggu'; // reset status verifikasi saat file diganti
        }

        $laporan->judul_laporan = $request->judul_laporan;
        $laporan->tanggal_upload = now();
        $laporan->save();

        return redirect()->route('laporan-akhir.index')->with('success', 'Laporan berhasil diperbarui!');
    }

    // Hapus laporan
    public function destroy($id)
    {
        $laporan = LaporanAkhir::where('mahasiswa_id', Auth::id())->findOrFail($id);

        // Hapus file di storage jika ada
        if ($laporan->file_laporan && Storage::disk('public')->exists($laporan->file_laporan)) {
            Storage::disk('public')->delete($laporan->file_laporan);
        }

        $laporan->delete();

        return redirect()->route('laporan-akhir.index')->with('success', 'Laporan berhasil dihapus!');
    }
}
