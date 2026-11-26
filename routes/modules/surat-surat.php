<?php

use Illuminate\Support\Facades\Route;

// SURAT-SURAT
// ========================================

// HALAMAN UTAMA SURAT-SURAT
Route::get('/surat-surat', function () {
    return view('pages.surat-surat.surat-surat');
})->name('surat-surat.index');

// ========================================
// SURAT KUASA
// ========================================

Route::get('/surat-surat/surat-kuasa', function () {
    return view('pages.surat-surat.surat-kuasa.surat-kuasa');
})->name('surat-surat.surat-kuasa');

// BPN
Route::get('/surat-surat/surat-kuasa/bpn', function () {
    return view('pages.surat-surat.surat-kuasa.bpn.surat-kuasa-bpn');
})->name('surat-surat.surat-kuasa.bpn');

// LAYANAN SURAT KUASA BPN
Route::prefix('surat-surat/surat-kuasa/bpn')
    ->name('surat-surat.surat-kuasa.bpn.')
    ->group(function () {

        Route::get('/pengecekan-sertipikat', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.pengecekan-sertipikat.surat-kuasa-pengecekan-sertipikat');
        })->name('pengecekan-sertipikat');

        Route::get('/peralihan-hak', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.peralihan-hak.surat-kuasa-peralihan-hak');
        })->name('peralihan-hak');

        Route::get('/peralihan-hak-waris', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.peralihan-hak-waris.surat-kuasa-peralihan-hak-waris');
        })->name('peralihan-hak-waris');

        Route::get('/peralihan-hak-lelang', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.peralihan-hak-lelang.surat-kuasa-peralihan-hak-lelang');
        })->name('peralihan-hak-lelang');

        Route::get('/roya', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.roya.surat-kuasa-roya');
        })->name('roya');

        Route::get('/cessie', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.cessie.surat-kuasa-cessie');
        })->name('cessie');

        Route::get('/ganti-nama-pemegang-hak-tanggungan', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.ganti-nama-pemegang-hak-tanggungan.surat-kuasa-ganti-nama-pemegang-hak-tanggungan');
        })->name('ganti-nama-pemegang-hak-tanggungan');

        Route::get('/ganti-blanko-sertipikat-hilang', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.ganti-blanko-sertipikat-hilang.surat-kuasa-ganti-blanko-sertipikat-hilang');
        })->name('ganti-blanko-sertipikat-hilang');

        Route::get('/ganti-blanko-sertipikat-rusak', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.ganti-blanko-sertipikat-rusak.surat-kuasa-ganti-blanko-sertipikat-rusak');
        })->name('ganti-blanko-sertipikat-rusak');

        Route::get('/ganti-blanko-lama-analog-sertipikat-elektronik', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.ganti-blanko-lama-analog-sertipikat-elektronik.surat-kuasa-ganti-blanko-lama-analog-ke-sertipikat-elektronik');
        })->name('ganti-blanko-lama-analog-sertipikat-elektronik');

        Route::get('/pencatatan-perpanjangan-hak-bersama-hak-milik-satuan-rumah-susun', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.pencatatan-perpanjangan-hak-bersama-hak-milik-satuan-rumah-susun.surat-kuasa-pencatatan-perpanjangan-hak-bersama-pada-hak-milik-satuan-rumah-susun');
        })->name('pencatatan-perpanjangan-hak-bersama-hak-milik-satuan-rumah-susun');

        Route::get('/surat-keterangan-pendaftaran-tanah', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.surat-keterangan-pendaftaran-tanah.surat-kuasa-surat-keterangan-pendaftaran-tanah-skpt');
        })->name('surat-keterangan-pendaftaran-tanah');

        Route::get('/izin-peralihan-hak', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.izin-peralihan-hak.surat-kuasa-izin-peralihan-hak-iph');
        })->name('izin-peralihan-hak');

        Route::get('/pemecahan-sertipikat', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.pemecahan-sertipikat.surat-kuasa-pemecahan-sertipikat');
        })->name('pemecahan-sertipikat');

        Route::get('/pemisahan-sertipikat', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.pemisahan-sertipikat.surat-kuasa-pemisahan-sertipikat');
        })->name('pemisahan-sertipikat');

        Route::get('/penggabungan-sertipikat', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.penggabungan-sertipikat.surat-kuasa-penggabungan-sertipikat');
        })->name('penggabungan-sertipikat');

        Route::get('/pengukuran', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.pengukuran.surat-kuasa-pengukuran');
        })->name('pengukuran');

        Route::get('/ganti-nama-ganti-tanggal-lahir', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.ganti-nama-ganti-tanggal-lahir.surat-kuasa-ganti-nama-atau-ganti-tanggal-lahir');
        })->name('ganti-nama-ganti-tanggal-lahir');

        Route::get('/pemekaran-wilayah', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.pemekaran-wilayah.surat-kuasa-pemekaran-wilayah');
        })->name('pemekaran-wilayah');

        Route::get('/penghapusan-catatan-bphtb-terhutang', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.penghapusan-catatan-bphtb-terhutang.surat-kuasa-penghapusan-catatan-bphtb-terhutang');
        })->name('penghapusan-catatan-bphtb-terhutang');

        Route::get('/penghapusan-hak', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.penghapusan-hak.surat-kuasa-penghapusan-hak');
        })->name('penghapusan-hak');

        Route::get('/perubahan-hak-rumah-tinggal', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.perubahan-hak-rumah-tinggal.surat-kuasa-perubahan-hak-rumah-tinggal');
        })->name('perubahan-hak-rumah-tinggal');

        Route::get('/perubahan-hak-rumah-toko', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.perubahan-hak-rumah-toko.surat-kuasa-perubahan-hak-rumah-toko');
        })->name('perubahan-hak-rumah-toko');

        Route::get('/penurunan-hak-shm-ke-shgb', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.penurunan-hak-shm-ke-shgb.surat-kuasa-penurunan-hak-dari-shm-ke-shgb');
        })->name('penurunan-hak-shm-ke-shgb');

        Route::get('/ganti-blanko', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.ganti-blanko.surat-kuasa-ganti-blanko');
        })->name('ganti-blanko');

        Route::get('/pengukuran-penataan-batas', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.pengukuran-penataan-batas.surat-kuasa-pengukuran-penataan-batas');
        })->name('pengukuran-penataan-batas');

        Route::get('/blokir-sertipikat', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.blokir-sertipikat.surat-kuasa-blokir-sertipikat');
        })->name('blokir-sertipikat');

        Route::get('/cabut-blokir', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.cabut-blokir.surat-kuasa-cabut-blokir');
        })->name('cabut-blokir');

        Route::get('/pencatatan-sita-pengangkatan-sita', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.pencatatan-sita-pengangkatan-sita.surat-kuasa-pencatatan-sita-dan-pengangkatan-sita');
        })->name('pencatatan-sita-pengangkatan-sita');

        Route::get('/pengakuan-hak', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.pengakuan-hak.surat-kuasa-pengakuan-hak');
        })->name('pengakuan-hak');

        Route::get('/pengukuran-pemetaan-kadastral', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.pengukuran-dan-pemetaan-kadastral.surat-kuasa-pengukuran-dan-pemetaan-kadastral');
        })->name('pengukuran-pemetaan-kadastral');

        Route::get('/sertipikat-pengganti', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.sertipikat-pengganti.surat-kuasa-sertipikat-pengganti');
        })->name('sertipikat-pengganti');

        Route::get('/permohonan-sk', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.permohonan-sk.surat-kuasa-permohonan-sk');
        })->name('permohonan-sk');

        Route::get('/pendaftaran-sk', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.pendaftaran-sk.surat-kuasa-pendaftaran-sk');
        })->name('pendaftaran-sk');

        Route::get('/pertimbangan-teknis-pertanahan', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.pertimbangan-teknis-pertanahan.surat-kuasa-pertimbangan-teknis-pertanahan');
        })->name('pertimbangan-teknis-pertanahan');

        Route::get('/peta-analisis', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.peta-analisis.surat-kuasa-peta-analisis');
        })->name('peta-analisis');

        Route::get('/wakaf', function () {
            return view('pages.surat-surat.surat-kuasa.bpn.wakaf.surat-kuasa-wakaf');
        })->name('wakaf');

    });

// DISPENDA / BAPENDA
Route::get('/surat-surat/surat-kuasa/dispenda-bapenda', function () {
    return view('pages.surat-surat.surat-kuasa.dispenda-bapenda.surat-kuasa-dispenda-bapenda');
})->name('surat-surat.surat-kuasa.dispenda-bapenda');

// LAYANAN SURAT KUASA DISPENDA / BAPENDA
Route::prefix('surat-surat/surat-kuasa/dispenda-bapenda')
    ->name('surat-surat.surat-kuasa.dispenda-bapenda.')
    ->group(function () {

        Route::get('/validasi-bphtb', function () {
            return view('pages.surat-surat.surat-kuasa.dispenda-bapenda.validasi-bphtb.surat-kuasa-validasi-bphtb');
        })->name('validasi-bphtb');

        Route::get('/penerbitan-pbb', function () {
            return view('pages.surat-surat.surat-kuasa.dispenda-bapenda.penerbitan-pbb.surat-kuasa-penerbitan-pbb');
        })->name('penerbitan-pbb');

        Route::get('/mutasi-pbb', function () {
            return view('pages.surat-surat.surat-kuasa.dispenda-bapenda.mutasi-pbb.surat-kuasa-mutasi-pbb');
        })->name('mutasi-pbb');

        Route::get('/pemecahan-pbb', function () {
            return view('pages.surat-surat.surat-kuasa.dispenda-bapenda.pemecahan-pbb.surat-kuasa-pemecahan-pbb');
        })->name('pemecahan-pbb');

        Route::get('/penggabungan-pbb', function () {
            return view('pages.surat-surat.surat-kuasa.dispenda-bapenda.penggabungan-pbb.surat-kuasa-penggabungan-pbb');
        })->name('penggabungan-pbb');

    });

// KANTOR PELAYANAN PAJAK (KPP)
Route::get('/surat-surat/surat-kuasa/kpp', function () {
    return view('pages.surat-surat.surat-kuasa.kpp.surat-kuasa-kpp');
})->name('surat-surat.surat-kuasa.kpp');

// LAYANAN VALIDASI PPh
Route::get('/surat-surat/surat-kuasa/kpp/validasi-pph', function () {
    return view('pages.surat-surat.surat-kuasa.kpp.validasi-pph.validasi-pph');
})->name('surat-surat.surat-kuasa.kpp.validasi-pph');

// LAYANAN PEMBUATAN NPWP
Route::get('/surat-surat/surat-kuasa/kpp/pembuatan-npwp', function () {
    return view('pages.surat-surat.surat-kuasa.kpp.pembuatan-npwp.pembuatan-npwp');
})->name('surat-surat.surat-kuasa.kpp.pembuatan-npwp');

// LAYANAN PENUTUPAN NPWP
Route::get('/surat-surat/surat-kuasa/kpp/penutupan-npwp', function () {
    return view('pages.surat-surat.surat-kuasa.kpp.penutupan-npwp.penutupan-npwp');
})->name('surat-surat.surat-kuasa.kpp.penutupan-npwp');

// PERIZINAN
Route::get('/surat-surat/surat-kuasa/perizinan', function () {
    return view('pages.surat-surat.surat-kuasa.perizinan.surat-kuasa-perizinan');
})->name('surat-surat.surat-kuasa.perizinan');

// LAYANAN SURAT KUASA PERIZINAN
Route::prefix('surat-surat/surat-kuasa/perizinan')
    ->name('surat-surat.surat-kuasa.perizinan.')
    ->group(function () {

        Route::get('/pkkpr', function () {
            return view('pages.surat-surat.surat-kuasa.perizinan.pkkpr.pkkpr');
        })->name('pkkpr');

        Route::get('/andalalin', function () {
            return view('pages.surat-surat.surat-kuasa.perizinan.andalalin.andalalin');
        })->name('andalalin');

        Route::get('/penerangan-jalan-umum', function () {
            return view('pages.surat-surat.surat-kuasa.perizinan.penerangan-jalan-umum.penerangan-jalan-umum-pju');
        })->name('penerangan-jalan-umum');

        Route::get('/damija', function () {
            return view('pages.surat-surat.surat-kuasa.perizinan.damija.damija');
        })->name('damija');

        Route::get('/site-plan', function () {
            return view('pages.surat-surat.surat-kuasa.perizinan.site-plan.site-plan');
        })->name('site-plan');

        Route::get('/zondir', function () {
            return view('pages.surat-surat.surat-kuasa.perizinan.zondir.zondir');
        })->name('zondir');

        Route::get('/rekom-jembatan', function () {
            return view('pages.surat-surat.surat-kuasa.perizinan.rekom-jembatan.rekom-jembatan');
        })->name('rekom-jembatan');

        Route::get('/ijin-jembatan', function () {
            return view('pages.surat-surat.surat-kuasa.perizinan.ijin-jembatan.ijin-jembatan');
        })->name('ijin-jembatan');

        Route::get('/pengesahan-dokumen-rencana-teknis', function () {
            return view('pages.surat-surat.surat-kuasa.perizinan.pengesahan-dokumen-rencana-teknis.pengesahan-dokumen-rencana-teknis-pdrt');
        })->name('pengesahan-dokumen-rencana-teknis');

        Route::get('/amdal-ukl-upl', function () {
            return view('pages.surat-surat.surat-kuasa.perizinan.amdal-ukl-upl.amdal-ukl-upl');
        })->name('amdal-ukl-upl');

        Route::get('/pbg', function () {
            return view('pages.surat-surat.surat-kuasa.perizinan.pbg.pbg');
        })->name('pbg');

        Route::get('/pertelaan', function () {
            return view('pages.surat-surat.surat-kuasa.perizinan.pertelaan.pertelaan');
        })->name('pertelaan');

    });

// ========================================
// SURAT PERNYATAAN
// ========================================

Route::get('/surat-surat/surat-pernyataan', function () {
    return view('pages.surat-surat.surat-pernyataan.surat-pernyataan');
})->name('surat-surat.surat-pernyataan');

// LAYANAN SURAT PERNYATAAN
Route::prefix('surat-surat/surat-pernyataan')
    ->name('surat-surat.surat-pernyataan.')
    ->group(function () {

        Route::get('/domisili-usaha', function () {
            return view('pages.surat-surat.surat-pernyataan.domisili-usaha.surat-pernyataan-domisili-usaha');
        })->name('domisili-usaha');

        Route::get('/setor-modal', function () {
            return view('pages.surat-surat.surat-pernyataan.setor-modal.surat-pernyataan-setor-modal');
        })->name('setor-modal');

        Route::get('/pemilik-manfaat', function () {
            return view('pages.surat-surat.surat-pernyataan.pemilik-manfaat.surat-pernyataan-pemilik-manfaat');
        })->name('pemilik-manfaat');

        Route::get('/menjual', function () {
            return view('pages.surat-surat.surat-pernyataan.menjual.surat-pernyataan-menjual');
        })->name('menjual');

        Route::get('/membeli', function () {
            return view('pages.surat-surat.surat-pernyataan.membeli.surat-pernyataan-membeli');
        })->name('membeli');

        Route::get('/kekurangan-luas', function () {
            return view('pages.surat-surat.surat-pernyataan.kekurangan-luas.surat-pernyataan-kekurangan-luas');
        })->name('kekurangan-luas');

        Route::get('/kelebihan-luas', function () {
            return view('pages.surat-surat.surat-pernyataan.kelebihan-luas.surat-pernyataan-kelebihan-luas');
        })->name('kelebihan-luas');

        Route::get('/kekurangan-bayar-bphtb', function () {
            return view('pages.surat-surat.surat-pernyataan.kekurangan-bayar-bphtb.surat-pernyataan-kekurangan-bayar-bphtb');
        })->name('kekurangan-bayar-bphtb');

        Route::get('/belum-menikah', function () {
            return view('pages.surat-surat.surat-pernyataan.belum-menikah.surat-pernyataan-belum-menikah');
        })->name('belum-menikah');

        Route::get('/bukan-harta-bersama', function () {
            return view('pages.surat-surat.surat-pernyataan.bukan-harta-bersama.surat-pernyataan-bukan-harta-bersama');
        })->name('bukan-harta-bersama');

        Route::get('/harta-pribadi', function () {
            return view('pages.surat-surat.surat-pernyataan.harta-pribadi.surat-pernyataan-harta-pribadi');
        })->name('harta-pribadi');

    });

// ========================================
// SURAT-SURAT LAINNYA
// ========================================

Route::get('/surat-surat/covernote', function () {
    return view('pages.surat-surat.covernote.covernote');
})->name('surat-surat.covernote');

Route::get('/surat-surat/sidik-jari', function () {
    return view('pages.surat-surat.sidik-jari.sidik-jari');
})->name('surat-surat.sidik-jari');

Route::get('/surat-surat/surat-keluar', function () {
    return view('pages.surat-surat.surat-keluar.surat-keluar');
})->name('surat-surat.surat-keluar');

Route::get('/surat-surat/surat-masuk', function () {
    return view('pages.surat-surat.surat-masuk.surat-masuk');
})->name('surat-surat.surat-masuk');

Route::get('/surat-surat/surat-tugas', function () {
    return view('pages.surat-surat.surat-tugas.surat-tugas');
})->name('surat-surat.surat-tugas');

Route::get('/surat-surat/permohonan-kerjasama', function () {
    return view('pages.surat-surat.surat-permohonan-kerjasama.surat-permohonan-kerjasama');
})->name('surat-surat.permohonan-kerjasama');

Route::get('/surat-surat/permohonan-buka-blokir', function () {
    return view('pages.surat-surat.surat-permohonan-buka-blokir.surat-permohonan-buka-blokir');
})->name('surat-surat.permohonan-buka-blokir');

Route::get('/surat-surat/surat-penawaran', function () {
    return view('pages.surat-surat.surat-penawaran.surat-penawaran');
})->name('surat-surat.surat-penawaran');
