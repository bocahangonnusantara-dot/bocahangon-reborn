<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderPekerjaanLayanan extends Model
{
    protected $table = 'order_pekerjaan_layanan';

    protected $fillable = [
        'order_pekerjaan_id',
        'layanan_id',
        'layanan_utama',
        'uraian_layanan',
        'urutan',
    ];

    protected $casts = [
        'order_pekerjaan_id' => 'integer',
        'layanan_id' => 'integer',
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