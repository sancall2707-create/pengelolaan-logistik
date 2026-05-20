<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailBarangKeluar extends Model
{
    protected $table = 'tbDetailBarangKeluar';
    public $timestamps = false;

    protected $fillable = ['NoFaktur', 'IdBarang', 'Jumlah', 'HargaSatuan'];
    protected $casts = ['HargaSatuan' => 'decimal:2'];

    public function barangKeluar()
    {
        return $this->belongsTo(BarangKeluar::class, 'NoFaktur', 'NoFaktur');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'IdBarang', 'IdBarang');
    }
}
