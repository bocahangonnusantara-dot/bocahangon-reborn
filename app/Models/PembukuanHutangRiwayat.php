<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembukuanHutangRiwayat extends Model
{
    protected $table = 'pembukuan_hutang_riwayat';

    public $timestamps = false;


    /* =========================================
       KOLOM YANG DAPAT DIISI
    ========================================= */

    protected $fillable = [
        'hutang_id',
        'jenis_aktivitas',
        'data_sebelum',
        'data_sesudah',
        'alasan',
        'user_id',
        'nama_pengguna',
        'created_at',
    ];


    /* =========================================
       KONVERSI TIPE DATA
    ========================================= */

    protected $casts = [
        'data_sebelum' => 'array',
        'data_sesudah' => 'array',
        'created_at' => 'datetime',
    ];


    /* =========================================
       RELASI DATA HUTANG
    ========================================= */

    public function hutang(): BelongsTo
    {
        return $this->belongsTo(
            PembukuanHutang::class,
            'hutang_id'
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
}