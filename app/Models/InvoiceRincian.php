<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceRincian extends Model
{
    protected $table = 'invoice_rincian';

    protected $fillable = [
        'invoice_kelompok_id',
        'jenis_rincian',
        'sumber_tabel',
        'sumber_id',
        'uraian_biaya',
        'jumlah',
        'urutan',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'urutan' => 'integer',
    ];


    /* =========================================
       RELASI KELOMPOK INVOICE
    ========================================= */

    public function kelompok()
    {
        return $this->belongsTo(
            InvoiceKelompok::class,
            'invoice_kelompok_id'
        );
    }
}