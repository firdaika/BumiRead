<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'buku_id',
        'nama_peminjam',
        'email_peminjam',
        'durasi',
        'tanggal_pengajuan',
        'tanggal_pinjam',
        'tanggal_kembali',
        'batas_ambil',
        'status',
        'is_read',
        ];

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

        public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class);
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class);
    }
}
