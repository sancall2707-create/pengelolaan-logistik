<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokMinimum extends Model
{
    protected $table = 'tbStokMinimum';
    protected $primaryKey = 'IdBarang';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['IdBarang', 'StokMinimum'];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'IdBarang', 'IdBarang');
    }
}
