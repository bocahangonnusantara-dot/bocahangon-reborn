<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekananBank extends Model
{
    protected $table = 'rekanan_banks';

    protected $fillable = [
        'nama',
        'jenis',
        'npwp',
        'nib',
        'province_id',
        'regency_id',
        'district_id',
        'village_id',
        'jalan',
        'rt',
        'rw',
        'kode_pos',
        'no_telp',
        'email',
    ];

    // 01. DOKUMEN BADAN HUKUM
    public function dokumens(): HasMany
    {
        return $this->hasMany(
            RekananBankDokumen::class,
            'rekanan_bank_id'
        );
    }

    // 02. CONTACT PERSON
    public function contactPersons(): HasMany
    {
        return $this->hasMany(
            RekananBankContactPerson::class,
            'rekanan_bank_id'
        );
    }

    // 03. RIWAYAT AKTA PERUBAHAN
    public function aktaPerubahans(): HasMany
    {
        return $this->hasMany(
            RekananBankAktaPerubahan::class,
            'rekanan_bank_id'
        );
    }

    // 04. PROVINSI
    public function province(): BelongsTo
    {
        return $this->belongsTo(
            Province::class,
            'province_id'
        );
    }

    // 05. KABUPATEN / KOTA
    public function regency(): BelongsTo
    {
        return $this->belongsTo(
            Regency::class,
            'regency_id'
        );
    }
}
