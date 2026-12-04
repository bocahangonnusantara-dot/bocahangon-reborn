<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembukuanHutangPembayaran extends Model
{
    protected $table = 'pembukuan_hutang_pembayaran';


    /* =========================================
       KOLOM YANG DAPAT DIISI
    ========================================= */

    protected $fillable = [
    'hutang_id',
    'request_id',
    'request_hash',
    'tanggal_pembayaran',
    'nominal_pembayaran',
    'nomor_referensi',
    'keterangan',
    'user_id',
];


    /* =========================================
       KONVERSI TIPE DATA
    ========================================= */

    protected $casts = [
        'tanggal_pembayaran' => 'date',
        'nominal_pembayaran' => 'decimal:2',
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