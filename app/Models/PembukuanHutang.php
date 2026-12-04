<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PembukuanHutang extends Model
{
    protected $table = 'pembukuan_hutang';


    /* =========================================
       KOLOM YANG DAPAT DIISI
    ========================================= */

    protected $fillable = [
    'nomor_hutang',
    'request_id',
    'request_hash',
    'sumber_pencatatan',
    'sumber_modul',
    'sumber_id',
    'sumber_kunci',
    'akun_id',
    'tanggal_hutang',
    'nama_kreditur',
    'kontak_kreditur',
    'alamat_kreditur',
    'uraian',
    'nomor_referensi',
    'tanggal_jatuh_tempo',
    'nominal_hutang',
    'keterangan',
    'user_id',
];


    /* =========================================
       KONVERSI TIPE DATA
    ========================================= */

    protected $casts = [
        'tanggal_hutang' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'nominal_hutang' => 'decimal:2',
        'sumber_id' => 'integer',
    ];


    /* =========================================
       RELASI MASTER AKUN HUTANG
    ========================================= */

    public function akun(): BelongsTo
    {
        return $this->belongsTo(
            PembukuanAkun::class,
            'akun_id'
        );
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
       RELASI PEMBAYARAN HUTANG
    ========================================= */

    public function pembayaran(): HasMany
    {
        return $this->hasMany(
            PembukuanHutangPembayaran::class,
            'hutang_id'
        )
            ->orderByDesc('tanggal_pembayaran')
            ->orderByDesc('id');
    }


    /* =========================================
       RELASI RIWAYAT AKTIVITAS
    ========================================= */

    public function riwayat(): HasMany
    {
        return $this->hasMany(
            PembukuanHutangRiwayat::class,
            'hutang_id'
        )
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }
}