<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TandaTerimaRiwayat extends Model
{
    protected $table = 'tanda_terima_riwayat';

    public $timestamps = false;

    protected $fillable = [
        'tanda_terima_id',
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


    // RELASI DENGAN TANDA TERIMA

    public function tandaTerima(): BelongsTo
    {
        return $this->belongsTo(
            TandaTerima::class,
            'tanda_terima_id'
        )->withTrashed();
    }


    // RELASI DENGAN PENGGUNA

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}