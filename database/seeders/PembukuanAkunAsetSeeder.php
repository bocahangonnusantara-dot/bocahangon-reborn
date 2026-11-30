<?php

namespace Database\Seeders;

use App\Models\PembukuanAkun;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PembukuanAkunAsetSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::query()
            ->where('name', 'Administrator')
            ->value('id');

        if (!$userId) {
            throw new RuntimeException(
                'Pengguna Administrator tidak ditemukan.'
            );
        }

        $daftarAkun = [

            // AKUN INDUK UTAMA

            ['1000', 'Aset', null, false],

            // KAS DAN BANK

            ['1100', 'Kas dan Bank', '1000', false],
            ['1110', 'Kas', '1100', true],
            ['1120', 'Bank', '1100', true],

            // SETARA KAS DAN INVESTASI

            ['1200', 'Setara Kas', '1000', true],
            ['1300', 'Investasi', '1000', true],

            // TANAH DAN BANGUNAN

            ['1400', 'Tanah dan Bangunan', '1000', false],
            ['1410', 'Tanah', '1400', true],
            ['1420', 'Bangunan', '1400', true],

            // ASET LAIN

            ['1500', 'Kendaraan', '1000', true],
            ['1600', 'Peralatan dan Inventaris', '1000', true],
            ['1700', 'Aset Lainnya', '1000', true],

        ];

        DB::transaction(function () use (
            $daftarAkun,
            $userId
        ) {

            $referensiAkun = [];

            foreach ($daftarAkun as $data) {

                [
                    $kode,
                    $nama,
                    $kodeInduk,
                    $isPosting
                ] = $data;

                $parentId = $kodeInduk
                    ? $referensiAkun[$kodeInduk]
                    : null;

                $akun = PembukuanAkun::firstOrCreate(
                    [
                        'kode_akun' => $kode,
                    ],
                    [
                        'parent_id' => $parentId,
                        'nama_akun' => $nama,
                        'kelompok_akun' => 'aset',
                        'jenis_akun' => 'aset',
                        'saldo_normal' => 'debit',
                        'is_posting' => $isPosting,
                        'keterangan' => null,
                        'is_active' => true,
                        'user_id' => $userId,
                    ]
                );

                if (
                    $akun->kelompok_akun !== 'aset' ||
                    $akun->jenis_akun !== 'aset' ||
                    $akun->parent_id != $parentId ||
                    $akun->is_posting !== $isPosting ||
                    $akun->saldo_normal !== 'debit'
                ) {
                    throw new RuntimeException(
                        "Struktur akun {$kode} tidak sesuai."
                    );
                }

                $referensiAkun[$kode] = $akun->id;
            }

        });
    }
}