<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KwitansiRiwayat extends Model
{
    // =========================================
    // 01. NAMA TABEL
    // =========================================

    protected $table = 'kwitansi_riwayat';

    // =========================================
    // 02. PENGATURAN TIMESTAMP
    // =========================================

    public $timestamps = true;

    const UPDATED_AT = null;

    // =========================================
    // 03. KOLOM YANG DAPAT DIISI
    // =========================================

    protected $fillable = [
        'kwitansi_id',
        'jenis_aktivitas',
        'data_sebelum',
        'data_sesudah',
        'alasan',
        'user_id',
        'nama_pengguna',
    ];

    // =========================================
    // 04. CASTING DATA
    // =========================================

    protected $casts = [
        'data_sebelum' => 'array',
        'data_sesudah' => 'array',
        'created_at' => 'datetime',
    ];

    // =========================================
    // 05. RELASI KWITANSI
    // =========================================

    public function kwitansi()
    {
        return $this->belongsTo(
            Kwitansi::class,
            'kwitansi_id'
        )->withTrashed();
    }

    // =========================================
    // 06. RELASI PENGGUNA
    // =========================================

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}