<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    protected $table = 'tbPengguna';
    protected $primaryKey = 'IdPengguna';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['IdPengguna', 'NamaPengguna', 'Password', 'Role'];
    protected $hidden = ['Password'];

    public function getAuthPassword()
    {
        return $this->Password;
    }
}
