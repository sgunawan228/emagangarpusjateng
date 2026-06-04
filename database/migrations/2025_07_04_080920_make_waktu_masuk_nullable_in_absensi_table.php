<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->time('waktu_masuk')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->time('waktu_masuk')->nullable(false)->change();
        });
    }
};