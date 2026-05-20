<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailBarangMasuk extends Model
{
    protected $table = 'tbDetailBarangMasuk';
    public $timestamps = false;

    protected $fillable = ['IdStokMasuk', 'IdBarang', 'Jumlah', 'HargaSatuan'];
    protected $casts = ['HargaSatuan' => 'decimal:2'];

    public function barangMasuk()
    {
        return $this->belongsTo(BarangMasuk::class, 'IdStokMasuk', 'IdStokMasuk');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'IdBarang', 'IdBarang');
    }
}
