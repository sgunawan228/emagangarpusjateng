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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            // Foreign key ke tabel users (penerima notifikasi)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('tipe', 50); // Contoh: "absensi", "logbook", "pengumuman"
            $table->text('pesan');
            $table->boolean('dibaca')->default(false); // Status dibaca/belum
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};