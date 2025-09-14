<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Pembeli extends Authenticatable
{
    protected $guard = 'pembeli';

    use HasApiTokens, HasFactory, Notifiable;

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public $incrementing = false;
    protected $keyType = 'string';
    protected $table = 'pembeli';
    protected $primaryKey = 'ktp';

    protected $fillable = ['ktp', 'nama', 'alamat', 'telp', 'email', 'password'];
}
