<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MahasiswaDetail extends Model
{
    use HasFactory;

    // Nama tabel jika tidak sesuai konvensi Laravel (plural dari nama model)
    protected $table = 'mahasiswa_details';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'nim',
        'jurusan',
        'universitas',
        'no_hp',
        'alamat',
        'foto_profil',
        'pembimbing_id',
        'tanggal_mulai_magang',
        'tanggal_selesai_magang',
        'status_magang',
        'status_verifikasi',
        'waktu_pertama_login',
    ];

    // Relasi One-to-One (inverse) dengan User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi Many-to-One dengan User (sebagai Pembimbing)
    public function pembimbing()
    {
        // Parameter kedua adalah foreign key di tabel ini ('pembimbing_id')
        // Parameter ketiga adalah primary key di tabel 'users' ('id')
        return $this->belongsTo(User::class, 'pembimbing_id', 'id');
    }
}
