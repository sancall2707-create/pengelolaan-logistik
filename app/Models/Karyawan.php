<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'tbKaryawan';
    protected $primaryKey = 'NoKaryawan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['NoKaryawan', 'NamaKaryawan', 'Jabatan'];

    public function barangMasuk()
    {
        return $this->hasMany(BarangMasuk::class, 'NoKaryawan', 'NoKaryawan');
    }

    public function barangKeluar()
    {
        return $this->hasMany(BarangKeluar::class, 'NoKaryawan', 'NoKaryawan');
    }
}
