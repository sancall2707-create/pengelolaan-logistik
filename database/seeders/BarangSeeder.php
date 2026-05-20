<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $barangs = [
            ['IdBarang' => 'BRG001', 'NamaBarang' => 'Besi Beton D10',              'Satuan' => 'Batang', 'Kategori' => 'Besi & Baja',       'JumlahStok' => 500,  'HargaSatuan' => 85000,   'StokMin' => 50],
            ['IdBarang' => 'BRG002', 'NamaBarang' => 'Besi Beton D12',              'Satuan' => 'Batang', 'Kategori' => 'Besi & Baja',       'JumlahStok' => 400,  'HargaSatuan' => 115000,  'StokMin' => 50],
            ['IdBarang' => 'BRG003', 'NamaBarang' => 'Besi Beton D16',              'Satuan' => 'Batang', 'Kategori' => 'Besi & Baja',       'JumlahStok' => 300,  'HargaSatuan' => 195000,  'StokMin' => 30],
            ['IdBarang' => 'BRG004', 'NamaBarang' => 'Besi Hollow 40x40',           'Satuan' => 'Batang', 'Kategori' => 'Besi & Baja',       'JumlahStok' => 200,  'HargaSatuan' => 135000,  'StokMin' => 20],
            ['IdBarang' => 'BRG005', 'NamaBarang' => 'Semen Portland 50kg',         'Satuan' => 'Sak',    'Kategori' => 'Bahan Bangunan',    'JumlahStok' => 1000, 'HargaSatuan' => 68000,   'StokMin' => 100],
            ['IdBarang' => 'BRG006', 'NamaBarang' => 'Pasir Beton',                 'Satuan' => 'm³',     'Kategori' => 'Bahan Bangunan',    'JumlahStok' => 150,  'HargaSatuan' => 280000,  'StokMin' => 20],
            ['IdBarang' => 'BRG007', 'NamaBarang' => 'Kerikil / Split',             'Satuan' => 'm³',     'Kategori' => 'Bahan Bangunan',    'JumlahStok' => 120,  'HargaSatuan' => 320000,  'StokMin' => 15],
            ['IdBarang' => 'BRG008', 'NamaBarang' => 'Bata Merah',                  'Satuan' => 'Buah',   'Kategori' => 'Bahan Bangunan',    'JumlahStok' => 10000,'HargaSatuan' => 1200,    'StokMin' => 1000],
            ['IdBarang' => 'BRG009', 'NamaBarang' => 'Batako',                      'Satuan' => 'Buah',   'Kategori' => 'Bahan Bangunan',    'JumlahStok' => 5000, 'HargaSatuan' => 4500,    'StokMin' => 500],
            ['IdBarang' => 'BRG010', 'NamaBarang' => 'Kayu Meranti 5x10',           'Satuan' => 'Batang', 'Kategori' => 'Kayu & Material',   'JumlahStok' => 300,  'HargaSatuan' => 95000,   'StokMin' => 30],
            ['IdBarang' => 'BRG011', 'NamaBarang' => 'Triplek 9mm 122x244',         'Satuan' => 'Lembar', 'Kategori' => 'Kayu & Material',   'JumlahStok' => 200,  'HargaSatuan' => 145000,  'StokMin' => 20],
            ['IdBarang' => 'BRG012', 'NamaBarang' => 'Cat Tembok Eksterior 25kg',   'Satuan' => 'Galon',  'Kategori' => 'Cat & Finishing',   'JumlahStok' => 80,   'HargaSatuan' => 485000,  'StokMin' => 10],
            ['IdBarang' => 'BRG013', 'NamaBarang' => 'Cat Tembok Interior 25kg',    'Satuan' => 'Galon',  'Kategori' => 'Cat & Finishing',   'JumlahStok' => 100,  'HargaSatuan' => 425000,  'StokMin' => 10],
            ['IdBarang' => 'BRG014', 'NamaBarang' => 'Pipa PVC 4 Inch',             'Satuan' => 'Batang', 'Kategori' => 'Pipa & Sanitasi',   'JumlahStok' => 150,  'HargaSatuan' => 125000,  'StokMin' => 20],
            ['IdBarang' => 'BRG015', 'NamaBarang' => 'Pipa PVC 3/4 Inch',           'Satuan' => 'Batang', 'Kategori' => 'Pipa & Sanitasi',   'JumlahStok' => 200,  'HargaSatuan' => 45000,   'StokMin' => 20],
            ['IdBarang' => 'BRG016', 'NamaBarang' => 'Kabel NYM 3x2.5mm',           'Satuan' => 'Meter',  'Kategori' => 'Elektrikal',        'JumlahStok' => 2000, 'HargaSatuan' => 22000,   'StokMin' => 200],
            ['IdBarang' => 'BRG017', 'NamaBarang' => 'Kabel NYY 4x10mm',            'Satuan' => 'Meter',  'Kategori' => 'Elektrikal',        'JumlahStok' => 500,  'HargaSatuan' => 85000,   'StokMin' => 50],
            ['IdBarang' => 'BRG018', 'NamaBarang' => 'Keramik 60x60 Polished',      'Satuan' => 'Kotak',  'Kategori' => 'Keramik & Granit',  'JumlahStok' => 500,  'HargaSatuan' => 195000,  'StokMin' => 50],
            ['IdBarang' => 'BRG019', 'NamaBarang' => 'Keramik Dinding 30x60',       'Satuan' => 'Kotak',  'Kategori' => 'Keramik & Granit',  'JumlahStok' => 400,  'HargaSatuan' => 165000,  'StokMin' => 40],
        ];

        foreach ($barangs as $b) {
            DB::table('tbBarang')->insert([
                'IdBarang'    => $b['IdBarang'],
                'NamaBarang'  => $b['NamaBarang'],
                'Satuan'      => $b['Satuan'],
                'Kategori'    => $b['Kategori'],
                'JumlahStok'  => $b['JumlahStok'],
                'HargaSatuan' => $b['HargaSatuan'],
            ]);

            DB::table('tbStokMinimum')->insert([
                'IdBarang'    => $b['IdBarang'],
                'StokMinimum' => $b['StokMin'],
            ]);
        }
    }
}
