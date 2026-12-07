<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisDokumen extends Model
{
    protected $table = 'tb_jenis_dokumen';
    protected $primaryKey = 'id_jenis_dokumen';
    protected $fillable = ['nama_dokumen', 'syarat'];

    public function pengajuanDokumen(): HasMany
    {
        return $this->hasMany(PengajuanDokumen::class, 'id_jenis_dokumen', 'id_jenis_dokumen');
    }
}