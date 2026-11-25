<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceRekening extends Model
{
    protected $table = 'invoice_rekening';


    /* =========================================
       KOLOM YANG DAPAT DIISI
    ========================================= */

    protected $fillable = [

        'invoice_id',
        'nama_bank',
        'nomor_rekening',
        'atas_nama',
        'urutan',

    ];


    /* =========================================
       FORMAT DATA
    ========================================= */

    protected $casts = [

        'nomor_rekening' => 'string',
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
}