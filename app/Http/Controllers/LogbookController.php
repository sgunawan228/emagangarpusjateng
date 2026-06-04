<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class LogbookController extends Controller
{
    /**
     * Tampilkan daftar logbook milik mahasiswa yang sedang login.
     */
    public function index()
    {
        $logbooks = Logbook::where('mahasiswa_id', Auth::id())
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('mahasiswa.logbooks.index', compact('logbooks'));
    }

    /**
     * Tampilkan form tambah logbook.
     */
    public function create()
    {
        return view('mahasiswa.logbooks.create');
    }

    /**
     * Simpan data logbook baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date|before_or_equal:today',
            'aktivitas' => 'required|string|min:10',
            'bukti_aktivitas' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'tanggal.before_or_equal' => 'Tanggal tidak boleh lebih dari hari ini.',
            'aktivitas.min' => 'Aktivitas minimal 10 karakter.',
        ]);

        // Cek apakah sudah ada logbook di tanggal yang sama
        $existingLogbook = Logbook::where('mahasiswa_id', Auth::id())
            ->whereDate('tanggal', $request->tanggal)
            ->where('status_verifikasi', '!=', 'ditolak')
            ->first();

        if ($existingLogbook) {
            return redirect()->back()->withInput()->with('error', 'Anda sudah mengisi logbook untuk tanggal ini.');
        }

        try {
            $path = null;
            if ($request->hasFile('bukti_aktivitas')) {
                $path = $request->file('bukti_aktivitas')->store('logbook_files', 'public');
            }

            Logbook::create([
                'mahasiswa_id'       => Auth::id(),
                'tanggal'            => $request->tanggal,
                'aktivitas'          => $request->aktivitas,
                'bukti_aktivitas'    => $path,
                'status_verifikasi'  => 'menunggu',
            ]);

            return redirect()->route('logbooks.index')->with('success', 'Logbook berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan logbook. Silakan coba lagi.');
        }
    }

    /**
     * Tampilkan form edit logbook.
     */
    public function edit($id)
    {
        $logbook = Logbook::where('mahasiswa_id', Auth::id())->findOrFail($id);

        return view('mahasiswa.logbooks.edit', compact('logbook'));
    }

    /**
     * Update data logbook.
     */
    public function update(Request $request, $id)
    {
        $logbook = Logbook::where('mahasiswa_id', Auth::id())->findOrFail($id);

        $request->validate([
            'tanggal' => 'required|date|before_or_equal:today',
            'aktivitas' => 'required|string|min:10',
            'bukti_aktivitas' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'tanggal.before_or_equal' => 'Tanggal tidak boleh lebih dari hari ini.',
            'aktivitas.min' => 'Aktivitas minimal 10 karakter.',
        ]);

        // Cek duplikasi tanggal jika tanggal diubah
        if ($logbook->tanggal->format('Y-m-d') !== $request->tanggal) {
            $existingLogbook = Logbook::where('mahasiswa_id', Auth::id())
                ->whereDate('tanggal', $request->tanggal)
                ->where('status_verifikasi', '!=', 'ditolak')
                ->where('id', '!=', $id)
                ->first();

            if ($existingLogbook) {
                return redirect()->back()->withInput()->with('error', 'Anda sudah mengisi logbook untuk tanggal ini.');
            }
        }

        try {
            // Jika ada file baru, simpan dan ganti yang lama
            if ($request->hasFile('bukti_aktivitas')) {
                // Hapus file lama jika ada
                if ($logbook->bukti_aktivitas && Storage::disk('public')->exists($logbook->bukti_aktivitas)) {
                    Storage::disk('public')->delete($logbook->bukti_aktivitas);
                }
                $path = $request->file('bukti_aktivitas')->store('logbook_files', 'public');
                $logbook->bukti_aktivitas = $path;
            }

            $logbook->tanggal = $request->tanggal;
            $logbook->aktivitas = $request->aktivitas;
            $logbook->status_verifikasi = 'menunggu'; // reset status saat di-edit
            $logbook->save();

            return redirect()->route('logbooks.index')->with('success', 'Logbook berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui logbook. Silakan coba lagi.');
        }
    }

    /**
     * Export logbook ke PDF (untuk admin)
     */
    public function exportPdf(Request $request)
    {
        $query = Logbook::with('mahasiswa');
        
        // Filter berdasarkan mahasiswa jika dipilih
        if ($request->mahasiswa_id) {
            $query->where('mahasiswa_id', $request->mahasiswa_id);
        }
        
        // Filter berdasarkan tanggal
        if ($request->tanggal_mulai) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }
        
        if ($request->tanggal_selesai) {
            $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
        }
        
        $logbooks = $query->orderBy('tanggal', 'desc')->get();
        
        $pdf = Pdf::loadView('admin.logbook.pdf', compact('logbooks'));
        
        return $pdf->download('logbook-' . date('Y-m-d') . '.pdf');
    }
}
