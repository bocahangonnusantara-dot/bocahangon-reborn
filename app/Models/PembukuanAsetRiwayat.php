<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembukuanAsetRiwayat extends Model
{
    protected $table = 'pembukuan_aset_riwayat';

    public $timestamps = false;

    protected $fillable = [
        'aset_id',
        'jenis_aktivitas',
        'data_sebelum',
        'data_sesudah',
        'alasan',
        'user_id',
        'nama_pengguna',
        'created_at',
    ];

    protected $casts = [
        'data_sebelum' => 'array',
        'data_sesudah' => 'array',
        'created_at' => 'datetime',
    ];


    /* =========================================
       RELASI ASET
    ========================================= */

    public function aset(): BelongsTo
    {
        return $this->belongsTo(
            PembukuanAset::class,
            'aset_id'
        )->withTrashed();
    }


    /* =========================================
       RELASI PENGGUNA
    ========================================= */

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}
