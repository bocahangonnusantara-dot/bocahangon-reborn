<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use SoftDeletes;

    protected $table = 'invoice';


    /* =========================================
       KOLOM YANG DAPAT DIISI
    ========================================= */

    protected $fillable = [

        // Referensi Order Pekerjaan
        'order_pekerjaan_id',

        // Informasi Invoice
        'nomor_invoice',
        'tanggal_invoice',
        'dibuat_oleh',

        // Identitas Klien
        'nama_klien',
        'kontak_klien',
        'email_klien',
        'alamat_klien',

        // Keterangan Invoice
        'keterangan',

        // Ringkasan Tagihan
        'subtotal_layanan',
        'subtotal_pph',
        'subtotal_bphtb',
        'total_tagihan',

        // Pembayaran Invoice
        'total_dibayar',
        'sisa_tagihan',
        'status',

    ];


    /* =========================================
       FORMAT DATA
    ========================================= */

    protected $casts = [

        'tanggal_invoice' => 'date',

        'subtotal_layanan' => 'decimal:2',
        'subtotal_pph' => 'decimal:2',
        'subtotal_bphtb' => 'decimal:2',
        'total_tagihan' => 'decimal:2',

        'total_dibayar' => 'decimal:2',
        'sisa_tagihan' => 'decimal:2',

        'deleted_at' => 'datetime',

    ];


    /* =========================================
       RELASI ORDER PEKERJAAN
    ========================================= */

    public function orderPekerjaan()
    {
        return $this->belongsTo(
            OrderPekerjaan::class,
            'order_pekerjaan_id'
        )->withTrashed();
    }


    /* =========================================
       RELASI KELOMPOK INVOICE
    ========================================= */

    public function kelompok()
    {
        return $this->hasMany(
            InvoiceKelompok::class,
            'invoice_id'
        )->orderBy('urutan');
    }


    /* =========================================
       RELASI SELURUH RINCIAN INVOICE
    ========================================= */

    public function rincian()
    {
        return $this->hasManyThrough(
            InvoiceRincian::class,
            InvoiceKelompok::class,
            'invoice_id',
            'invoice_kelompok_id',
            'id',
            'id'
        );
    }

        /* =========================================
       RELASI REKENING PEMBAYARAN
    ========================================= */

    public function rekening()
    {
        return $this->hasMany(
            InvoiceRekening::class,
            'invoice_id'
        )->orderBy('urutan');
    }


        /* =========================================
       RELASI DATA OBJEK INVOICE
    ========================================= */

    public function objek()
    {
        return $this->hasMany(
            InvoiceObjek::class,
            'invoice_id'
        )->orderBy('urutan');
    }


    /* =========================================
       RELASI KWITANSI PEMBAYARAN
    ========================================= */

    public function kwitansi()
    {
        return $this->hasMany(
            Kwitansi::class,
            'invoice_id'
        )->orderBy('tanggal_kwitansi')
         ->orderBy('id');
    }

/* =========================================
   RELASI KWITANSI AKTIF
========================================= */

public function kwitansiAktif()
{
    return $this->kwitansi()
        ->where('status', 'aktif');
}


/* =========================================
   RELASI KWITANSI DIBATALKAN
========================================= */

public function kwitansiDibatalkan()
{
    return $this->kwitansi()
        ->where('status', 'dibatalkan');
}
}