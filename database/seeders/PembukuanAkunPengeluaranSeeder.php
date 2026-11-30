<?php

namespace Database\Seeders;

use App\Models\PembukuanAkun;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PembukuanAkunPengeluaranSeeder extends Seeder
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
               AKUN INDUK PENGELUARAN
            ========================================= */

            $induk = PembukuanAkun::firstOrCreate(

                [
                    'kode_akun' => '5000',
                ],

                [
                    'parent_id' => null,

                    'nama_akun' => 'Pengeluaran',

                    'kelompok_akun' => 'beban',

                    'jenis_akun' => 'pengeluaran',

                    'saldo_normal' => 'debit',

                    'is_posting' => false,

                    'keterangan' =>
                        'Akun induk beban operasional dan beban lainnya yang menjadi tanggungan kantor Notaris dan PPAT.',

                    'is_active' => true,

                    'user_id' => $pengguna->id,
                ]

            );


            // VALIDASI AKUN INDUK

            if (
                $induk->kelompok_akun !== 'beban' ||
                $induk->jenis_akun !== 'pengeluaran' ||
                $induk->parent_id !== null ||
                $induk->saldo_normal !== 'debit' ||
                $induk->is_posting ||
                !$induk->is_active
            ) {

                throw new RuntimeException(
                    'Kode akun 5000 sudah digunakan oleh akun yang tidak sesuai.'
                );

            }


            /* =========================================
               DAFTAR SUBAKUN PENGELUARAN
            ========================================= */

            $daftarAkun = [

                [
                    'kode_akun' => '5100',

                    'nama_akun' =>
                        'Beban Gaji dan Karyawan',

                    'keterangan' =>
                        'Beban gaji, upah, tunjangan, lembur, THR, bonus, dan kesejahteraan karyawan yang menjadi tanggungan kantor.',
                ],

                [
                    'kode_akun' => '5200',

                    'nama_akun' =>
                        'Beban Operasional Kantor',

                    'keterangan' =>
                        'Beban kebutuhan operasional kantor seperti listrik, air, internet, telepon, alat tulis kantor, percetakan, dan perlengkapan habis pakai.',
                ],

                [
                    'kode_akun' => '5300',

                    'nama_akun' =>
                        'Beban Transportasi',

                    'keterangan' =>
                        'Beban transportasi untuk kegiatan kantor, termasuk bahan bakar, tol, parkir, perjalanan dinas, dan pengiriman dokumen.',
                ],

                [
                    'kode_akun' => '5400',

                    'nama_akun' =>
                        'Beban Pemeliharaan',

                    'keterangan' =>
                        'Beban pemeliharaan dan perbaikan rutin gedung, kendaraan, peralatan, serta inventaris kantor yang tidak dikapitalisasi sebagai aset.',
                ],

                [
                    'kode_akun' => '5500',

                    'nama_akun' =>
                        'Beban Sewa',

                    'keterangan' =>
                        'Beban sewa gedung, ruang kantor, kendaraan, peralatan, dan fasilitas lainnya sesuai periode pemanfaatannya.',
                ],

                [
                    'kode_akun' => '5600',

                    'nama_akun' =>
                        'Beban Pendidikan dan Kegiatan Profesi',

                    'keterangan' =>
                        'Beban seminar, pelatihan, pendidikan, pengembangan kompetensi, iuran organisasi profesi, dan kegiatan profesi yang berkaitan dengan kantor Notaris dan PPAT.',
                ],

                [
                    'kode_akun' => '5700',

                    'nama_akun' =>
                        'Beban Administrasi dan Perbankan',

                    'keterangan' =>
                        'Beban administrasi bank, biaya transfer, biaya layanan perbankan, dan biaya administrasi lainnya yang menjadi tanggungan kantor.',
                ],

                [
                    'kode_akun' => '5800',

                    'nama_akun' =>
                        'Beban Penyusutan',

                    'keterangan' =>
                        'Beban nonkas atas penyusutan aset tetap kantor sesuai masa manfaat dan metode penyusutan yang ditetapkan.',
                ],

                [
                    'kode_akun' => '5900',

                    'nama_akun' =>
                        'Beban Lainnya',

                    'keterangan' =>
                        'Beban yang menjadi tanggungan kantor dan tidak termasuk dalam kelompok beban lainnya yang telah ditetapkan.',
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

                        'kelompok_akun' => 'beban',

                        'jenis_akun' => 'pengeluaran',

                        'saldo_normal' => 'debit',

                        'is_posting' => true,

                        'keterangan' => $data['keterangan'],

                        'is_active' => true,

                        'user_id' => $pengguna->id,
                    ]

                );


                // CEGAH KONFLIK KODE AKUN

                if (
                    $akun->kelompok_akun !== 'beban' ||
                    $akun->jenis_akun !== 'pengeluaran' ||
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
