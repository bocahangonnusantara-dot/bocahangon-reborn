<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembukuanTransaksiRiwayat extends Model
{
    protected $table = 'pembukuan_transaksi_riwayat';

    public $timestamps = false;

    protected $fillable = [
        'transaksi_id',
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

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(
            PembukuanTransaksi::class,
            'transaksi_id'
        );
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}