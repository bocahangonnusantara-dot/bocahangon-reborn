<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderPekerjaan extends Model
{
    use SoftDeletes;

    protected $table = 'order_pekerjaan';

    protected $fillable = [
        'estimasi_biaya_id',
        'nomor_order',
        'tanggal_order',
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
        'total_biaya',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_order' => 'date',
        'subtotal_layanan' => 'decimal:2',
        'subtotal_pph' => 'decimal:2',
        'subtotal_bphtb' => 'decimal:2',
        'total_biaya' => 'decimal:2',
    ];


    // RELASI DENGAN ESTIMASI BIAYA

    public function estimasi(): BelongsTo
    {
        return $this->belongsTo(
            EstimasiBiaya::class,
            'estimasi_biaya_id'
        );
    }


    // RELASI DENGAN LAYANAN

    public function layanan(): HasMany
    {
        return $this->hasMany(
            OrderPekerjaanLayanan::class,
            'order_pekerjaan_id'
        );
    }


    // RELASI DENGAN OBJEK

    public function objek(): HasMany
    {
        return $this->hasMany(
            OrderPekerjaanObjek::class,
            'order_pekerjaan_id'
        );
    }


    // RELASI DENGAN RINCIAN BIAYA

    public function rincian(): HasMany
    {
        return $this->hasMany(
            OrderPekerjaanRincian::class,
            'order_pekerjaan_id'
        );
    }


    // RELASI DENGAN PAJAK

    public function pajak(): HasMany
    {
        return $this->hasMany(
            OrderPekerjaanPajak::class,
            'order_pekerjaan_id'
        );
    }
    // RELASI DENGAN TANDA TERIMA

public function tandaTerima(): HasMany
{
    return $this->hasMany(
        TandaTerima::class,
        'order_pekerjaan_id'
    )->orderByDesc('tanggal_tanda_terima')
     ->orderByDesc('id');
}
}