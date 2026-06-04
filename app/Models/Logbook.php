<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logbook extends Model
{
    use HasFactory;

    // Nama tabel jika tidak sesuai konvensi Laravel (plural dari nama model)
    protected $table = 'logbooks';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'mahasiswa_id',
        'tanggal',
        'aktivitas',
        'bukti_aktivitas',
        'status_verifikasi',
        'komentar_pembimbing',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal' => 'date',
    ];

    // Relasi Many-to-One dengan User (sebagai Mahasiswa)
    public function mahasiswa()
    {
        // Parameter kedua adalah foreign key di tabel ini ('mahasiswa_id')
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }
}