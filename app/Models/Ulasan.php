<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $table = 'ulasan';

    protected $fillable = [

        'buku_id',

        'peminjaman_id',

        'user_id',

        'rating',

        'komentar',
    ];

    // RELASI KE BUKU
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    // RELASI KE PEMINJAMAN
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    // RELASI KE USER
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
