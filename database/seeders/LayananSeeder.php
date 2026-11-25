<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        // Cari kategori Akta PPAT
        $kategoriPPAT = DB::table('kategori_layanan')
            ->where('slug', 'akta-ppat')
            ->first();

        if (!$kategoriPPAT) {
            throw new \Exception(
                'Kategori Akta PPAT belum ditemukan.'
            );
        }

        // Daftar layanan PPAT
        $layananPPAT = [
            ['AJB', 'Akta Jual Beli (AJB)', 'ajb'],
            ['HIBAH', 'Akta Hibah (Hibah)', 'hibah'],
            ['APHB', 'Akta Pembagian Hak Bersama (APHB)', 'aphb'],
            ['APHT', 'Akta Pemberian Hak Tanggungan (APHT)', 'apht'],
            ['ATM', 'Akta Tukar Menukar (ATM)', 'atm'],
            ['APDP', 'Akta Pemasukan Dalam Perusahaan (APDP)', 'apdp'],
            ['HGB-HP', 'Akta Pemberian HGB/HP', 'pemberian-hgb-hp'],
            ['SKMHT', 'Akta Surat Kuasa Membebankan Hak Tanggungan (SKMHT)', 'skmht'],
        ];

        foreach ($layananPPAT as $index => $item) {
            DB::table('layanan')->updateOrInsert(
                ['kode' => $item[0]],
                [
                    'kategori_layanan_id' => $kategoriPPAT->id,
                    'nama' => $item[1],
                    'slug' => $item[2],
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }
        
        // =====================================
        // LAYANAN INSTANSI - BPN
        // =====================================

        $kategoriBPN = DB::table('kategori_layanan')
            ->where('slug', 'instansi-bpn')
            ->first();

        if (!$kategoriBPN) {
            throw new \Exception(
                'Kategori BPN belum ditemukan.'
            );
        }

        $layananBPN = [
            'Pengecekan Sertipikat',
            'Validasi Sertipikat',
            'Peralihan Hak',
            'Peralihan Hak - Waris',
            'Peralihan Hak - Lelang',
            'Roya',
            'Cessie',
            'Ganti Nama Pemegang Hak Tanggungan',
            'Merger Pemegang Hak Tanggungan',
            'Ganti Blanko Sertipikat Hilang',
            'Ganti Blanko Sertipikat Rusak',
            'Ganti Blanko Lama Analog Ke Sertipikat Elektronik',
            'Pencatatan Perpanjangan Hak Bersama Pada Hak Milik Satuan Rumah Susun',
            'Surat Keterangan Pendaftaran Tanah',
            'Izin Peralihan Hak (IPH)',
            'Pemecahan Sertipikat',
            'Pemisahan Sertipikat',
            'Penggabungan Sertipikat',
            'Pengukuran',
            'Ganti Nama atau Ganti Tanggal Lahir',
            'Pemekaran Wilayah',
            'Penghapusan Catatan BPHTB Terhutang',
            'Penghapusan Hak',
            'Perubahan Hak Rumah Tinggal',
            'Perubahan Hak Rumah Toko',
            'Penurunan Hak Dari SHM Ke SHGB',
            'Ganti Blanko',
            'Pengukuran Penataan Batas',
            'Blokir Sertipikat',
            'Cabut Blokir',
            'Pencatatan Sita dan Pengangkatan Sita',
            'Pengakuan Hak',
            'Pengukuran dan Pemetaan Kadastral',
            'Sertipikat Pengganti',
            'Permohonan SK',
            'Pendaftaran SK',
            'Pertimbangan Teknis Pertanahan',
            'Peta Analisis',
            'Wakaf',
        ];

        foreach ($layananBPN as $index => $nama) {

            $kode = 'BPN-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

                        DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriBPN->id,
                    'nama' => $nama,
                    'slug' => \Illuminate\Support\Str::slug($nama),
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }

        // =====================================
        // LAYANAN INSTANSI - BAPENDA
        // =====================================

        $kategoriBapenda = DB::table('kategori_layanan')
            ->where('slug', 'instansi-bapenda')
            ->first();

        if (!$kategoriBapenda) {
            throw new \Exception(
                'Kategori BAPENDA belum ditemukan.'
            );
        }

        $layananBapenda = [
            'Validasi BPHTB',
            'Penerbitan PBB',
            'Mutasi PBB',
            'Pemecahan PBB',
            'Penggabungan PBB',
        ];

        foreach ($layananBapenda as $index => $nama) {

            $kode = 'BAPENDA-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriBapenda->id,
                    'nama' => $nama,
                    'slug' => \Illuminate\Support\Str::slug($nama),
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }

        // =====================================
        // LAYANAN INSTANSI - KPP
        // =====================================

        $kategoriKPP = DB::table('kategori_layanan')
            ->where('slug', 'instansi-kantor-pajak-pratama-kpp')
            ->first();

        if (!$kategoriKPP) {
            throw new \Exception(
                'Kategori KPP belum ditemukan.'
            );
        }

        $layananKPP = [
            'Validasi PPh',
            'Pembuatan NPWP',
            'Penutupan NPWP',
        ];

        foreach ($layananKPP as $index => $nama) {

            $kode = 'KPP-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriKPP->id,
                    'nama' => $nama,
                    'slug' => \Illuminate\Support\Str::slug($nama),
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }

        // =====================================
        // LAYANAN INSTANSI - KEMENKUM RI
        // =====================================

        $kategoriKemenkum = DB::table('kategori_layanan')
            ->where('slug', 'instansi-kemenkum-ri')
            ->first();

        if (!$kategoriKemenkum) {
            throw new \Exception(
                'Kategori KEMENKUM RI belum ditemukan.'
            );
        }

        $layananKemenkum = [
            'Pengesahan Badan Hukum',
            'Perbaikan Data',
            'Buka Blokir',
            'Pelaporan Pemilik Manfaat',
            'Pelaporan RUPS Tahunan',
            'Berita Negara',
            'Cek Wasiat',
            'Daftar Wasiat',
            'Apostille',
        ];

        foreach ($layananKemenkum as $index => $nama) {

            $kode = 'KEMENKUM-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriKemenkum->id,
                    'nama' => $nama,
                    'slug' => \Illuminate\Support\Str::slug($nama),
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }


        // =====================================
        // LAYANAN INSTANSI - PERIJINAN
        // =====================================

        $kategoriPerijinan = DB::table('kategori_layanan')
            ->where('slug', 'instansi-perijinan')
            ->first();

        if (!$kategoriPerijinan) {
            throw new \Exception(
                'Kategori Perijinan belum ditemukan.'
            );
        }

        $layananPerijinan = [
            'NIB',
            'DPMPTSP',
            'PKKPR',
            'Andalalin',
            'Penerangan Jalan Umum (PJU)',
            'Damija',
            'Site Plan',
            'Zondir',
            'Rekom Jembatan',
            'Ijin Jembatan',
            'Pengesahan Dokumen Rencana Teknis (PDRT)',
            'Amdal/UKL-UPL',
            'PBG',
            'Pertelaan',
        ];

        foreach ($layananPerijinan as $index => $nama) {

            $kode = 'PERIJINAN-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriPerijinan->id,
                    'nama' => $nama,
                    'slug' => \Illuminate\Support\Str::slug($nama),
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }


        // =====================================
        // LAYANAN INSTANSI - DESA/KELURAHAN
        // =====================================

       $kategoriDesa = DB::table('kategori_layanan')
    ->where('slug', 'instansi-desakelurahan')
    ->first();

        if (!$kategoriDesa) {
            throw new \Exception(
                'Kategori Desa/Kelurahan belum ditemukan.'
            );
        }

        $layananDesa = [
            'Tiga Serangkai',
            'Letter C',
            'Surat Keterangan Riwayat Tanah (SKRT)',
            'Surat Keterangan Tidak Sengketa',
            'Surat Keterangan (Penyambung)',
            'Saksi Desa',
            'Sporadik',
            'Surat Pengantar Penerbitan PBB',
            'Surat Keterangan Beda Nama (PM-1)',
            'Surat Pernyataan Ahli Waris',
            'Ijin Warga',
        ];

        foreach ($layananDesa as $index => $nama) {

            $kode = 'DESA-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriDesa->id,
                    'nama' => $nama,
                    'slug' => \Illuminate\Support\Str::slug($nama),
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }


        // =====================================
        // LAYANAN INSTANSI - KECAMATAN
        // =====================================

        $kategoriKecamatan = DB::table('kategori_layanan')
            ->where('slug', 'instansi-kecamatan')
            ->first();

        if (!$kategoriKecamatan) {
            throw new \Exception(
                'Kategori Kecamatan belum ditemukan.'
            );
        }

        $layananKecamatan = [
            'Surat Pernyataan Ahli Waris',
            'Ijin Lingkungan',
        ];

        foreach ($layananKecamatan as $index => $nama) {

            $kode = 'KECAMATAN-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriKecamatan->id,
                    'nama' => $nama,
                    'slug' => \Illuminate\Support\Str::slug($nama),
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }

        // =====================================
        // LAYANAN PT PMDN DAN PT PMA
        // =====================================

        $jenisPT = [
            'pt-pmdn',
            'pt-pma',
        ];

        $daftarLayananPT = [
            'Pendirian',
            'Perubahan',
            'Pembubaran',
            'Merger',
            'Jual Beli Saham',
            'Hibah Saham',
            'Pemindahan Hak atas Saham',
            'Perbaikan Data',
            'Laporan RUPS Tahunan',
            'Laporan Pemilik Manfaat',
        ];

        foreach ($jenisPT as $jenis) {

            $kategori = DB::table('kategori_layanan')
                ->where(
                    'slug',
                    'akta-notaris-badan-hukum-' . $jenis
                )
                ->first();

            if (!$kategori) {
                throw new \Exception(
                    'Kategori ' . $jenis . ' belum ditemukan.'
                );
            }

            foreach ($daftarLayananPT as $index => $nama) {

                $kode = strtoupper($jenis) . '-' .
                    str_pad($index + 1, 3, '0', STR_PAD_LEFT);

                DB::table('layanan')->updateOrInsert(
                    ['kode' => $kode],
                    [
                        'kategori_layanan_id' => $kategori->id,
                        'nama' => $nama,
                        'slug' => \Illuminate\Support\Str::slug($nama),
                        'urutan' => $index + 1,
                        'aktif' => true,
                        'updated_at' => now(),
                    ]
                );
            }
        }

        // =====================================
        // LAYANAN AKTA NOTARIS - YAYASAN
        // =====================================

        $kategoriYayasan = DB::table('kategori_layanan')
            ->where('slug', 'akta-notaris-badan-hukum-yayasan')
            ->first();

        if (!$kategoriYayasan) {
            throw new \Exception(
                'Kategori Yayasan belum ditemukan.'
            );
        }

        $layananYayasan = [
            [
                'Pendirian Yayasan',
                'Pembuatan akta pendirian Yayasan.'
            ],
            [
                'Perubahan Anggaran Dasar',
                'Perubahan ketentuan anggaran dasar Yayasan.'
            ],
            [
                'Perubahan Pengurus',
                'Perubahan susunan pengurus Yayasan.'
            ],
            [
                'Perubahan Pembina',
                'Perubahan susunan pembina Yayasan.'
            ],
            [
                'Perubahan Pengawas',
                'Perubahan susunan pengawas Yayasan.'
            ],
            [
                'Perubahan Nama Yayasan',
                'Perubahan nama badan hukum Yayasan.'
            ],
            [
                'Perubahan Kedudukan',
                'Perubahan tempat kedudukan Yayasan.'
            ],
            [
                'Pembubaran Yayasan',
                'Pembuatan akta terkait pembubaran Yayasan.'
            ],
            [
                'Perbaikan Data Yayasan',
                'Perbaikan data administrasi Yayasan.'
            ],
        ];

        foreach ($layananYayasan as $index => $item) {

            $kode = 'YYS-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriYayasan->id,
                    'nama' => $item[0],
                    'slug' => \Illuminate\Support\Str::slug($item[0]),
                    'deskripsi' => $item[1],
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }

        // =====================================
        // LAYANAN AKTA NOTARIS - PERKUMPULAN
        // =====================================

        $kategoriPerkumpulan = DB::table('kategori_layanan')
            ->where('slug', 'akta-notaris-badan-hukum-perkumpulan')
            ->first();

        if (!$kategoriPerkumpulan) {
            throw new \Exception(
                'Kategori Perkumpulan belum ditemukan.'
            );
        }

        $layananPerkumpulan = [
            [
                'Pendirian Perkumpulan',
                'Pembuatan akta pendirian Perkumpulan.'
            ],
            [
                'Perubahan Anggaran Dasar',
                'Perubahan ketentuan anggaran dasar Perkumpulan.'
            ],
            [
                'Perubahan Pengurus',
                'Perubahan susunan pengurus Perkumpulan.'
            ],
            [
                'Perubahan Pengawas',
                'Perubahan susunan pengawas Perkumpulan.'
            ],
            [
                'Perubahan Nama Perkumpulan',
                'Perubahan nama badan hukum Perkumpulan.'
            ],
            [
                'Perubahan Kedudukan',
                'Perubahan tempat kedudukan Perkumpulan.'
            ],
            [
                'Perubahan Tujuan dan Kegiatan',
                'Perubahan tujuan dan kegiatan Perkumpulan.'
            ],
            [
                'Pembubaran Perkumpulan',
                'Pembuatan akta terkait pembubaran Perkumpulan.'
            ],
            [
                'Perbaikan Data Perkumpulan',
                'Perbaikan data administrasi Perkumpulan.'
            ],
        ];

        foreach ($layananPerkumpulan as $index => $item) {

            $kode = 'PRK-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriPerkumpulan->id,
                    'nama' => $item[0],
                    'slug' => \Illuminate\Support\Str::slug($item[0]),
                    'deskripsi' => $item[1],
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }

        // =====================================
        // LAYANAN KOPERASI (7 JENIS × 9 LAYANAN)
        // =====================================

        $jenisKoperasi = [
            'simpan-pinjam',
            'desa-merah-putih',
            'kelurahan-merah-putih',
            'konsumen',
            'produsen',
            'jasa',
            'pemasaran',
        ];

        $layananKoperasi = [
            'Pendirian Koperasi',
            'Perubahan Anggaran Dasar',
            'Perubahan Pengurus',
            'Perubahan Pengawas',
            'Perubahan Nama Koperasi',
            'Perubahan Kedudukan',
            'Penggabungan Koperasi',
            'Pembubaran Koperasi',
            'Perbaikan Data Koperasi',
        ];

        foreach ($jenisKoperasi as $jenis) {

            $kategori = DB::table('kategori_layanan')
                ->where(
                    'slug',
                    'akta-notaris-badan-hukum-koperasi-' . $jenis
                )
                ->first();

            if (!$kategori) {
                throw new \Exception(
                    'Kategori Koperasi tidak ditemukan: ' . $jenis
                );
            }

            foreach ($layananKoperasi as $index => $nama) {

                $kode = 'KOP-' . strtoupper($jenis)
                    . '-' . str_pad(
                        $index + 1,
                        2,
                        '0',
                        STR_PAD_LEFT
                    );

                DB::table('layanan')->updateOrInsert(
                    ['kode' => $kode],
                    [
                        'kategori_layanan_id' => $kategori->id,
                        'nama' => $nama,
                        'slug' => \Illuminate\Support\Str::slug($nama),
                        'urutan' => $index + 1,
                        'aktif' => true,
                        'updated_at' => now(),
                    ]
                );
            }
        }


        // =====================================
        // LAYANAN AKTA NOTARIS - BADAN USAHA
        // CV, FIRMA, PERSEKUTUAN PERDATA
        // =====================================

        $badanUsaha = [
            'cv' => [
                'kode' => 'CV',
                'layanan' => [
                    'Pendirian',
                    'Perubahan Anggaran Dasar',
                    'Perubahan Pengurus',
                    'Perubahan Sekutu',
                    'Perubahan Nama',
                    'Perubahan Kedudukan',
                    'Perubahan Kegiatan Usaha',
                    'Pembubaran',
                    'Perbaikan Data',
                ],
            ],
            'firma' => [
                'kode' => 'FIRMA',
                'layanan' => [
                    'Pendirian',
                    'Perubahan Anggaran Dasar',
                    'Perubahan Pengurus',
                    'Perubahan Sekutu',
                    'Perubahan Nama',
                    'Perubahan Kedudukan',
                    'Perubahan Kegiatan Usaha',
                    'Pembubaran',
                    'Perbaikan Data',
                ],
            ],
            'persekutuan-perdata' => [
                'kode' => 'PERDATA',
                'layanan' => [
                    'Pendirian',
                    'Perubahan Anggaran Dasar',
                    'Perubahan Pengurus',
                    'Perubahan Sekutu',
                    'Perubahan Nama',
                    'Perubahan Kedudukan',
                    'Perubahan Kegiatan Usaha',
                    'Pembubaran',
                    'Perbaikan Data',
                ],
            ],
        ];

        foreach ($badanUsaha as $jenis => $data) {

            $kategori = DB::table('kategori_layanan')
                ->where(
                    'slug',
                    'akta-notaris-badan-usaha-' . $jenis
                )
                ->first();

            if (!$kategori) {
                throw new \Exception(
                    'Kategori Badan Usaha belum ditemukan: ' . $jenis
                );
            }

            foreach ($data['layanan'] as $index => $nama) {

                $kode = $data['kode'] . '-' .
                    str_pad($index + 1, 3, '0', STR_PAD_LEFT);

                DB::table('layanan')->updateOrInsert(
                    ['kode' => $kode],
                    [
                        'kategori_layanan_id' => $kategori->id,
                        'nama' => $nama,
                        'slug' => \Illuminate\Support\Str::slug($nama),
                        'urutan' => $index + 1,
                        'aktif' => true,
                        'updated_at' => now(),
                    ]
                );
            }
        }

        // =====================================
        // AKTA NOTARIS - AKTA PERJANJIAN
        // =====================================

        $kategoriPerjanjian = DB::table('kategori_layanan')
            ->where('slug', 'akta-notaris-akta-perjanjian')
            ->first();

        if (!$kategoriPerjanjian) {
            throw new \Exception(
                'Kategori Akta Perjanjian belum ditemukan.'
            );
        }

        $layananPerjanjian = [
            'Addendum',
            'Cessie',
            'Dading',
            'Kesepakatan Bersama',
            'Perjanjian Keanggotaan',
            'Perjanjian Kerja',
            'Perjanjian Kontrak',
            'Perjanjian Kredit',
            'Perjanjian Kredit Investasi',
            'Perjanjian Kredit Modal Kerja',
            'Perjanjian Perpanjangan Kredit',
            'Perjanjian Perubahan Perjanjian Kredit',
            'Perjanjian Pinjam Meminjam',
            'Perjanjian Pinjaman',
            'Perjanjian Pinjaman Komersial',
            'Perjanjian Sindikasi',
            'Perjanjian Sewa Menyewa',
            'Perjanjian Sewa Menyewa Perusahaan',
            'Perjanjian Kawin',
            'Perjanjian Pengalihan Deviden',
            'Perjanjian Jaminan Perusahaan',
            'Perjanjian Penyerahan Jaminan dan Pemberian Kuasa',
            'Perjanjian Kerjasama Pengelolaan Lahan',
            'Perjanjian Kontrak Pembebasan Lahan',
            'Perjanjian Over Alih Garapan',
            'Perjanjian Pemberian Hak Pakai',
            'Perjanjian Pengikatan Jual Beli',
        ];

        foreach ($layananPerjanjian as $index => $nama) {

            $kode = 'PERJ-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriPerjanjian->id,
                    'nama' => $nama,
                    'slug' => \Illuminate\Support\Str::slug($nama),
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }


        // =====================================
        // AKTA NOTARIS - AKAD SYARIAH
        // =====================================

        $kategoriSyariah = DB::table('kategori_layanan')
            ->where('slug', 'akta-notaris-akad-syariah')
            ->first();

        if (!$kategoriSyariah) {
            throw new \Exception(
                'Kategori Akad Syariah belum ditemukan.'
            );
        }

        $layananSyariah = [
            'Akad Pembiayaan Murabahah',
            'Akad Pembiayaan Musyarakah',
            'Akad Pembiayaan Mudharabah',
            'Akad Pembiayaan Musyarakah Mutanaqisah',
            'Akad Ijarah dan IMBT',
            "Akad Pembiayaan Istishna'",
            'Akad Qardh',
            'Akad Wakalah bil Ujrah',
            'Akad Kafalah',
            'Akad Rahn',
        ];

        foreach ($layananSyariah as $index => $nama) {

            $kode = 'SYR-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriSyariah->id,
                    'nama' => $nama,
                    'slug' => \Illuminate\Support\Str::slug($nama),
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }

        // =====================================
        // AKTA NOTARIS - PERTANAHAN DAN PROPERTI
        // =====================================

        $kategoriPertanahan = DB::table('kategori_layanan')
            ->where(
                'slug',
                'akta-notaris-akta-pertanahan-dan-properti'
            )
            ->first();

        if (!$kategoriPertanahan) {
            throw new \Exception(
                'Kategori Akta Pertanahan dan Properti belum ditemukan.'
            );
        }

        $layananPertanahan = [
            'Jual Beli Bangunan dan Pengoperan Hak',
            'Jual Beli Atas Tanah Negara',
            'Jual Beli Rumah dan Pemindahan Hak',
            'Jual Beli Rumah dan Penyerahan Hak',
            'Pelepasan Hak Atas Tanah',
            'Pengikatan Hibah',
            'Pengoperan dan Penyerahan Hak',
            'Pengosongan',
            'Perjanjian Pemberian Hak Pakai',
            'Perjanjian Kerjasama Pengelolaan Lahan',
            'Perjanjian Kontrak Pembebasan Lahan',
            'Perjanjian Over Alih Garapan',
            'Perjanjian Pengikatan Jual Beli',
            'Pernyataan Penguasaan Fisik',
            'Jaminan Untuk Membeli Kembali',
        ];

        foreach ($layananPertanahan as $index => $nama) {

            $kode = 'TANAH-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriPertanahan->id,
                    'nama' => $nama,
                    'slug' => \Illuminate\Support\Str::slug($nama),
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }

        // =====================================
        // AKTA NOTARIS - KELUARGA DAN WARIS
        // =====================================

        $kategoriKeluargaWaris = DB::table('kategori_layanan')
            ->where(
                'slug',
                'akta-notaris-akta-keluarga-dan-waris'
            )
            ->first();

        if (!$kategoriKeluargaWaris) {
            throw new \Exception(
                'Kategori Akta Keluarga dan Waris belum ditemukan.'
            );
        }

        $layananKeluargaWaris = [
            'Akta Pembagian Harta Warisan (APHW)',
            'Keterangan Waris',
            'Perjanjian Kawin',
            'Pengikatan Hibah',
        ];

        foreach ($layananKeluargaWaris as $index => $nama) {

            $kode = 'WARIS-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriKeluargaWaris->id,
                    'nama' => $nama,
                    'slug' => \Illuminate\Support\Str::slug($nama),
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }

        // =====================================
        // AKTA NOTARIS - KUASA DAN PERNYATAAN
        // =====================================

        $kategoriKuasa = DB::table('kategori_layanan')
            ->where(
                'slug',
                'akta-notaris-kuasa-dan-pernyataan'
            )
            ->first();

        if (!$kategoriKuasa) {
            throw new \Exception(
                'Kategori Kuasa dan Pernyataan belum ditemukan.'
            );
        }

        $layananKuasa = [
            'Kuasa',
            'Kuasa Mengelola Perusahaan',
            'Kuasa Menjual',
            'Kuasa Membeli',
            'Kuasa Untuk Menjaminkan',
            'Pemberian Jaminan dan Kuasa',
            'Pengakuan Hutang',
            'Pernyataan',
            'Pernyataan Kesanggupan',
            'Pernyataan Menjual',
            'Pernyataan Penguasaan Fisik',
            'Persetujuan dan Kuasa',
            'Pembatalan',
        ];

        foreach ($layananKuasa as $index => $nama) {

            $kode = 'KUASA-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriKuasa->id,
                    'nama' => $nama,
                    'slug' => \Illuminate\Support\Str::slug($nama),
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }

        // =====================================
        // AKTA NOTARIS - LEGALISASI DAN WAARMERKING
        // =====================================

        $kategoriLegalisasi = DB::table('kategori_layanan')
            ->where('slug', 'akta-notaris-legalisasi-dan-waarmerking')
            ->first();

        if (!$kategoriLegalisasi) {
            throw new \Exception(
                'Kategori Legalisasi dan Waarmerking belum ditemukan.'
            );
        }

        $layananLegalisasi = [
            [
                'nama' => 'Legalisasi',
                'deskripsi' => 'Pengesahan tanda tangan pada surat di bawah tangan.',
            ],
            [
                'nama' => 'Waarmerking',
                'deskripsi' => 'Pembukuan surat di bawah tangan dalam buku daftar khusus.',
            ],
        ];

        foreach ($layananLegalisasi as $index => $item) {

            $kode = 'LEGAL-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriLegalisasi->id,
                    'nama' => $item['nama'],
                    'slug' => \Illuminate\Support\Str::slug($item['nama']),
                    'deskripsi' => $item['deskripsi'],
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }

        // =====================================
        // AKTA NOTARIS - LAYANAN NOTARIS LAINNYA
        // =====================================

        $kategoriNotarisLainnya = DB::table('kategori_layanan')
            ->where(
                'slug',
                'akta-notaris-layanan-notaris-lainnya'
            )
            ->first();

        if (!$kategoriNotarisLainnya) {
            throw new \Exception(
                'Kategori Layanan Notaris Lainnya belum ditemukan.'
            );
        }

        $layananNotarisLainnya = [
            'Addendum',
            'Cessie',
            'Dading',
            'Fidusia',
            'Inbreng',
            'Jaminan Pribadi',
            'Jaminan Untuk Membeli Kembali',
            'Kesepakatan Bersama',
            'Nominee',
            'Penarikan Undian',
            'Pengikatan Hibah',
            'SKMHT',
        ];

        foreach ($layananNotarisLainnya as $index => $nama) {

            $kode = 'NOTLAIN-' . str_pad(
                $index + 1,
                3,
                '0',
                STR_PAD_LEFT
            );

            DB::table('layanan')->updateOrInsert(
                ['kode' => $kode],
                [
                    'kategori_layanan_id' => $kategoriNotarisLainnya->id,
                    'nama' => $nama,
                    'slug' => \Illuminate\Support\Str::slug($nama),
                    'urutan' => $index + 1,
                    'aktif' => true,
                    'updated_at' => now(),
                ]
            );
        }


    }
}
