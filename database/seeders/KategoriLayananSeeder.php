<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KategoriLayananSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriUtama = [
            'Akta Notaris' => [
                'Badan Hukum',
                'Badan Usaha',
                'Akta Perjanjian',
                'Akad Syariah',
                'Akta Pertanahan dan Properti',
                'Akta Keluarga dan Waris',
                'Kuasa dan Pernyataan',
                'Legalisasi dan Waarmerking',
                'Layanan Notaris Lainnya',
            ],

            'Akta PPAT' => [],

            'Instansi' => [
                'BPN',
                'BAPENDA',
                'Kantor Pajak Pratama (KPP)',
                'KEMENKUM RI',
                'Perijinan',
                'Desa/Kelurahan',
                'Kecamatan',
            ],
        ];

        foreach ($kategoriUtama as $namaUtama => $subkategori) {

            $slugUtama = Str::slug($namaUtama);

            $idUtama = DB::table('kategori_layanan')
                ->where('slug', $slugUtama)
                ->value('id');

            if (!$idUtama) {
                $idUtama = DB::table('kategori_layanan')
                    ->insertGetId([
                        'nama' => $namaUtama,
                        'slug' => $slugUtama,
                        'parent_id' => null,
                        'urutan' => 0,
                        'aktif' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
            }

            foreach ($subkategori as $index => $namaSub) {

                $slugSub = $slugUtama . '-' . Str::slug($namaSub);

                DB::table('kategori_layanan')
                    ->updateOrInsert(
                        ['slug' => $slugSub],
                        [
                            'nama' => $namaSub,
                            'parent_id' => $idUtama,
                            'urutan' => $index + 1,
                            'aktif' => true,
                            'updated_at' => now(),
                        ]
                    );
            }
        }

        
        // =====================================
        // SUBKATEGORI BADAN HUKUM
        // =====================================

        $idBadanHukum = DB::table('kategori_layanan')
            ->where('slug', 'akta-notaris-badan-hukum')
            ->value('id');

        if (!$idBadanHukum) {
            throw new \Exception(
                'Kategori Badan Hukum belum ditemukan.'
            );
        }

        $subBadanHukum = [
            ['Perseroan Terbatas (PT)', 'pt'],
            ['Yayasan', 'yayasan'],
            ['Perkumpulan', 'perkumpulan'],
            ['Koperasi', 'koperasi'],
        ];

        foreach ($subBadanHukum as $index => $item) {

            $slug = 'akta-notaris-badan-hukum-' . $item[1];

            DB::table('kategori_layanan')->updateOrInsert(
                ['slug' => $slug],
                [
                    'nama' => $item[0],
                    'parent_id' => $idBadanHukum,
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }


        // =====================================
        // JENIS PERSEROAN TERBATAS (PT)
        // =====================================

        $idPT = DB::table('kategori_layanan')
            ->where('slug', 'akta-notaris-badan-hukum-pt')
            ->value('id');

        if (!$idPT) {
            throw new \Exception(
                'Kategori Perseroan Terbatas belum ditemukan.'
            );
        }

       
        $jenisPT = [
            ['PT PMDN', 'pt-pmdn'],
            ['PT PMA', 'pt-pma'],
        ];

        foreach ($jenisPT as $index => $item) {

            DB::table('kategori_layanan')->updateOrInsert(
                [
                    'slug' => 'akta-notaris-badan-hukum-' . $item[1]
                ],
                [
                    'nama' => $item[0],
                    'parent_id' => $idPT,
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }

                foreach ($jenisPT as $index => $item) {

            DB::table('kategori_layanan')->updateOrInsert(
                [
                    'slug' => 'akta-notaris-badan-hukum-' . $item[1]
                ],
                [
                    'nama' => $item[0],
                    'parent_id' => $idPT,
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }

        // =====================================
        // JENIS KOPERASI
        // =====================================

        $idKoperasi = DB::table('kategori_layanan')
            ->where('slug', 'akta-notaris-badan-hukum-koperasi')
            ->value('id');

        if (!$idKoperasi) {
            throw new \Exception(
                'Kategori Koperasi belum ditemukan.'
            );
        }

        $jenisKoperasi = [
            ['Koperasi Simpan Pinjam', 'simpan-pinjam'],
            ['Koperasi Desa Merah Putih', 'desa-merah-putih'],
            ['Koperasi Kelurahan Merah Putih', 'kelurahan-merah-putih'],
            ['Koperasi Konsumen', 'konsumen'],
            ['Koperasi Produsen', 'produsen'],
            ['Koperasi Jasa', 'jasa'],
            ['Koperasi Pemasaran', 'pemasaran'],
        ];

        foreach ($jenisKoperasi as $index => $item) {

            DB::table('kategori_layanan')->updateOrInsert(
                [
                    'slug' => 'akta-notaris-badan-hukum-koperasi-' . $item[1]
                ],
                [
                    'nama' => $item[0],
                    'parent_id' => $idKoperasi,
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }

        // =====================================
        // JENIS BADAN USAHA
        // =====================================

        $idBadanUsaha = DB::table('kategori_layanan')
            ->where('slug', 'akta-notaris-badan-usaha')
            ->value('id');

        if (!$idBadanUsaha) {
            throw new \Exception(
                'Kategori Badan Usaha belum ditemukan.'
            );
        }

        $jenisBadanUsaha = [
            [
                'Persekutuan Komanditer (CV)',
                'cv'
            ],
            [
                'Firma',
                'firma'
            ],
            [
                'Persekutuan Perdata',
                'persekutuan-perdata'
            ],
        ];

        foreach ($jenisBadanUsaha as $index => $item) {

            DB::table('kategori_layanan')->updateOrInsert(
                [
                    'slug' => 'akta-notaris-badan-usaha-' . $item[1]
                ],
                [
                    'nama' => $item[0],
                    'parent_id' => $idBadanUsaha,
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }


    }
}
