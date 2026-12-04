<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PembukuanAkun extends Model
{
    protected $table = 'pembukuan_akun';


    /* =========================================
       KOLOM YANG DAPAT DIISI
    ========================================= */

    protected $fillable = [
        'parent_id',
        'kode_akun',
        'nama_akun',
        'kelompok_akun',
        'jenis_akun',
        'saldo_normal',
        'is_posting',
        'keterangan',
        'is_active',
        'user_id',
    ];


    /* =========================================
       KONVERSI TIPE DATA
    ========================================= */

    protected $casts = [
        'is_posting' => 'boolean',
        'is_active' => 'boolean',
    ];


    /* =========================================
       RELASI AKUN INDUK
    ========================================= */

    public function induk(): BelongsTo
    {
        return $this->belongsTo(
            self::class,
            'parent_id'
        );
    }


    /* =========================================
       RELASI SUB AKUN
    ========================================= */

    public function anak(): HasMany
    {
        return $this->hasMany(
            self::class,
            'parent_id'
        )->orderBy('kode_akun');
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
       RELASI DATA ASET
    ========================================= */

    public function aset(): HasMany
    {
        return $this->hasMany(
            PembukuanAset::class,
            'akun_id'
        )->orderBy('kode_aset');
    }


    /* =========================================
       RIWAYAT AKTIVITAS MASTER AKUN
    ========================================= */

    public function riwayat(): HasMany
    {
        return $this->hasMany(
            PembukuanAkunRiwayat::class,
            'akun_id'
        )
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }
        /* =========================================
       RELASI DATA HUTANG
    ========================================= */

    public function hutang(): HasMany
    {
        return $this->hasMany(
            PembukuanHutang::class,
            'akun_id'
        )
            ->orderByDesc('tanggal_hutang')
            ->orderByDesc('id');
    }
}
