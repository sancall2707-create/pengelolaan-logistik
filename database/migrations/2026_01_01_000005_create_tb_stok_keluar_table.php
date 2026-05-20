<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbBarangKeluar', function (Blueprint $table) {
            $table->string('NoFaktur', 20)->primary();
            $table->date('TglKeluar');
            $table->string('NoKaryawan', 15);
            $table->string('FileMemo')->nullable();
            $table->text('Keterangan')->nullable();
            $table->string('IdPengguna', 15);
            $table->timestamps();
            $table->foreign('NoKaryawan')->references('NoKaryawan')->on('tbKaryawan');
            $table->foreign('IdPengguna')->references('IdPengguna')->on('tbPengguna');
        });

        Schema::create('tbDetailBarangKeluar', function (Blueprint $table) {
            $table->id();
            $table->string('NoFaktur', 20);
            $table->string('IdBarang', 15);
            $table->integer('Jumlah');
            $table->decimal('HargaSatuan', 15, 2)->default(0);
            $table->foreign('NoFaktur')->references('NoFaktur')->on('tbBarangKeluar')->onDelete('cascade');
            $table->foreign('IdBarang')->references('IdBarang')->on('tbBarang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbDetailBarangKeluar');
        Schema::dropIfExists('tbBarangKeluar');
    }
};
