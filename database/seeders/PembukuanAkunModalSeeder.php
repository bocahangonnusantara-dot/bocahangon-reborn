<?php

namespace Database\Seeders;

use App\Models\PembukuanAkun;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PembukuanAkunModalSeeder extends Seeder
{
    public function run(): void
    {
        // PENGGUNA PENCATAT MASTER AKUN

        $pengguna = User::find(1);

        if (!$pengguna) {
            throw new RuntimeException(
                'Pengguna pencatat master akun tidak ditemukan.'
            );
        }

        DB::transaction(function () use ($pengguna) {

            // AKUN INDUK MODAL

            $induk = PembukuanAkun::firstOrCreate(
                [
                    'kode_akun' => '3000',
                ],
                [
                    'parent_id' => null,
                    'nama_akun' => 'Modal',
                    'kelompok_akun' => 'ekuitas',
                    'jenis_akun' => 'modal',
                    'saldo_normal' => 'kredit',
                    'is_posting' => false,
                    'keterangan' => 'Akun induk ekuitas pemilik kantor.',
                    'is_active' => true,
                    'user_id' => $pengguna->id,
                ]
            );

            if (
                $induk->kelompok_akun !== 'ekuitas' ||
                $induk->jenis_akun !== 'modal' ||
                $induk->parent_id !== null ||
                $induk->is_posting
            ) {
                throw new RuntimeException(
                    'Kode akun 3000 sudah digunakan oleh akun yang tidak sesuai.'
                );
            }


            // DAFTAR SUB AKUN MODAL

            $daftarAkun = [

                [
                    'kode_akun' => '3100',
                    'nama_akun' => 'Modal Pemilik',
                    'saldo_normal' => 'kredit',
                    'keterangan' => 'Modal awal pemilik kantor.',
                ],

                [
                    'kode_akun' => '3200',
                    'nama_akun' => 'Tambahan Modal Pemilik',
                    'saldo_normal' => 'kredit',
                    'keterangan' => 'Penambahan modal pemilik untuk kegiatan usaha kantor.',
                ],

                [
                    'kode_akun' => '3300',
                    'nama_akun' => 'Prive',
                    'saldo_normal' => 'debit',
                    'keterangan' => 'Pengambilan dana atau aset usaha untuk kepentingan pribadi pemilik.',
                ],

                [
                    'kode_akun' => '3400',
                    'nama_akun' => 'Laba / Rugi Tahun Berjalan',
                    'saldo_normal' => 'kredit',
                    'keterangan' => 'Hasil kegiatan usaha pada periode pembukuan berjalan.',
                ],

                [
                    'kode_akun' => '3500',
                    'nama_akun' => 'Akumulasi Laba / Rugi',
                    'saldo_normal' => 'kredit',
                    'keterangan' => 'Akumulasi hasil usaha dari periode pembukuan sebelumnya.',
                ],

            ];


            // SIMPAN MASTER SUB AKUN

            foreach ($daftarAkun as $data) {

                $akun = PembukuanAkun::firstOrCreate(
                    [
                        'kode_akun' => $data['kode_akun'],
                    ],
                    [
                        'parent_id' => $induk->id,
                        'nama_akun' => $data['nama_akun'],
                        'kelompok_akun' => 'ekuitas',
                        'jenis_akun' => 'modal',
                        'saldo_normal' => $data['saldo_normal'],
                        'is_posting' => true,
                        'keterangan' => $data['keterangan'],
                        'is_active' => true,
                        'user_id' => $pengguna->id,
                    ]
                );

                if (
                    $akun->kelompok_akun !== 'ekuitas' ||
                    $akun->jenis_akun !== 'modal' ||
                    (int) $akun->parent_id !== (int) $induk->id
                ) {
                    throw new RuntimeException(
                        'Konflik kode akun: ' . $data['kode_akun']
                    );
                }

            }

        });
    }
}