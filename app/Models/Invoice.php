<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $table = 'tbInvoice';
    protected $primaryKey = 'NoInvoice';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['NoInvoice', 'NoFaktur', 'TglInvoice', 'StatusInvoice', 'CatatanManager', 'TglDisetujui', 'IdPengguna'];
    protected $casts = ['TglInvoice' => 'date', 'TglDisetujui' => 'datetime'];

    public function barangKeluar()
    {
        return $this->belongsTo(BarangKeluar::class, 'NoFaktur', 'NoFaktur');
    }

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'IdPengguna', 'IdPengguna');
    }

    public function getTotalNilaiAttribute(): float
    {
        return $this->barangKeluar?->details->sum(fn($d) => $d->Jumlah * $d->HargaSatuan) ?? 0;
    }
}
