<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class DataPetugas extends Authenticatable
{
    protected $table = 'data_petugas';
    protected $fillable = [
        'nama',
        'email',
        'password',
        'status',
        'foto'
        ];
}
