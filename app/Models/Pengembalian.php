<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $fillable = [

        'peminjaman_id',

        'nama_peminjam',

        'email_peminjam',

        'tanggal_pengajuan',

        'tanggal_dikembalikan',

        'kondisi',

        'denda',

        'telat_hari',

        'status',

        'is_read',
    ];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

        public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}
