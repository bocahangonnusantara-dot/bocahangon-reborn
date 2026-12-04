<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PembukuanTransaksi extends Model
{
    protected $table = 'pembukuan_transaksi';

    protected $fillable = [
        'nomor_transaksi',
        'request_id',
        'request_hash',
        'jenis_transaksi',
        'sumber_pencatatan',
        'sumber_modul',
        'sumber_id',
        'sumber_kunci',
        'tanggal_transaksi',
        'nama_pihak',
        'uraian',
        'nomor_referensi',
        'total_nominal',
        'keterangan',
        'status',
        'transaksi_asal_id',
        'user_id',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
        'total_nominal' => 'decimal:2',
        'sumber_id' => 'integer',
        'transaksi_asal_id' => 'integer',
    ];

    public function jurnal(): HasMany
    {
        return $this->hasMany(
            PembukuanJurnal::class,
            'transaksi_id'
        )->orderBy('urutan');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(
            PembukuanTransaksiRiwayat::class,
            'transaksi_id'
        )->orderByDesc('created_at')
         ->orderByDesc('id');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function transaksiAsal(): BelongsTo
    {
        return $this->belongsTo(
            self::class,
            'transaksi_asal_id'
        );
    }

    public function transaksiPembalik(): HasMany
    {
        return $this->hasMany(
            self::class,
            'transaksi_asal_id'
        );
    }
}