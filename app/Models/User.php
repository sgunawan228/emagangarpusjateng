<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Definisi relasi untuk detail mahasiswa.
     * Satu user (role mahasiswa) memiliki satu detail mahasiswa.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function mahasiswaDetail()
    {
        return $this->hasOne(MahasiswaDetail::class, 'user_id'); 
    }
    

    /**
     * Definisi relasi untuk detail pembimbing.
     * Satu user (role pembimbing) memiliki satu detail pembimbing.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function pembimbingDetail()
    {
        return $this->hasOne(PembimbingDetail::class);
    }

    /**
     * Definisi relasi untuk Absensi.
     * satu user punya banyak absensi.
     * Sesuaikan 'mahasiswa_id' dengan foreign key di tabel absensi Anda.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'mahasiswa_id');
    }

    /**
     * Definisi relasi untuk Logbook.
     * satu user punya banyak logbook.
     * Sesuaikan 'mahasiswa_id' dengan foreign key di tabel logbook Anda.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function logbooks()
    {
        return $this->hasMany(Logbook::class, 'mahasiswa_id');
    }

    /**
     * Definisi relasi untuk LaporanAkhir.
     * satu user punya satu laporan akhir.
     * Sesuaikan 'mahasiswa_id' dengan foreign key di tabel laporan_akhir Anda.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function laporanAkhir()
    {
        return $this->hasOne(LaporanAkhir::class, 'mahasiswa_id');
    }


    /**
     * Definisi relasi untuk Notifikasi.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Mendapatkan data absensi hari ini untuk user.
     *
     * @return \App\Models\Absensi|null
     */
    public function todayAttendance()
    {
        return $this->absensi()
            ->whereDate('tanggal', now()->toDateString())
            ->first();
    }

    /**
     * Relasi untuk mahasiswa yang dibimbing oleh pembimbing ini.
     */
    public function mahasiswaBimbingan()
    {
        return $this->hasMany(MahasiswaDetail::class, 'pembimbing_id');
    }
}
