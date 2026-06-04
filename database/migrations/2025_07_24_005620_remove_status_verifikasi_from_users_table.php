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
    // Pastikan nama tabelnya sesuai, jika 'users' biarkan 'users'
    if (Schema::hasColumn('users', 'status_verifikasi')) {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status_verifikasi');
        });
    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('status_verifikasi', ['pending', 'diterima', 'ditolak'])->default('pending')->after('role');
        });
    }
};
