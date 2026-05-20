<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbKaryawan', function (Blueprint $table) {
            $table->string('NoKaryawan', 15)->primary();
            $table->string('NamaKaryawan', 100);
            $table->string('Jabatan', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbKaryawan');
    }
};
