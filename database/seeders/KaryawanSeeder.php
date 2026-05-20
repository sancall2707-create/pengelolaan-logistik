<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        DB::table('tbKaryawan')->insert([
            ['NoKaryawan' => 'KRY001', 'NamaKaryawan' => 'Budi Santoso',     'Jabatan' => 'Kepala Gudang',        'created_at' => $now, 'updated_at' => $now],
            ['NoKaryawan' => 'KRY002', 'NamaKaryawan' => 'Agus Prasetyo',    'Jabatan' => 'Staff Logistik',       'created_at' => $now, 'updated_at' => $now],
            ['NoKaryawan' => 'KRY003', 'NamaKaryawan' => 'Siti Rahayu',      'Jabatan' => 'Staff Logistik',       'created_at' => $now, 'updated_at' => $now],
            ['NoKaryawan' => 'KRY004', 'NamaKaryawan' => 'Dian Pertiwi',     'Jabatan' => 'Administrasi',         'created_at' => $now, 'updated_at' => $now],
            ['NoKaryawan' => 'KRY005', 'NamaKaryawan' => 'Rizky Firmansyah', 'Jabatan' => 'Supervisor Lapangan',  'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
