<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbBarangMasuk', function (Blueprint $table) {
            $table->string('IdStokMasuk', 20)->primary();
            $table->date('TglMasuk');
            $table->string('NoKaryawan', 15);
            $table->text('Keterangan')->nullable();
            $table->string('IdPengguna', 15);
            $table->timestamps();
            $table->foreign('NoKaryawan')->references('NoKaryawan')->on('tbKaryawan');
            $table->foreign('IdPengguna')->references('IdPengguna')->on('tbPengguna');
        });

        Schema::create('tbDetailBarangMasuk', function (Blueprint $table) {
            $table->id();
            $table->string('IdStokMasuk', 20);
            $table->string('IdBarang', 15);
            $table->integer('Jumlah');
            $table->decimal('HargaSatuan', 15, 2)->default(0);
            $table->foreign('IdStokMasuk')->references('IdStokMasuk')->on('tbBarangMasuk')->onDelete('cascade');
            $table->foreign('IdBarang')->references('IdBarang')->on('tbBarang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbDetailBarangMasuk');
        Schema::dropIfExists('tbBarangMasuk');
    }
};
