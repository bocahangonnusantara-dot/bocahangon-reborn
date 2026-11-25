<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderPekerjaanObjek extends Model
{
    protected $table = 'order_pekerjaan_objek';

    protected $fillable = [

        // RELASI DENGAN ORDER PEKERJAAN

        'order_pekerjaan_id',


        // IDENTITAS OBJEK

        'objek_uuid',


        // DATA OBJEK

        'alas_hak',
        'nomor',
        'pemegang_hak',
        'luas_tanah',
        'luas_bangunan',
        'njop',
        'nilai_transaksi',


        // LOKASI OBJEK

        'lokasi',

        'provinsi_id',
        'provinsi_nama',

        'kabupaten_id',
        'kabupaten_nama',

        'kecamatan_id',
        'kecamatan_nama',

        'kelurahan_id',
        'kelurahan_nama',


        // URUTAN OBJEK

        'urutan',

    ];

    protected $casts = [
        'order_pekerjaan_id' => 'integer',
        'luas_tanah' => 'decimal:2',
        'luas_bangunan' => 'decimal:2',
        'njop' => 'decimal:2',
        'nilai_transaksi' => 'decimal:2',
        'urutan' => 'integer',
    ];


    // RELASI DENGAN ORDER PEKERJAAN

    public function orderPekerjaan(): BelongsTo
    {
        return $this->belongsTo(
            OrderPekerjaan::class,
            'order_pekerjaan_id'
        );
    }
}