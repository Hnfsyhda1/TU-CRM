<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nomor_induk',
        'no_telepon',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function pengajuanDokumen(): HasMany
    {
        return $this->hasMany(PengajuanDokumen::class, 'id_siswa', 'id');
    }

    public function tiketCrm(): HasMany
    {
        return $this->hasMany(TiketCrm::class, 'id_orangtua', 'id');
    }

    public function balasanTiket(): HasMany
    {
        return $this->hasMany(BalasanTiket::class, 'id_pengguna', 'id');
    }
}