<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MasterDokumen extends Model
{
    protected $table = 'master_dokumen';

    /* =========================================
       01. FILLABLE
    ========================================= */

    protected $fillable = [
        'nama_dokumen',
        'singkatan',
        'satuan_default',
        'user_id',
    ];

    /* =========================================
       02. RELASI PENGGUNA
    ========================================= */

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

    /* =========================================
       03. RELASI RIWAYAT MASTER DOKUMEN
    ========================================= */

    public function riwayat(): HasMany
    {
        return $this->hasMany(
            MasterDokumenRiwayat::class,
            'master_dokumen_id'
        )
        ->orderByDesc('created_at')
        ->orderByDesc('id');
    }

    /* =========================================
       04. RELASI TANDA TERIMA DOKUMEN
    ========================================= */

    public function tandaTerimaDokumen(): HasMany
    {
        return $this->hasMany(
            TandaTerimaDokumen::class,
            'master_dokumen_id'
        );
    }
}