<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstimasiBiayaPajak extends Model
{
    protected $table = 'estimasi_biaya_pajak';

    protected $fillable = [
        'estimasi_biaya_id',
        'objek_uuid',
        'jenis_pajak',
        'jenis_layanan_pajak',
        'dasar_pengenaan',
        'tarif',
        'npoptkp',
        'nilai_kena_pajak',
        'pernah_memperoleh_hak',
        'jumlah_ahli_waris',
        'jumlah_penerima_hak',
        'sisa_ahli_waris',
        'jumlah',
    ];

    protected $casts = [
        'dasar_pengenaan' => 'decimal:2',
        'tarif' => 'decimal:4',
        'npoptkp' => 'decimal:2',
        'nilai_kena_pajak' => 'decimal:2',
        'jumlah' => 'decimal:2',
        'jumlah_ahli_waris' => 'integer',
        'jumlah_penerima_hak' => 'integer',
        'sisa_ahli_waris' => 'integer',
    ];

    public function estimasi(): BelongsTo
    {
        return $this->belongsTo(
            EstimasiBiaya::class,
            'estimasi_biaya_id'
        );
    }
}

