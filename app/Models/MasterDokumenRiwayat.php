<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MasterDokumenRiwayat extends Model
{
    protected $table = 'master_dokumen_riwayat';

    public $timestamps = false;

    /* =========================================
       01. FILLABLE
    ========================================= */

    protected $fillable = [
        'master_dokumen_id',
        'jenis_aktivitas',
        'data_sebelum',
        'data_sesudah',
        'user_id',
        'nama_pengguna',
        'created_at',
    ];

    /* =========================================
       02. CASTS
    ========================================= */

    protected $casts = [
        'data_sebelum' => 'array',
        'data_sesudah' => 'array',
        'created_at' => 'datetime',
    ];

    /* =========================================
       03. RELASI MASTER DOKUMEN
    ========================================= */

    public function masterDokumen(): BelongsTo
    {
        return $this->belongsTo(
            MasterDokumen::class,
            'master_dokumen_id'
        );
    }

    /* =========================================
       04. RELASI PENGGUNA
    ========================================= */

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}