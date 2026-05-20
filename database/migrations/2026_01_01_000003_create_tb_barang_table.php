<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbBarang', function (Blueprint $table) {
            $table->string('IdBarang', 15)->primary();
            $table->string('NamaBarang', 150);
            $table->string('Satuan', 30);
            $table->string('Kategori', 100)->nullable();
            $table->integer('JumlahStok')->default(0);
            $table->decimal('HargaSatuan', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('tbStokMinimum', function (Blueprint $table) {
            $table->string('IdBarang', 15)->primary();
            $table->integer('StokMinimum')->default(10);
            $table->foreign('IdBarang')->references('IdBarang')->on('tbBarang')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbStokMinimum');
        Schema::dropIfExists('tbBarang');
    }
};
