<?php

namespace App\Console\Commands;

use App\Models\Absensi;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SendAbsensiReminder extends Command
{
    protected $signature = 'absensi:send-reminder {--force : Force send reminder regardless of time}';
    protected $description = 'Send absensi reminder to students who have not checked in by 8 AM';

    public function handle()
    {
        $now = now();
        
        // Hanya jalankan pada hari kerja (Senin-Jumat)
        if ($now->isWeekend()) {
            $this->info('Command tidak berjalan pada akhir pekan');
            return;
        }
        
        // Hanya jalankan setelah jam 8:00 (kecuali force)
        if (!$this->option('force') && $now->hour < 8) {
            $this->info('Command hanya berjalan setelah jam 8:00 AM');
            return;
        }
        
        $today = today();
        $mahasiswaIds = User::role('mahasiswa')->pluck('id');
        $totalMahasiswa = $mahasiswaIds->count();
        $count = 0;
        
        foreach ($mahasiswaIds as $mahasiswaId) {
            // Cek apakah mahasiswa sudah absen hari ini
            $hasAbsen = Absensi::where('mahasiswa_id', $mahasiswaId)
                ->whereDate('tanggal', $today)
                ->exists();
                
            if (!$hasAbsen) {
                // Cek duplikasi notifikasi hari ini
                $existingNotif = Notification::where('user_id', $mahasiswaId)
                    ->where('tipe', 'absensi')
                    ->whereDate('created_at', $today)
                    ->exists();
                    
                if (!$existingNotif) {
                    Notification::create([
                        'user_id' => $mahasiswaId,
                        'tipe' => 'absensi',
                        'pesan' => 'Pengingat: Anda belum melakukan absensi hari ini. Silakan lakukan absensi sekarang juga!',
                        'dibaca' => false
                    ]);
                    $count++;
                }
            }
        }
        
        $message = "Notifikasi pengingat dikirim ke {$count} dari {$totalMahasiswa} mahasiswa.";
        $this->info($message);
        Log::info($message);
    }
}
