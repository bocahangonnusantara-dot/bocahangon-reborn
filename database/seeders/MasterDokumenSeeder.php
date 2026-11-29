<?php

namespace Database\Seeders;

use App\Models\MasterDokumen;
use App\Models\MasterDokumenRiwayat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MasterDokumenSeeder extends Seeder
{
    public function run(): void
    {
        /* =========================================
           01. PENGGUNA PEMBUAT DATA AWAL
        ========================================= */

        $userId = (int) env('MASTER_DOKUMEN_SEED_USER_ID', 0);

        $pengguna = User::find($userId);

        if (!$pengguna) {
            throw new RuntimeException(
                'Pengguna pembuat Master Dokumen belum ditentukan.'
            );
        }

        /* =========================================
           02. DAFTAR MASTER DOKUMEN
        ========================================= */

        $daftarDokumen = [

            // IDENTITAS

            ['Kartu Tanda Penduduk', 'KTP', 'lembar'],
            ['Kartu Keluarga', 'KK', 'lembar'],
            ['Nomor Pokok Wajib Pajak', 'NPWP', 'lembar'],
            ['Paspor', null, 'buah'],
            ['Kartu Izin Tinggal Terbatas', 'KITAS', 'buah'],
            ['Kartu Izin Tinggal Tetap', 'KITAP', 'buah'],
            ['Akta Kelahiran', null, 'lembar'],
            ['Akta Kematian', null, 'lembar'],
            ['Buku Nikah', null, 'buah'],
            ['Akta Perkawinan', null, 'lembar'],
            ['Akta Perceraian', null, 'lembar'],
            ['Kartu Identitas Anak', 'KIA', 'buah'],


            // PERTANAHAN

            ['Sertipikat Hak Milik', 'SHM', 'berkas'],
            ['Sertipikat Hak Guna Bangunan', 'SHGB', 'berkas'],
            ['Sertipikat Hak Guna Usaha', 'SHGU', 'berkas'],
            ['Sertipikat Hak Pakai', 'SHP', 'berkas'],
            ['Sertipikat Hak Pengelolaan', 'HPL', 'berkas'],
            ['Sertipikat Hak Milik atas Satuan Rumah Susun', 'SHMSRS', 'berkas'],
            ['Girik', null, 'lembar'],
            ['Letter C', null, 'lembar'],
            ['Petok D', null, 'lembar'],
            ['Surat Ukur', 'SU', 'lembar'],
            ['Peta Bidang Tanah', 'PBT', 'lembar'],
            ['Surat Keterangan Tanah', 'SKT', 'lembar'],
            ['Surat Keterangan Riwayat Tanah', null, 'berkas'],
            ['Surat Keterangan Tidak Sengketa', null, 'lembar'],
            ['Surat Pernyataan Penguasaan Fisik Bidang Tanah', null, 'lembar'],
            ['Surat Keterangan Pendaftaran Tanah', 'SKPT', 'lembar'],


            // BANGUNAN

            ['Izin Mendirikan Bangunan', 'IMB', 'berkas'],
            ['Persetujuan Bangunan Gedung', 'PBG', 'berkas'],
            ['Sertifikat Laik Fungsi', 'SLF', 'berkas'],
            ['Gambar Bangunan', null, 'berkas'],


            // PERPAJAKAN

            ['Surat Pemberitahuan Pajak Terutang PBB', 'SPPT PBB', 'lembar'],
            ['Surat Tanda Terima Setoran PBB', 'STTS PBB', 'lembar'],
            ['Bukti Pembayaran PBB', null, 'lembar'],
            ['Surat Setoran Pajak Daerah BPHTB', 'SSPD BPHTB', 'berkas'],
            ['Bukti Pembayaran BPHTB', null, 'lembar'],
            ['Bukti Pembayaran PPh', null, 'lembar'],
            ['Validasi BPHTB', null, 'lembar'],
            ['Validasi PPh', null, 'lembar'],


            // BADAN HUKUM DAN BADAN USAHA

            ['Akta Pendirian', null, 'berkas'],
            ['Akta Perubahan', null, 'berkas'],
            ['Akta Pernyataan Keputusan Rapat', 'PKR', 'berkas'],
            ['Akta Jual Beli Saham', null, 'berkas'],
            ['SK Pengesahan Badan Hukum', null, 'berkas'],
            ['SK Persetujuan Perubahan Anggaran Dasar', null, 'berkas'],
            ['Surat Penerimaan Pemberitahuan Perubahan Anggaran Dasar', null, 'berkas'],
            ['Surat Penerimaan Pemberitahuan Perubahan Data Perseroan', null, 'berkas'],
            ['Nomor Induk Berusaha', 'NIB', 'berkas'],
            ['Sertifikat Standar', null, 'berkas'],
            ['Izin Usaha', null, 'berkas'],
            ['Daftar Pemegang Saham', 'DPS', 'berkas'],
            ['Risalah Rapat Umum Pemegang Saham', 'RUPS', 'berkas'],


            // AKTA NOTARIS

            ['Akta Perjanjian Pengikatan Jual Beli', 'PPJB', 'berkas'],
            ['Akta Kuasa', null, 'berkas'],
            ['Akta Pengakuan Utang', null, 'berkas'],
            ['Akta Perjanjian Kredit', null, 'berkas'],
            ['Akta Jaminan Fidusia', null, 'berkas'],
            ['Akta Pelepasan Hak', null, 'berkas'],
            ['Akta Wasiat', null, 'berkas'],
            ['Akta Sewa Menyewa', null, 'berkas'],
            ['Akta Perjanjian Perkawinan', null, 'berkas'],


            // AKTA PPAT

            ['Akta Jual Beli', 'AJB', 'berkas'],
            ['Akta Hibah', null, 'berkas'],
            ['Akta Pembagian Hak Bersama', 'APHB', 'berkas'],
            ['Akta Pemberian Hak Tanggungan', 'APHT', 'berkas'],
            ['Surat Kuasa Membebankan Hak Tanggungan', 'SKMHT', 'berkas'],
            ['Akta Tukar Menukar', null, 'berkas'],
            ['Akta Pemasukan ke Dalam Perusahaan', null, 'berkas'],
            ['Akta Pemberian Hak Guna Bangunan atas Tanah Hak Milik', null, 'berkas'],
            ['Akta Pemberian Hak Pakai atas Tanah Hak Milik', null, 'berkas'],


            // KEWARISAN

            ['Surat Keterangan Waris', 'SKW', 'berkas'],
            ['Akta Keterangan Hak Mewaris', null, 'berkas'],
            ['Surat Pernyataan Ahli Waris', null, 'lembar'],
            ['Surat Kuasa Ahli Waris', null, 'lembar'],
            ['Penetapan Ahli Waris', null, 'berkas'],
            ['Surat Pernyataan Pembagian Waris', null, 'lembar'],


            // PERBANKAN

            ['Surat Persetujuan Kredit', null, 'berkas'],
            ['Perjanjian Kredit', 'PK', 'berkas'],
            ['Sertipikat Hak Tanggungan', 'SHT', 'berkas'],
            ['Sertifikat Jaminan Fidusia', 'SJF', 'berkas'],
            ['Surat Roya', null, 'lembar'],
            ['Surat Keterangan Lunas', null, 'lembar'],
            ['Surat Kuasa Bank', null, 'lembar'],
            ['Cover Note', null, 'lembar'],


            // DOKUMEN PENDUKUNG

            ['Surat Kuasa', null, 'lembar'],
            ['Surat Pernyataan', null, 'lembar'],
            ['Surat Persetujuan Suami/Istri', null, 'lembar'],
            ['Surat Keterangan Domisili', null, 'lembar'],
            ['Surat Pengantar', null, 'lembar'],
            ['Surat Permohonan', null, 'lembar'],
            ['Surat Perjanjian', null, 'berkas'],
            ['Surat Keterangan', null, 'lembar'],
            ['Kwitansi', null, 'lembar'],
            ['Bukti Transfer', null, 'lembar'],
            ['Bukti Pembayaran', null, 'lembar'],

        ];


        /* =========================================
           03. PENYIMPANAN MASTER DOKUMEN
        ========================================= */

        $hasil = DB::transaction(function () use (
            $daftarDokumen,
            $pengguna
        ) {

            $jumlahBaru = 0;
            $jumlahDilewati = 0;

            foreach ($daftarDokumen as $data) {

                $namaDokumen = trim($data[0]);

                $masterDokumen = MasterDokumen::firstOrCreate(
                    [
                        'nama_dokumen' => $namaDokumen,
                    ],
                    [
                        'singkatan' => $data[1],
                        'satuan_default' => $data[2],
                        'user_id' => $pengguna->id,
                    ]
                );

                if (!$masterDokumen->wasRecentlyCreated) {

                    $jumlahDilewati++;

                    continue;
                }


                /* =========================================
                   04. RIWAYAT PEMBUATAN
                ========================================= */

                MasterDokumenRiwayat::create([
                    'master_dokumen_id' => $masterDokumen->id,
                    'jenis_aktivitas' => 'buat',
                    'data_sebelum' => null,
                    'data_sesudah' => $masterDokumen->getAttributes(),
                    'user_id' => $pengguna->id,
                    'nama_pengguna' => $pengguna->name,
                    'created_at' => now(),
                ]);

                $jumlahBaru++;
            }

            return [
                'baru' => $jumlahBaru,
                'dilewati' => $jumlahDilewati,
            ];

        }, 5);


        /* =========================================
           05. INFORMASI HASIL SEEDER
        ========================================= */

        $this->command->info(
            'Seeder Master Dokumen berhasil.'
        );

        $this->command->info(
            'Dokumen baru: ' . $hasil['baru']
        );

        $this->command->info(
            'Dokumen dilewati: ' . $hasil['dilewati']
        );

        $this->command->info(
            'Total Master Dokumen: ' . MasterDokumen::count()
        );
    }
}