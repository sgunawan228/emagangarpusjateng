<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    // Nama tabel jika tidak sesuai konvensi Laravel (plural dari nama model)
    protected $table = 'absensi';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'mahasiswa_id',
        'tanggal',
        'waktu_masuk',
        'waktu_keluar',
        'lokasi',
        'status',
        'keterangan'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'waktu_masuk' => 'datetime',
        'waktu_keluar' => 'datetime',
    ];

    // Accessor untuk durasi_jam
    public function getDurasiJamAttribute()
    {
        if ($this->waktu_masuk && $this->waktu_keluar) {
            $totalMenit = abs($this->waktu_masuk->diffInMinutes($this->waktu_keluar));
            return intval($totalMenit / 60);
        }
        return 0;
    }

    // Accessor untuk durasi_menit
    public function getDurasiMenitAttribute()
    {
        if ($this->waktu_masuk && $this->waktu_keluar) {
            $totalMenit = abs($this->waktu_masuk->diffInMinutes($this->waktu_keluar));
            return $totalMenit % 60;
        }
        return 0;
    }

    // Accessor untuk durasi_menit_total
    public function getDurasiMenitTotalAttribute()
    {
        if ($this->waktu_masuk && $this->waktu_keluar) {
            return abs($this->waktu_masuk->diffInMinutes($this->waktu_keluar));
        }
        return 0;
    }

    // Accessor untuk durasi_text
    public function getDurasiTextAttribute()
    {
        $jam = $this->durasi_jam;
        $menit = $this->durasi_menit;
        return $jam . ' jam ' . $menit . ' menit';
    }

    // Relasi Many-to-One dengan User (sebagai Mahasiswa)
    public function mahasiswa()
    {
        // Parameter kedua adalah foreign key di tabel ini ('mahasiswa_id')
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }
}