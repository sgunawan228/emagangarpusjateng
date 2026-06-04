<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::where('mahasiswa_id', Auth::id())
            ->orderBy('tanggal', 'desc')
            ->get();

        $todayAbsensi = Absensi::where('mahasiswa_id', Auth::id())
            ->whereDate('tanggal', today())
            ->first();

        return view('mahasiswa.absensi.index', compact('absensis', 'todayAbsensi'));
    }

    public function absenMasuk(Request $request)
    {
        $now = now();
        $today = today();

        if ($now->isWeekend()) {
            return back()->with('error', 'Absensi tidak dapat dilakukan pada hari Sabtu dan Minggu.');
        }

        $existing = Absensi::where('mahasiswa_id', Auth::id())
            ->whereDate('tanggal', $today)
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah absen hari ini.');
        }

        $batasWaktu = $now->copy()->setTime(7, 0);
        $status = $now->gt($batasWaktu) ? 'terlambat' : 'hadir';

        Absensi::create([
            'mahasiswa_id' => Auth::id(),
            'tanggal'      => $today,
            'waktu_masuk'  => $now,
            'lokasi'       => $request->lokasi ?? 'Kantor',
            'status'       => $status,
        ]);

        $message = $status === 'terlambat' ? 'Absen masuk berhasil (Terlambat).' : 'Absen masuk berhasil.';
        return back()->with('success', $message);
    }

    public function absenKeluar(Request $request)
    {
        $now = now();

        if ($now->isWeekend()) {
            return back()->with('error', 'Absensi tidak dapat dilakukan pada hari Sabtu dan Minggu.');
        }

        $minTime = $now->isFriday() ? $now->copy()->setTime(14, 0) : $now->copy()->setTime(15, 30);
        $errorMessage = $now->isFriday() 
            ? 'Absen keluar hanya bisa dilakukan mulai jam 14:00.' 
            : 'Absen keluar hanya bisa dilakukan mulai jam 15:30.';

        if ($now->lt($minTime)) {
            return back()->with('error', $errorMessage);
        }

        $today = today();
        $absensi = Absensi::where('mahasiswa_id', Auth::id())
            ->whereDate('tanggal', $today)
            ->first();

        if (!$absensi) {
            return back()->with('error', 'Anda belum absen masuk hari ini.');
        }

        if (in_array($absensi->status, ['izin', 'sakit', 'alpha'])) {
            return back()->with('error', 'Tidak perlu absen keluar untuk status izin/sakit/alpha.');
        }

        if ($absensi->waktu_keluar) {
            return back()->with('error', 'Anda sudah absen keluar hari ini.');
        }

        $absensi->update(['waktu_keluar' => $now]);

        // Re-evaluasi status berdasarkan durasi
        $requiredMinutes = $now->isFriday() ? 360 : 450;
        $statusAbsensi = $this->getStatusDurasi($absensi->durasi_menit_total, $requiredMinutes, $absensi->durasi_text);

        $absensi->status = $statusAbsensi;
        $absensi->save();

        return back()->with('success', 'Absen keluar berhasil! Durasi kerja Anda: ' . $absensi->durasi_text);
    }

    public function store(Request $request)
    {
        $request->validate([
            'status'     => 'required|in:izin,sakit,alpha',
            'keterangan' => 'nullable|string|max:255'
        ]);

        $now = now();
        $today = today();

        if ($now->isWeekend()) {
            return back()->with('error', 'Absensi tidak dapat dilakukan pada hari Sabtu dan Minggu.');
        }

        $existing = Absensi::where('mahasiswa_id', Auth::id())
            ->whereDate('tanggal', $today)
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah absen hari ini.');
        }

        Absensi::create([
            'mahasiswa_id' => Auth::id(),
            'tanggal'      => $today,
            'status'       => $request->status,
            'keterangan'   => $request->keterangan,
            'lokasi'       => 'Tidak Hadir'
        ]);

        return back()->with('success', 'Status absensi berhasil disimpan.');
    }

    public function getAbsensiWithDuration($mahasiswa_id = null, $tanggal = null)
    {
        $query = Absensi::query();

        if ($mahasiswa_id) {
            $query->where('mahasiswa_id', $mahasiswa_id);
        }

        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        }

        return $query->get();
    }

    public function exportPdf(Request $request)
    {
        $query = Absensi::with('mahasiswa');

        if ($request->mahasiswa_id) {
            $query->where('mahasiswa_id', $request->mahasiswa_id);
        }

        if ($request->tanggal_mulai) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->tanggal_selesai) {
            $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
        }

        $absensis = $query->orderBy('tanggal', 'desc')->get();

        if (!$request->mahasiswa_id) {
            $bulan = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Ags', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];

            $ringkasan = $absensis->groupBy('mahasiswa_id')->map(function ($group) use ($bulan) {
                $mhs = $group->first()->mahasiswa;
                $data = ['nama' => $mhs->name];

                foreach ($bulan as $key => $nama) {
                    $data[$nama] = ['masuk' => 0, 'izin' => 0, 'alpha' => 0];
                }

                foreach ($group->groupBy(fn($item) => $item->tanggal->month) as $bulanIndex => $items) {
                    $bulanNama = $bulan[$bulanIndex];
                    $data[$bulanNama] = [
                        'masuk' => $items->whereIn('status', ['hadir', 'terlambat'])->count(),
                        'izin'  => $items->whereIn('status', ['izin', 'sakit'])->count(),
                        'alpha' => $items->where('status', 'alpha')->count(),
                    ];
                }

                return $data;
            })->values();

            $pdf = Pdf::loadView('admin.absensi.pdf-ringkasan', [
                'ringkasan' => $ringkasan,
                'bulanHeaders' => array_values($bulan)
            ])->setPaper('a4', 'landscape');
        } else {
            $pdf = Pdf::loadView('admin.absensi.pdf', compact('absensis'))
                ->setPaper('a4', 'landscape');
        }

        return $pdf->download('absensi-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Mendapatkan status durasi kerja
     */
    private function getStatusDurasi($durasi, $required, $text)
    {
        if ($durasi < $required) {
            return 'Hadir (Kurang Jam Kerja - ' . $text . ')';
        } elseif ($durasi > $required) {
            return 'Hadir (Lembur - ' . $text . ')';
        }

        return 'Hadir Penuh (' . $text . ')';
    }
}
