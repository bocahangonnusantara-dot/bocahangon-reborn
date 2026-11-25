<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EstimasiBiaya extends Model
{
    protected $table = 'estimasi_biaya';

    protected $fillable = [
        'nomor_estimasi',
        'tanggal_estimasi',
        'dibuat_oleh',
        'sumber_klien',
        'jenis_klien',
        'klien_id',
        'nama_klien',
        'kontak_klien',
        'email_klien',
        'alamat_klien',
        'subtotal_layanan',
        'subtotal_pph',
        'subtotal_bphtb',
        'total_estimasi',
        'status',
    ];

    protected $casts = [
        'tanggal_estimasi' => 'date',
        'subtotal_layanan' => 'decimal:2',
        'subtotal_pph' => 'decimal:2',
        'subtotal_bphtb' => 'decimal:2',
        'total_estimasi' => 'decimal:2',
    ];

    public function layanan(): HasMany
    {
        return $this->hasMany(
            EstimasiBiayaLayanan::class,
            'estimasi_biaya_id'
        );
    }

    public function objek(): HasMany
    {
        return $this->hasMany(
            EstimasiBiayaObjek::class,
            'estimasi_biaya_id'
        );
    }

    public function rincian(): HasMany
    {
        return $this->hasMany(
            EstimasiBiayaRincian::class,
            'estimasi_biaya_id'
        );
    }

    public function pajak(): HasMany
    {
        return $this->hasMany(
            EstimasiBiayaPajak::class,
            'estimasi_biaya_id'
        );
    }
}
