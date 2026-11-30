<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembukuanAsetPelepasan extends Model
{
    protected $table = 'pembukuan_aset_pelepasan';


    protected $fillable = [

        'aset_id',
        'tanggal_pelepasan',
        'jenis_pelepasan',
        'nilai_penjualan',
        'nama_penerima',
        'alasan',
        'user_id',
        'nama_pengguna',

    ];


    protected $casts = [

        'tanggal_pelepasan' => 'date',
        'nilai_penjualan' => 'decimal:2',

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