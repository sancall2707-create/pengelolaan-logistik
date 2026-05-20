<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    protected $table = 'tbBarangKeluar';
    protected $primaryKey = 'NoFaktur';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['NoFaktur', 'TglKeluar', 'NoKaryawan', 'FileMemo', 'Keterangan', 'IdPengguna'];
    protected $casts = ['TglKeluar' => 'date'];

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
        return $this->hasMany(DetailBarangKeluar::class, 'NoFaktur', 'NoFaktur');
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class, 'NoFaktur', 'NoFaktur');
    }
}
