<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kwitansi extends Model
{
    use SoftDeletes;

    protected $table = 'kwitansi';

    protected $fillable = [

        'invoice_id',

        'request_id',

        'nomor_kwitansi',

        'tanggal_kwitansi',

        'dibuat_oleh',

        'nama_klien',

        'diterima_dari',

        'jumlah_pembayaran',

        'tagihan_sebelum_pembayaran',

        'sisa_tagihan_saat_kwitansi',

        'status_invoice_saat_kwitansi',

        'metode_pembayaran',

        'keterangan',

    ];

    protected $casts = [
    'tanggal_kwitansi' => 'date',
    'jumlah_pembayaran' => 'decimal:2',
    'tagihan_sebelum_pembayaran' => 'decimal:2',
    'sisa_tagihan_saat_kwitansi' => 'decimal:2',
    'dibatalkan_at' => 'datetime',
    'deleted_at' => 'datetime',
];
/* =========================================
   FILTER STATUS KWITANSI
========================================= */

public function scopeAktif($query)
{
    return $query->where(
        'status',
        'aktif'
    );
}

public function scopeDibatalkan($query)
{
    return $query->where(
        'status',
        'dibatalkan'
    );
}


/* =========================================
   RELASI PENGGUNA PEMBATALAN
========================================= */

public function penggunaPembatalan()
{
    return $this->belongsTo(
        User::class,
        'dibatalkan_oleh'
    );
}
        /* =========================================
       RELASI INVOICE
    ========================================= */

    public function invoice()
    {
        return $this->belongsTo(
            Invoice::class,
            'invoice_id'
        )->withTrashed();
    }

    /* =========================================
       RELASI RIWAYAT KWITANSI
    ========================================= */

    public function riwayat()
    {
        return $this->hasMany(
            KwitansiRiwayat::class,
            'kwitansi_id'
        )
        ->orderByDesc('created_at')
        ->orderByDesc('id');
    }
}