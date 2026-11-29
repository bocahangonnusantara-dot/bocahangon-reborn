<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SerahTerima extends Model
{
    use SoftDeletes;

    protected $table = 'serah_terima';

    protected $fillable = [
        'order_pekerjaan_id',
        'request_id',
        'nomor_serah_terima',
        'tanggal_serah_terima',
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
        'tanggal_serah_terima' => 'date',
        'deleted_at' => 'datetime',
    ];


    /*
    |--------------------------------------------------------------------------
    | 01. RELASI ORDER PEKERJAAN
    |--------------------------------------------------------------------------
    */

    public function orderPekerjaan(): BelongsTo
    {
        return $this->belongsTo(
            OrderPekerjaan::class,
            'order_pekerjaan_id'
        )->withTrashed();
    }


    /*
    |--------------------------------------------------------------------------
    | 02. RELASI RINCIAN DOKUMEN
    |--------------------------------------------------------------------------
    */

    public function dokumen(): HasMany
    {
        return $this->hasMany(
            SerahTerimaDokumen::class,
            'serah_terima_id'
        )->orderBy('urutan')
         ->orderBy('id');
    }


    /*
    |--------------------------------------------------------------------------
    | 03. RELASI RIWAYAT
    |--------------------------------------------------------------------------
    */

    public function riwayat(): HasMany
    {
        return $this->hasMany(
            SerahTerimaRiwayat::class,
            'serah_terima_id'
        )->orderByDesc('created_at')
         ->orderByDesc('id');
    }


    /*
    |--------------------------------------------------------------------------
    | 04. RELASI PENGGUNA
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