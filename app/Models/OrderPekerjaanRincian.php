<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderPekerjaanRincian extends Model
{
    protected $table = 'order_pekerjaan_rincian';

    protected $fillable = [

        // RELASI DENGAN ORDER PEKERJAAN

        'order_pekerjaan_id',


        // DATA LAYANAN DAN OBJEK

        'layanan_id',
        'objek_uuid',
        'uraian_layanan',


        // DASAR PERHITUNGAN BIAYA

        'dasar_perhitungan',
        'persentase',
        'tarif_per_m2',
        'nominal_manual',


        // RUMUS DAN HASIL PERHITUNGAN

        'rumus',
        'jumlah',


        // URUTAN RINCIAN

        'urutan',

    ];

    protected $casts = [
        'order_pekerjaan_id' => 'integer',
        'layanan_id' => 'integer',
        'persentase' => 'decimal:4',
        'tarif_per_m2' => 'decimal:2',
        'nominal_manual' => 'decimal:2',
        'jumlah' => 'decimal:2',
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