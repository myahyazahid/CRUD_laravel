<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * Nama tabel di database (sesuai native: 'user')
     */
    protected $table = 'user';

    /**
     * Kolom yang boleh diisi massal
     */
    protected $fillable = [
        'nama',
        'username',
        'password',
    ];

    /**
     * Kolom yang disembunyikan dari serialisasi
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Tidak ada timestamps (created_at / updated_at)
     * karena tabel 'user' tidak punya kolom tersebut
     */
    public $timestamps = false;
}