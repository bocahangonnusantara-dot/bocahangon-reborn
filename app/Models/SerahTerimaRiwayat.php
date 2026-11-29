<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SerahTerimaRiwayat extends Model
{
    protected $table = 'serah_terima_riwayat';

    public $timestamps = false;

    protected $fillable = [
        'serah_terima_id',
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


    /*
    |--------------------------------------------------------------------------
    | 01. RELASI SERAH TERIMA
    |--------------------------------------------------------------------------
    */

    public function serahTerima(): BelongsTo
    {
        return $this->belongsTo(
            SerahTerima::class,
            'serah_terima_id'
        )->withTrashed();
    }


    /*
    |--------------------------------------------------------------------------
    | 02. RELASI PENGGUNA
    |--------------------------------------------------------------------------
    */

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}