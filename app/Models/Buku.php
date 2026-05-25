<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = [
        'id',
        'judul',
        'penulis',
        'penerbit',
        'tahun',
        'stok_awal',
        'stok_tersedia',
        'cover',
        'deskripsi',
        'status',
    ];

        public function kategori()
    {
        return $this->belongsToMany(Kategori::class, 'kategoribuku_relasi');
    }

        public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }

        public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function ulasan()
    {
        return $this->hasMany(Ulasan::class);
    }

        public function wishlist()
    {
        return $this->belongsToMany(
            User::class,
            'wishlist',
            'buku_id',
            'user_id'
        );
    }

}

