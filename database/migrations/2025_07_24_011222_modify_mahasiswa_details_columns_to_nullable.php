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
        Schema::table('mahasiswa_details', function (Blueprint $table) {
            $table->string('jurusan', 100)->nullable()->change();
            $table->string('universitas', 100)->nullable()->change();
            $table->string('no_hp', 20)->nullable()->change();
            $table->text('alamat')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mahasiswa_details', function (Blueprint $table) {
            $table->string('jurusan', 100)->nullable(false)->change();
            $table->string('universitas', 100)->nullable(false)->change();
            $table->string('no_hp', 20)->nullable(false)->change();
            $table->text('alamat')->nullable(false)->change();
        });
    }
};
