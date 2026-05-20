<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbInvoice', function (Blueprint $table) {
            $table->string('NoInvoice', 20)->primary();
            $table->string('NoFaktur', 20);
            $table->date('TglInvoice');
            $table->enum('StatusInvoice', ['Draft', 'Diterbitkan', 'Disetujui', 'Ditolak'])->default('Draft');
            $table->text('CatatanManager')->nullable();
            $table->dateTime('TglDisetujui')->nullable();
            $table->string('IdPengguna', 15);
            $table->foreign('NoFaktur')->references('NoFaktur')->on('tbBarangKeluar')->onDelete('cascade');
            $table->foreign('IdPengguna')->references('IdPengguna')->on('tbPengguna');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbInvoice');
    }
};
