<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembukuanPiutangRiwayat extends Model
{
    protected $table = 'pembukuan_piutang_riwayat';

    public $timestamps = false;

    protected $fillable = [

        'piutang_id',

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
       01. RELASI DATA PIUTANG
    ========================================= */

    public function piutang()
    {
        return $this->belongsTo(
            PembukuanPiutang::class,
            'piutang_id'
        );
    }


    /* =========================================
       02. RELASI PENGGUNA
    ========================================= */

    public function pengguna()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}