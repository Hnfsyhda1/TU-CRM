<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BalasanTiket extends Model
{
    protected $table = 'tb_balasan_tiket';
    protected $primaryKey = 'id_balasan';
    protected $fillable = ['id_tiket', 'id_pengguna', 'isi_balasan'];

    public function tiket(): BelongsTo
    {
        return $this->belongsTo(TiketCrm::class, 'id_tiket', 'id_tiket');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna', 'id');
    }
}