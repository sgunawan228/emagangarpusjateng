<?php

namespace App\Console\Commands;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class GenerateAlphaAbsensi extends Command
{
    protected $signature = 'absensi:generate-alpha {--force : Force generate alpha regardless of time}';
    protected $description = 'Generate alpha status for students who did not attend';

    public function handle()
    {
        $today = today();
        $now = now();
        $cutoffTime = $today->isFriday() ? $today->copy()->setTime(14, 30) : $today->copy()->setTime(15, 30);
        
        // Skip weekend
        if ($today->isWeekend()) {
            $this->info('Skipping weekend.');
            return;
        }
        
        if (!$this->option('force') && $now->lt($cutoffTime)) {
            $this->info('Belum waktunya generate alpha. Waktu cut-off: ' . $cutoffTime->format('H:i'));
            return;
        }

        $mahasiswaIds = User::role('mahasiswa')->pluck('id');
        $count = 0;
        $processed = [];

        foreach ($mahasiswaIds as $mahasiswaId) {
            $existing = Absensi::where('mahasiswa_id', $mahasiswaId)
                ->whereDate('tanggal', $today)
                ->first();

            if (!$existing) {
                try {
                    Absensi::create([
                        'mahasiswa_id' => $mahasiswaId,
                        'tanggal' => $today,
                        'status' => 'alpha',
                        'lokasi' => 'Tidak Hadir'
                    ]);
                    $count++;
                    $processed[] = $mahasiswaId;
                } catch (\Exception $e) {
                    Log::error('Failed to create alpha record for mahasiswa_id: ' . $mahasiswaId . ' - ' . $e->getMessage());
                }
            }
        }

        $message = "Generated {$count} alpha records for " . $today->format('Y-m-d');
        $this->info($message);
        Log::info($message . ' - Processed IDs: ' . implode(', ', $processed));
        
        return $count;
    }
}
