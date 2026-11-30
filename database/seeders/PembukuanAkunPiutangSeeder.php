<?php

namespace Database\Seeders;

use App\Models\PembukuanAkun;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PembukuanAkunPiutangSeeder extends Seeder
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
               IDENTIFIKASI AKUN INDUK ASET
            ========================================= */

            $indukAset = PembukuanAkun::query()
                ->where('kode_akun', '1000')
                ->lockForUpdate()
                ->first();

            if (
                !$indukAset ||
                $indukAset->kelompok_akun !== 'aset' ||
                $indukAset->jenis_akun !== 'aset' ||
                $indukAset->parent_id !== null ||
                $indukAset->saldo_normal !== 'debit' ||
                $indukAset->is_posting ||
                !$indukAset->is_active
            ) {

                throw new RuntimeException(
                    'Akun induk Aset 1000 tidak tersedia atau tidak memenuhi ketentuan.'
                );

            }


            /* =========================================
               AKUN INDUK PIUTANG
            ========================================= */

            $induk = PembukuanAkun::firstOrCreate(

                [
                    'kode_akun' => '1800',
                ],

                [
                    'parent_id' => $indukAset->id,

                    'nama_akun' => 'Piutang',

                    'kelompok_akun' => 'aset',

                    'jenis_akun' => 'piutang',

                    'saldo_normal' => 'debit',

                    'is_posting' => false,

                    'keterangan' =>
                        'Akun induk hak tagih kantor Notaris dan PPAT kepada klien, karyawan, rekanan, pemilik, dan pihak lainnya.',

                    'is_active' => true,

                    'user_id' => $pengguna->id,
                ]

            );


            // VALIDASI AKUN INDUK PIUTANG

            if (
                $induk->kelompok_akun !== 'aset' ||
                $induk->jenis_akun !== 'piutang' ||
                (int) $induk->parent_id !== (int) $indukAset->id ||
                $induk->saldo_normal !== 'debit' ||
                $induk->is_posting ||
                !$induk->is_active
            ) {

                throw new RuntimeException(
                    'Kode akun 1800 sudah digunakan oleh akun yang tidak sesuai.'
                );

            }


            /* =========================================
               DAFTAR SUBAKUN PIUTANG
            ========================================= */

            $daftarAkun = [

                [
                    'kode_akun' => '1810',

                    'nama_akun' =>
                        'Piutang Honorarium Notaris',

                    'saldo_normal' => 'debit',

                    'keterangan' =>
                        'Hak tagih atas honorarium layanan Notaris yang telah menjadi hak kantor tetapi belum dibayarkan oleh klien.',
                ],

                [
                    'kode_akun' => '1820',

                    'nama_akun' =>
                        'Piutang Honorarium PPAT',

                    'saldo_normal' => 'debit',

                    'keterangan' =>
                        'Hak tagih atas honorarium layanan PPAT yang telah menjadi hak kantor tetapi belum dibayarkan oleh klien.',
                ],

                [
                    'kode_akun' => '1830',

                    'nama_akun' =>
                        'Piutang Layanan Instansi',

                    'saldo_normal' => 'debit',

                    'keterangan' =>
                        'Hak tagih atas pendapatan jasa pengurusan layanan instansi yang telah menjadi hak kantor tetapi belum dibayarkan oleh klien, tidak termasuk dana talangan biaya resmi instansi.',
                ],

                [
                    'kode_akun' => '1840',

                    'nama_akun' =>
                        'Piutang Talangan Klien',

                    'saldo_normal' => 'debit',

                    'keterangan' =>
                        'Dana kantor yang terlebih dahulu digunakan untuk pembayaran pajak, PNBP, biaya resmi instansi, atau kewajiban klien lainnya yang harus diganti oleh klien.',
                ],

                [
                    'kode_akun' => '1850',

                    'nama_akun' =>
                        'Piutang Karyawan',

                    'saldo_normal' => 'debit',

                    'keterangan' =>
                        'Hak tagih kantor atas pinjaman, kasbon, atau dana lainnya yang diberikan kepada karyawan dan wajib dikembalikan.',
                ],

                [
                    'kode_akun' => '1860',

                    'nama_akun' =>
                        'Piutang Rekanan',

                    'saldo_normal' => 'debit',

                    'keterangan' =>
                        'Hak tagih kantor kepada rekanan atas transaksi atau kewajiban pembayaran yang belum diselesaikan.',
                ],

                [
                    'kode_akun' => '1870',

                    'nama_akun' =>
                        'Piutang kepada Pemilik',

                    'saldo_normal' => 'debit',

                    'keterangan' =>
                        'Hak tagih kantor atas dana yang dipinjam oleh pemilik dan wajib dikembalikan, bukan merupakan pengambilan pribadi atau prive.',
                ],

                [
                    'kode_akun' => '1880',

                    'nama_akun' =>
                        'Piutang Lainnya',

                    'saldo_normal' => 'debit',

                    'keterangan' =>
                        'Hak tagih kantor kepada pihak lain yang belum termasuk dalam kelompok akun piutang yang tersedia.',
                ],

                [
                    'kode_akun' => '1890',

                    'nama_akun' =>
                        'Cadangan Kerugian Piutang',

                    'saldo_normal' => 'kredit',

                    'keterangan' =>
                        'Akun kontra aset untuk mencatat cadangan atas estimasi kerugian piutang yang berpotensi tidak tertagih dan mengurangi nilai tercatat piutang kantor.',
                ],

            ];


            /* =========================================
               SIMPAN MASTER SUBAKUN PIUTANG
            ========================================= */

            foreach ($daftarAkun as $data) {

                $akun = PembukuanAkun::firstOrCreate(

                    [
                        'kode_akun' => $data['kode_akun'],
                    ],

                    [
                        'parent_id' => $induk->id,

                        'nama_akun' => $data['nama_akun'],

                        'kelompok_akun' => 'aset',

                        'jenis_akun' => 'piutang',

                        'saldo_normal' => $data['saldo_normal'],

                        'is_posting' => true,

                        'keterangan' => $data['keterangan'],

                        'is_active' => true,

                        'user_id' => $pengguna->id,
                    ]

                );


                // CEGAH KONFLIK KODE AKUN

                if (
                    $akun->kelompok_akun !== 'aset' ||
                    $akun->jenis_akun !== 'piutang' ||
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
