<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembukuanPiutang extends Model
{
    protected $table = 'pembukuan_piutang';

    protected $fillable = [

        'nomor_piutang',
        'request_id',
        'request_hash',

        'sumber_pencatatan',
        'sumber_modul',
        'sumber_id',
        'sumber_kunci',

        'akun_id',
        'employee_id',
        'tanggal_piutang',

        'nama_debitur',
        'kontak_debitur',
        'alamat_debitur',

        'uraian',
        'nomor_referensi',
        'tanggal_jatuh_tempo',
        'nominal_piutang',
        'keterangan',

        'user_id',

    ];

    protected $casts = [

        'tanggal_piutang' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'nominal_piutang' => 'decimal:2',
        'sumber_id' => 'integer',

    ];


    /* =========================================
       01. RELASI AKUN PIUTANG
    ========================================= */

    public function employee()
    {
        return $this->belongsTo(Employee::class)->withTrashed();
    }

    public function akun()
    {
        return $this->belongsTo(
            PembukuanAkun::class,
            'akun_id'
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


    /* =========================================
       03. RELASI PENERIMAAN PIUTANG
    ========================================= */

    public function penerimaan()
    {
        return $this->hasMany(
            PembukuanPiutangPenerimaan::class,
            'piutang_id'
        )
            ->orderByDesc('tanggal_penerimaan')
            ->orderByDesc('id');
    }


    /* =========================================
       04. RELASI RIWAYAT AKTIVITAS
    ========================================= */

    public function riwayat()
    {
        return $this->hasMany(
            PembukuanPiutangRiwayat::class,
            'piutang_id'
        )
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }
}