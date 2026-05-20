<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbPengguna', function (Blueprint $table) {
            $table->string('IdPengguna', 15)->primary();
            $table->string('NamaPengguna', 100);
            $table->string('Password');
            $table->enum('Role', ['admin', 'manager']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbPengguna');
    }
};
