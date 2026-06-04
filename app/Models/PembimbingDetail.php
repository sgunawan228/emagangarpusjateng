<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembimbingDetail extends Model
{
    use HasFactory;

    // Nama tabel jika tidak sesuai konvensi Laravel (plural dari nama model)
    protected $table = 'pembimbing_details';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'nip',
        'jabatan',
        'no_hp',
    ];

    // Relasi One-to-One (inverse) dengan User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
