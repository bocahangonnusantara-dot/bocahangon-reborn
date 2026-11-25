<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceKelompok extends Model
{
    protected $table = 'invoice_kelompok';

    protected $fillable = [
        'invoice_id',
        'objek_uuid',
        'nama_kelompok',
        'subtotal',
        'urutan',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'urutan' => 'integer',
    ];


    /* =========================================
       RELASI INVOICE
    ========================================= */

    public function invoice()
    {
        return $this->belongsTo(
            Invoice::class,
            'invoice_id'
        );
    }


    /* =========================================
       RELASI RINCIAN TAGIHAN
    ========================================= */

    public function rincian()
    {
        return $this->hasMany(
            InvoiceRincian::class,
            'invoice_kelompok_id'
        )->orderBy('urutan');
    }
}