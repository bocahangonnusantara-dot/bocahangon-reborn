<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembukuanAkunRiwayat extends Model
{
    protected $table = 'pembukuan_akun_riwayat';

    public $timestamps = false;


    // KOLOM YANG DAPAT DIISI

    protected $fillable = [

        'akun_id',

        'jenis_aktivitas',

        'data_sebelum',

        'data_sesudah',

        'alasan',

        'user_id',

        'nama_pengguna',

        'created_at',

    ];


    // KONVERSI TIPE DATA

    protected $casts = [

        'data_sebelum' => 'array',

        'data_sesudah' => 'array',

        'created_at' => 'datetime',

    ];


    // RELASI MASTER AKUN

    public function akun(): BelongsTo
    {
        return $this->belongsTo(
            PembukuanAkun::class,
            'akun_id'
        );
    }


    // RELASI PENGGUNA

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}
