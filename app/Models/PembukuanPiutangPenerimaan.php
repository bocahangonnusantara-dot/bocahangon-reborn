<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembukuanPiutangPenerimaan extends Model
{
    protected $table = 'pembukuan_piutang_penerimaan';

    protected $fillable = [

        'piutang_id',

        'request_id',
        'request_hash',

        'tanggal_penerimaan',
        'nominal_penerimaan',
        'nomor_referensi',
        'keterangan',

        'user_id',

    ];

    protected $casts = [

        'tanggal_penerimaan' => 'date',
        'nominal_penerimaan' => 'decimal:2',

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