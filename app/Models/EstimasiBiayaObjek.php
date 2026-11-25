<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstimasiBiayaObjek extends Model
{
    protected $table = 'estimasi_biaya_objek';

    protected $fillable = [
        'estimasi_biaya_id',
        'objek_uuid',
        'alas_hak',
        'nomor',
        'pemegang_hak',
        'luas_tanah',
        'luas_bangunan',
        'njop',
        'nilai_transaksi',
        'lokasi',
        'provinsi_id',
        'provinsi_nama',
        'kabupaten_id',
        'kabupaten_nama',
        'kecamatan_id',
        'kecamatan_nama',
        'kelurahan_id',
        'kelurahan_nama',
        'urutan',
    ];

    protected $casts = [
        'luas_tanah' => 'decimal:2',
        'luas_bangunan' => 'decimal:2',
        'njop' => 'decimal:2',
        'nilai_transaksi' => 'decimal:2',
    ];

    public function estimasi(): BelongsTo
    {
        return $this->belongsTo(
            EstimasiBiaya::class,
            'estimasi_biaya_id'
        );
    }
}
