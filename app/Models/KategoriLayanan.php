<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriLayanan extends Model
{
    protected $table = 'tb_kategori_layanan';
    protected $primaryKey = 'id_kategori';
    protected $fillable = ['nama_kategori', 'deskripsi'];

    public function tiketCrm(): HasMany
    {
        return $this->hasMany(TiketCrm::class, 'id_kategori', 'id_kategori');
    }
}