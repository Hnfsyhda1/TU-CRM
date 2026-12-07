<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TiketCrm extends Model
{
    protected $table = 'tb_tiket_crm';
    protected $primaryKey = 'id_tiket';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_tiket',
        'id_orangtua',
        'id_kategori',
        'subjek_tiket',
        'deskripsi',
        'status_tiket',
    ];

    public function orangTua(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_orangtua', 'id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriLayanan::class, 'id_kategori', 'id_kategori');
    }

    public function balasan(): HasMany
    {
        return $this->hasMany(BalasanTiket::class, 'id_tiket', 'id_tiket')->orderBy('created_at', 'asc');
    }

    public static function generateKode(): string
    {
        $last = self::orderByDesc('id_tiket')->first();
        if (! $last) {
            return 'TKT-001';
        }
        $num = (int) substr($last->id_tiket, 4);
        return 'TKT-' . str_pad((string) ($num + 1), 3, '0', STR_PAD_LEFT);
    }
}