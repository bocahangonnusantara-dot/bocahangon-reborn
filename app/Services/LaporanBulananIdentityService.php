<?php

namespace App\Services;

use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Models\Village;
use App\Models\NotaryPpatProfile;
use App\Services\Tenancy\NotaryProfileTenant;

final class LaporanBulananIdentityService
{
    public function resolve(): array
    {
        $tenantId = app(NotaryProfileTenant::class)->resolve();

        $profiles = NotaryPpatProfile::query()
            ->where('tenant_id', $tenantId)
            ->limit(2)
            ->get([
                'nama_lengkap',
                'gelar_depan',
                'gelar_belakang',
                'alamat_kantor',
                'kantor_rt',
                'kantor_rw',
                'kantor_province_id',
                'kantor_regency_id',
                'kantor_district_id',
                'kantor_village_id',
                'kantor_kode_pos',
                'notaris_regency_id',
                'ppat_regency_id',
            ]);

        abort_unless(
            $profiles->count() <= 1,
            409,
            'Profil kantor tidak unik.'
        );

        $profile = $profiles->first();

        if (!$profile) {
            return [
                'profil_tersedia' => false,
                'nama' => '',
                'alamat' => '',
                'tempat' => '',
                'kedudukan_notaris' => '',
                'wilayah_ppat' => '',
            ];
        }

        $nama = $this->join([
            $profile->gelar_depan,
            $profile->nama_lengkap,
        ], ' ');

        $nama = $this->join([
            $nama,
            $profile->gelar_belakang,
        ], ', ');

        $province = $this->region(
            Province::class,
            $profile->kantor_province_id
        );

        $regency = $this->region(
            Regency::class,
            $profile->kantor_regency_id
        );

        $district = $this->region(
            District::class,
            $profile->kantor_district_id
        );

        $village = $this->region(
            Village::class,
            $profile->kantor_village_id
        );

        $alamat = $this->join([
            $profile->alamat_kantor,
            $this->label('RT ', $profile->kantor_rt),
            $this->label('RW ', $profile->kantor_rw),
            $village,
            $district,
            $regency,
            $province,
            $profile->kantor_kode_pos,
        ], ', ');

        return [
            'profil_tersedia' => true,
            'nama' => $nama,
            'alamat' => $alamat,
            'tempat' => $regency,
            'kedudukan_notaris' => $this->region(
                Regency::class,
                $profile->notaris_regency_id
            ),
            'wilayah_ppat' => $this->region(
                Regency::class,
                $profile->ppat_regency_id
            ),
        ];
    }

    private function region(string $model, mixed $id): string
    {
        if ($id === null || trim((string) $id) === '') {
            return '';
        }

        return trim((string) $model::query()
            ->where('id', $id)
            ->value('name'));
    }

    private function label(string $prefix, mixed $value): string
    {
        $value = trim((string) $value);

        return $value === '' ? '' : $prefix . $value;
    }

    private function join(array $parts, string $separator): string
    {
        $parts = array_map(
            static fn ($value) => trim((string) $value),
            $parts
        );

        return implode(
            $separator,
            array_filter(
                $parts,
                static fn ($value) => $value !== ''
            )
        );
    }
}