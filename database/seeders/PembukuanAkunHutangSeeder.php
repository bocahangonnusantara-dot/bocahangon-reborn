<?php

namespace Database\Seeders;

use App\Models\PembukuanAkun;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PembukuanAkunHutangSeeder extends Seeder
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
               AKUN INDUK HUTANG
            ========================================= */

            $induk = PembukuanAkun::firstOrCreate(

                [
                    'kode_akun' => '2000',
                ],

                [
                    'parent_id' => null,

                    'nama_akun' => 'Hutang',

                    'kelompok_akun' => 'kewajiban',

                    'jenis_akun' => 'hutang',

                    'saldo_normal' => 'kredit',

                    'is_posting' => false,

                    'keterangan' =>
                        'Akun induk kewajiban kantor Notaris dan PPAT kepada pihak lain.',

                    'is_active' => true,

                    'user_id' => $pengguna->id,
                ]

            );


            // VALIDASI AKUN INDUK

            if (
                $induk->kelompok_akun !== 'kewajiban' ||
                $induk->jenis_akun !== 'hutang' ||
                $induk->parent_id !== null ||
                $induk->saldo_normal !== 'kredit' ||
                $induk->is_posting ||
                !$induk->is_active
            ) {

                throw new RuntimeException(
                    'Kode akun 2000 sudah digunakan oleh akun yang tidak sesuai.'
                );

            }


            /* =========================================
               DAFTAR SUBAKUN HUTANG
            ========================================= */

            $daftarAkun = [

                [
                    'kode_akun' => '2100',

                    'nama_akun' =>
                        'Hutang Usaha',

                    'keterangan' =>
                        'Kewajiban kepada pemasok barang dan penyedia jasa yang belum dibayarkan.',
                ],

                [
                    'kode_akun' => '2200',

                    'nama_akun' =>
                        'Hutang Bank dan Lembaga Keuangan',

                    'keterangan' =>
                        'Kewajiban atas pinjaman dari bank dan lembaga keuangan.',
                ],

                [
                    'kode_akun' => '2300',

                    'nama_akun' =>
                        'Hutang Pajak Kantor',

                    'keterangan' =>
                        'Kewajiban pajak yang menjadi tanggungan kantor dan belum disetorkan.',
                ],

                [
                    'kode_akun' => '2400',

                    'nama_akun' =>
                        'Hutang Gaji dan Karyawan',

                    'keterangan' =>
                        'Kewajiban atas gaji, upah, tunjangan, dan hak karyawan yang belum dibayarkan.',
                ],

                [
                    'kode_akun' => '2500',

                    'nama_akun' =>
                        'Hutang Biaya Operasional',

                    'keterangan' =>
                        'Kewajiban atas biaya operasional kantor yang telah timbul tetapi belum dibayarkan.',
                ],

                [
                    'kode_akun' => '2600',

                    'nama_akun' =>
                        'Dana Titipan Klien',

                    'keterangan' =>
                        'Dana milik klien yang diterima untuk pembayaran pajak, PNBP, dan biaya resmi instansi serta belum diselesaikan penggunaannya.',
                ],

                [
                    'kode_akun' => '2700',

                    'nama_akun' =>
                        'Pendapatan Diterima di Muka',

                    'keterangan' =>
                        'Penerimaan honorarium yang belum menjadi hak pendapatan kantor.',
                ],

                [
                    'kode_akun' => '2800',

                    'nama_akun' =>
                        'Hutang kepada Pemilik',

                    'keterangan' =>
                        'Kewajiban atas pinjaman dari pemilik yang harus dikembalikan dan bukan merupakan setoran modal.',
                ],

                [
                    'kode_akun' => '2900',

                    'nama_akun' =>
                        'Hutang Lainnya',

                    'keterangan' =>
                        'Kewajiban kantor lainnya yang belum termasuk dalam kelompok hutang yang tersedia.',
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

                        'kelompok_akun' => 'kewajiban',

                        'jenis_akun' => 'hutang',

                        'saldo_normal' => 'kredit',

                        'is_posting' => true,

                        'keterangan' => $data['keterangan'],

                        'is_active' => true,

                        'user_id' => $pengguna->id,
                    ]

                );


                // CEGAH KONFLIK KODE AKUN

                if (
                    $akun->kelompok_akun !== 'kewajiban' ||
                    $akun->jenis_akun !== 'hutang' ||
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
