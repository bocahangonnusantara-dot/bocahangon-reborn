<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TandaTerima extends Model
{
    use SoftDeletes;

    protected $table = 'tanda_terima';

    protected $fillable = [
    'order_pekerjaan_id',
    'request_id',
    'nomor_tanda_terima',
    'tanggal_tanda_terima',
    'sumber_klien',
    'jenis_klien',
    'klien_id',
    'nama_klien',
    'kontak_klien',
    'alamat_klien',
    'diserahkan_oleh',
    'diterima_oleh',
    'keterangan',
    'user_id',
];

    protected $casts = [
        'tanggal_tanda_terima' => 'date',
        'deleted_at' => 'datetime',
    ];


    // RELASI DENGAN ORDER PEKERJAAN

    public function orderPekerjaan(): BelongsTo
    {
        return $this->belongsTo(
            OrderPekerjaan::class,
            'order_pekerjaan_id'
        )->withTrashed();
    }


    // RELASI DENGAN RINCIAN DOKUMEN

    public function dokumen(): HasMany
    {
        return $this->hasMany(
            TandaTerimaDokumen::class,
            'tanda_terima_id'
        )->orderBy('urutan')
         ->orderBy('id');
    }


    // RELASI DENGAN RIWAYAT

    public function riwayat(): HasMany
    {
        return $this->hasMany(
            TandaTerimaRiwayat::class,
            'tanda_terima_id'
        )->orderByDesc('created_at')
         ->orderByDesc('id');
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