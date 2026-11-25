<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstimasiBiayaLayanan extends Model
{
    protected $table = 'estimasi_biaya_layanan';

    protected $fillable = [
        'estimasi_biaya_id',
        'layanan_id',
        'layanan_utama',
        'uraian_layanan',
        'urutan',
    ];

    public function estimasi(): BelongsTo
    {
        return $this->belongsTo(
            EstimasiBiaya::class,
            'estimasi_biaya_id'
        );
    }
}

