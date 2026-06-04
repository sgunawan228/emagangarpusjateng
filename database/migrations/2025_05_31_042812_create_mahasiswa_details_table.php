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
        Schema::create('mahasiswa_details', function (Blueprint $table) {
           $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nim', 20)->unique();
            $table->string('jurusan', 100);
            $table->string('universitas', 100);
            $table->string('no_hp', 20);
            $table->text('alamat');
            $table->string('foto_profil')->nullable();
            $table->foreignId('pembimbing_id')->nullable()->constrained('users')->onDelete('set null');
            $table->date('tanggal_mulai_magang')->nullable();
            $table->date('tanggal_selesai_magang')->nullable();
            $table->enum('status_magang', ['belum dimulai', 'berlangsung', 'selesai', 'dibatalkan'])->default('belum dimulai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswa_details');
    }
};
