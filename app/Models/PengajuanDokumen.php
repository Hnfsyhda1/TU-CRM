<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanDokumen extends Model
{
    protected $table = 'tb_pengajuan_dokumen';
    protected $primaryKey = 'id_pengajuan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_pengajuan',
        'id_siswa',
        'id_jenis_dokumen',
        'keperluan',
        'file_syarat',
        'file_hasil',
        'status_pengajuan',
        'catatan_admin',
    ];

    public function pemohon(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_siswa', 'id');
    }

    public function jenisDokumen(): BelongsTo
    {
        return $this->belongsTo(JenisDokumen::class, 'id_jenis_dokumen', 'id_jenis_dokumen');
    }

    public static function generateKode(): string
    {
        $last = self::orderByDesc('id_pengajuan')->first();
        if (! $last) {
            return 'PJU-001';
        }
        $num = (int) substr($last->id_pengajuan, 4);
        return 'PJU-' . str_pad((string) ($num + 1), 3, '0', STR_PAD_LEFT);
    }
}