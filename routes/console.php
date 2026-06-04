<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Schedule untuk mengirim notifikasi pengingat absensi setiap hari kerja jam 8:00
Schedule::command('absensi:send-reminder')->dailyAt('08:00')->weekdays();

// Schedule untuk generate alpha absensi setiap hari
// Jumat jam 14:45, hari lain jam 16:15
Schedule::command('absensi:generate-alpha')->dailyAt('14:45')->fridays();
Schedule::command('absensi:generate-alpha')->dailyAt('16:15')->weekdays()->skip(function () {
    return now()->isFriday();
});
