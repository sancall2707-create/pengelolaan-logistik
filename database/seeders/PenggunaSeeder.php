<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tbPengguna')->insert([
            [
                'IdPengguna' => 'ADM001',
                'NamaPengguna' => 'Administrator',
                'Password' => Hash::make('admin123'),
                'Role' => 'admin',
            ],
            [
                'IdPengguna' => 'MGR001',
                'NamaPengguna' => 'Manager Logistik',
                'Password' => Hash::make('manager123'),
                'Role' => 'manager',
            ],
        ]);
    }
}
