<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $table = 'users';

    protected $fillable = [
        'id',
        'nama',
        'email',
        'foto',
        'password',
        'kota',
        'alamat',
        'jumlah_telat',
        'status_akun'
    ];

        public function wishlist()
    {
        return $this->belongsToMany(
            Buku::class,
            'wishlist',
            'user_id',
            'buku_id'
        );
    }

}
