<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $table = 'tbBarangMasuk';
    protected $primaryKey = 'IdStokMasuk';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['IdStokMasuk', 'TglMasuk', 'NoKaryawan', 'Keterangan', 'IdPengguna'];
    protected $casts = ['TglMasuk' => 'date'];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'NoKaryawan', 'NoKaryawan');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'IdPengguna', 'IdPengguna');
    }

    public function details()
    {
        return $this->hasMany(DetailBarangMasuk::class, 'IdStokMasuk', 'IdStokMasuk');
    }
}
