<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'tbBarang';
    protected $primaryKey = 'IdBarang';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['IdBarang', 'NamaBarang', 'Satuan', 'Kategori', 'JumlahStok', 'HargaSatuan'];
    protected $casts = ['HargaSatuan' => 'decimal:2'];

    public function stokMinimum()
    {
        return $this->hasOne(StokMinimum::class, 'IdBarang', 'IdBarang');
    }

    public function detailMasuk()
    {
        return $this->hasMany(DetailBarangMasuk::class, 'IdBarang', 'IdBarang');
    }

    public function detailKeluar()
    {
        return $this->hasMany(DetailBarangKeluar::class, 'IdBarang', 'IdBarang');
    }

    public function isKritis(): bool
    {
        $min = $this->stokMinimum?->StokMinimum ?? 10;
        return $this->JumlahStok <= $min;
    }
}
