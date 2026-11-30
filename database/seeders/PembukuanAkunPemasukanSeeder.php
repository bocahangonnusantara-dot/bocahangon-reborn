<?php

namespace Database\Seeders;

use App\Models\PembukuanAkun;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PembukuanAkunPemasukanSeeder extends Seeder
{
    public function run(): void
    {
        /* =========================================
           PENGGUNA PENCATAT MASTER AKUN
        ========================================= */

        $pengguna = User::find(1);

        if (!$pengguna) {

            throw new RuntimeException(
                'Pengguna pencatat master akun tidak ditemukan.'
            );

        }


        DB::transaction(function () use ($pengguna) {

            /* =========================================
               AKUN INDUK PEMASUKAN
            ========================================= */

            $induk = PembukuanAkun::firstOrCreate(

                [
                    'kode_akun' => '4000',
                ],

                [
                    'parent_id' => null,

                    'nama_akun' => 'Pemasukan',

                    'kelompok_akun' => 'pendapatan',

                    'jenis_akun' => 'pemasukan',

                    'saldo_normal' => 'kredit',

                    'is_posting' => false,

                    'keterangan' =>
                        'Akun induk pendapatan kantor Notaris dan PPAT berdasarkan kelompok layanan.',

                    'is_active' => true,

                    'user_id' => $pengguna->id,
                ]

            );


            // VALIDASI AKUN INDUK

            if (
                $induk->kelompok_akun !== 'pendapatan' ||
                $induk->jenis_akun !== 'pemasukan' ||
                $induk->parent_id !== null ||
                $induk->saldo_normal !== 'kredit' ||
                $induk->is_posting ||
                !$induk->is_active
            ) {

                throw new RuntimeException(
                    'Kode akun 4000 sudah digunakan oleh akun yang tidak sesuai.'
                );

            }


            /* =========================================
               DAFTAR SUBAKUN PEMASUKAN
            ========================================= */

            $daftarAkun = [

                [
                    'kode_akun' => '4100',

                    'nama_akun' =>
                        'Pendapatan Akta Notaris',

                    'keterangan' =>
                        'Pendapatan honorarium yang menjadi hak kantor atas layanan Akta Notaris.',
                ],

                [
                    'kode_akun' => '4200',

                    'nama_akun' =>
                        'Pendapatan Akta PPAT',

                    'keterangan' =>
                        'Pendapatan honorarium yang menjadi hak kantor atas layanan Akta PPAT.',
                ],

                [
                    'kode_akun' => '4300',

                    'nama_akun' =>
                        'Pendapatan Layanan Instansi',

                    'keterangan' =>
                        'Pendapatan jasa pengurusan layanan instansi yang menjadi hak kantor, tidak termasuk dana titipan klien untuk pajak, PNBP, dan biaya resmi instansi.',
                ],

            ];


            /* =========================================
               SIMPAN MASTER SUBAKUN
            ========================================= */

            foreach ($daftarAkun as $data) {

                $akun = PembukuanAkun::firstOrCreate(

                    [
                        'kode_akun' => $data['kode_akun'],
                    ],

                    [
                        'parent_id' => $induk->id,

                        'nama_akun' => $data['nama_akun'],

                        'kelompok_akun' => 'pendapatan',

                        'jenis_akun' => 'pemasukan',

                        'saldo_normal' => 'kredit',

                        'is_posting' => true,

                        'keterangan' => $data['keterangan'],

                        'is_active' => true,

                        'user_id' => $pengguna->id,
                    ]

                );


                // CEGAH KONFLIK KODE AKUN

                if (
                    $akun->kelompok_akun !== 'pendapatan' ||
                    $akun->jenis_akun !== 'pemasukan' ||
                    (int) $akun->parent_id !== (int) $induk->id
                ) {

                    throw new RuntimeException(
                        'Konflik kode akun: ' . $data['kode_akun']
                    );

                }

            }

        }, 5);
    }
}
