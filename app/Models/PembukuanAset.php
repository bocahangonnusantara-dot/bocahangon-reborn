<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PembukuanAset extends Model
{
    use SoftDeletes;

    protected $table = 'pembukuan_aset';

    protected $fillable = [
        'akun_id',
        'kode_aset',
        'nama_aset',
        'kelompok_aset',
        'peruntukan',
        'sumber_perolehan',
        'tanggal_perolehan',
        'tahun_perolehan',
        'nilai_perolehan',
        'nomor_identitas',
        'lokasi',
        'keterangan',
        'status',
        'user_id',
    ];

    protected $casts = [
        'tanggal_perolehan' => 'date',
        'tahun_perolehan' => 'integer',
        'nilai_perolehan' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];


    /* =========================================
       RELASI MASTER AKUN
    ========================================= */

    public function akun(): BelongsTo
    {
        return $this->belongsTo(
            PembukuanAkun::class,
            'akun_id'
        );
    }


    /* =========================================
       RELASI RIWAYAT ASET
    ========================================= */

    public function riwayat(): HasMany
    {
        return $this->hasMany(
            PembukuanAsetRiwayat::class,
            'aset_id'
        )
        ->orderByDesc('created_at')
        ->orderByDesc('id');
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
    /* =========================================
   RELASI PELEPASAN ASET
========================================= */

public function pelepasan(): HasOne
{
    return $this->hasOne(
        PembukuanAsetPelepasan::class,
        'aset_id'
    );
}
}
