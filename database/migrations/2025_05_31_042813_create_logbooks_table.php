<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('logbooks', function (Blueprint $table) {
            $table->id();
            // Foreign key ke tabel users (mahasiswa)
            $table->foreignId('mahasiswa_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal');
            $table->text('aktivitas');
            $table->string('bukti_aktivitas')->nullable(); // Path ke file bukti (foto/dokumen)
            $table->enum('status_verifikasi', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->text('komentar_pembimbing')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logbooks');
    }
};