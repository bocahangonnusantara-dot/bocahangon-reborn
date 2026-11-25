<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstimasiBiayaRincian extends Model
{
    protected $table = 'estimasi_biaya_rincian';

    protected $fillable = [
        'estimasi_biaya_id',
        'layanan_id',
        'objek_uuid',
        'uraian_layanan',
        'dasar_perhitungan',
        'persentase',
        'tarif_per_m2',
        'nominal_manual',
        'rumus',
        'jumlah',
        'urutan',
    ];

    protected $casts = [
        'persentase' => 'decimal:4',
        'tarif_per_m2' => 'decimal:2',
        'nominal_manual' => 'decimal:2',
        'jumlah' => 'decimal:2',
    ];

    public function estimasi(): BelongsTo
    {
        return $this->belongsTo(
            EstimasiBiaya::class,
            'estimasi_biaya_id'
        );
    }
}

