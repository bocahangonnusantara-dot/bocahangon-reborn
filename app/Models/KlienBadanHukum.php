<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KlienBadanHukum extends Model
{
    protected $table = 'klien_badan_hukums';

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

    // ==========================================
    // 01. DOKUMEN BADAN HUKUM
    // ==========================================

    public function dokumens(): HasMany
    {
        return $this->hasMany(
            KlienBadanHukumDokumen::class,
            'klien_badan_hukum_id'
        );
    }

    // ==========================================
    // 02. CONTACT PERSON
    // ==========================================

    public function contactPersons(): HasMany
    {
        return $this->hasMany(
            KlienBadanHukumContactPerson::class,
            'klien_badan_hukum_id'
        );
    }

    // ==========================================
    // 03. RIWAYAT AKTA PERUBAHAN
    // ==========================================

    public function aktaPerubahans(): HasMany
    {
        return $this->hasMany(
            KlienBadanHukumAktaPerubahan::class,
            'klien_badan_hukum_id'
        );
    }

    // ==========================================
    // 04. RELASI PROVINSI
    // ==========================================

    public function province(): BelongsTo
    {
        return $this->belongsTo(
            Province::class,
            'province_id'
        );
    }

    // ==========================================
    // 05. RELASI KABUPATEN / KOTA
    // ==========================================

    public function regency(): BelongsTo
    {
        return $this->belongsTo(
            Regency::class,
            'regency_id'
        );
    }
}
