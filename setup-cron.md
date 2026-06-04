# Setup Notifikasi Otomatis

## 1. Menggunakan Windows Task Scheduler (Untuk Windows/XAMPP)

1. Buka Task Scheduler
2. Klik "Create Basic Task"
3. Name: "Laravel Absensi Reminder"
4. Trigger: Daily, jam 08:00
5. Action: Start a program
6. Program: `C:\xampp\php\php.exe`
7. Arguments: `artisan absensi:send-reminder`
8. Start in: `C:\xampp\htdocs\E-Magang`

## 2. Menggunakan Cron Job (Untuk Linux/Production)

```bash
# Edit crontab
crontab -e

# Tambahkan baris ini (jalan setiap hari jam 8:00, Senin-Jumat)
0 8 * * 1-5 cd /path/to/E-Magang && php artisan absensi:send-reminder

# Atau untuk Laravel Scheduler (lebih direkomendasikan)
* * * * * cd /path/to/E-Magang && php artisan schedule:run >> /dev/null 2>&1
```

## 3. Testing

```bash
# Test manual
php artisan absensi:send-reminder

# Test scheduler
php artisan schedule:run
```

## 4. Verifikasi

- Cek tabel notifications di database
- Cek log Laravel di storage/logs/
- Login sebagai mahasiswa untuk melihat notifikasi