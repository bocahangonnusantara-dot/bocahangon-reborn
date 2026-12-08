<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\NotaryPpatProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ClientIndividualController;
use App\Http\Controllers\KlienBadanHukumController;
use App\Http\Controllers\RekananNotarisPpatController;
use App\Http\Controllers\RekananBankController;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\EstimasiBiayaController;
use App\Http\Controllers\OrderPekerjaanController;
use App\Http\Controllers\ReferensiKlienController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\KwitansiController;
use App\Http\Controllers\TandaTerimaController;
use App\Http\Controllers\SerahTerimaController;
use App\Http\Controllers\MasterDokumenController;
use App\Http\Controllers\PembukuanAsetController;
use App\Http\Controllers\PembukuanAkunModalController;
use App\Http\Controllers\PembukuanAkunPemasukanController;
use App\Http\Controllers\PembukuanAkunPengeluaranController;
use App\Http\Controllers\PembukuanAkunHutangController;
use App\Http\Controllers\PembukuanAkunPiutangController;
use App\Http\Controllers\PembukuanDataHutangController;
use App\Http\Controllers\PembukuanDataPiutangController;


// AUTENTIKASI

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// HALAMAN INTERNAL (WAJIB LOGIN)
Route::middleware('auth')->group(function () {
    // BERANDA
    Route::get('/', [\App\Http\Controllers\BerandaController::class, 'index'])->name('beranda');
    // INPUT DATA
    Route::view('/input-data', 'input-data.index')->name('input-data');

    // NOTARIS & PPAT
    Route::post('/input-data/notaris-ppat/simpan-bagian', [NotaryPpatProfileController::class, 'storeSection'])->name('notaris-ppat.simpan-bagian');
    Route::get('/input-data/notaris-ppat/sertifikat', [NotaryPpatProfileController::class, 'certificates'])->name('notaris-ppat.sertifikat.index');
    Route::post('/input-data/notaris-ppat/sertifikat', [NotaryPpatProfileController::class, 'storeCertificate'])->name('notaris-ppat.sertifikat.store');
    Route::delete('/input-data/notaris-ppat/sertifikat/{certificate}', [NotaryPpatProfileController::class, 'deleteCertificate'])->name('notaris-ppat.sertifikat.destroy');
    Route::put('/input-data/notaris-ppat/sertifikat/{certificate}', [NotaryPpatProfileController::class, 'updateCertificate'])->name('notaris-ppat.sertifikat.update');
    Route::get('/input-data/notaris-ppat/educations', [NotaryPpatProfileController::class, 'educations'])->name('notaris-ppat.educations.index');
    Route::post('/input-data/notaris-ppat/educations', [NotaryPpatProfileController::class, 'storeEducation'])->name('notaris-ppat.educations.store');
    Route::post('/input-data/notaris-ppat/educations/{education}', [NotaryPpatProfileController::class, 'updateEducation'])->name('notaris-ppat.educations.update');
    Route::delete('/input-data/notaris-ppat/educations/{education}', [NotaryPpatProfileController::class, 'deleteEducation'])->name('notaris-ppat.educations.destroy');
    Route::get('/input-data/notaris-ppat/work-experiences', [NotaryPpatProfileController::class, 'workExperiences'])->name('notaris-ppat.work-experiences.index');
    Route::post('/input-data/notaris-ppat/work-experiences', [NotaryPpatProfileController::class, 'storeWorkExperience'])->name('notaris-ppat.work-experiences.store');
    Route::post('/input-data/notaris-ppat/work-experiences/{experience}', [NotaryPpatProfileController::class, 'updateWorkExperience'])->name('notaris-ppat.work-experiences.update');
    Route::delete('/input-data/notaris-ppat/work-experiences/{experience}', [NotaryPpatProfileController::class, 'deleteWorkExperience'])->name('notaris-ppat.work-experiences.destroy');
    Route::get('/input-data/notaris-ppat/bank-partners', [NotaryPpatProfileController::class, 'bankPartners'])->name('notaris-ppat.bank-partners.index');
    Route::post('/input-data/notaris-ppat/bank-partners', [NotaryPpatProfileController::class, 'storeBankPartner'])->name('notaris-ppat.bank-partners.store');
    Route::post('/input-data/notaris-ppat/bank-partners/{partner}', [NotaryPpatProfileController::class, 'updateBankPartner'])->name('notaris-ppat.bank-partners.update');
    Route::delete('/input-data/notaris-ppat/bank-partners/{partner}', [NotaryPpatProfileController::class, 'deleteBankPartner'])->name('notaris-ppat.bank-partners.destroy');
    Route::get('/input-data/notaris-ppat', [NotaryPpatProfileController::class, 'index'])->name('input-data.notaris-ppat');
    Route::post('/input-data/notaris-ppat/simpan', [NotaryPpatProfileController::class, 'store'])->name('notaris-ppat.simpan');
    Route::get('/input-data/notaris-ppat/profile', [NotaryPpatProfileController::class, 'profile'])->name('notaris-ppat.profile');

    // KARYAWAN
    Route::get('/input-data/karyawan', [EmployeeController::class, 'index'])->name('input-data.karyawan');
    Route::get('/input-data/karyawan/create', [EmployeeController::class, 'create'])->name('input-data.karyawan.create');
    Route::post('/input-data/karyawan', [EmployeeController::class, 'store'])->name('input-data.karyawan.store');
    Route::get('/input-data/karyawan/{employee}', [EmployeeController::class, 'show'])->name('input-data.karyawan.show');
    Route::get('/input-data/karyawan/{employee}/edit', [EmployeeController::class, 'edit'])->name('input-data.karyawan.edit');
    Route::put('/input-data/karyawan/{employee}', [EmployeeController::class, 'update'])->name('input-data.karyawan.update');
    Route::delete('/input-data/karyawan/{employee}', [EmployeeController::class, 'destroy'])->name('input-data.karyawan.destroy');
    Route::get('/input-data/karyawan/{employee}/print', [EmployeeController::class, 'print'])->name('input-data.karyawan.print');
    Route::get('/input-data/karyawan/{employee}/photo', [EmployeeController::class, 'photo'])->name('input-data.karyawan.photo');

    // KLIEN PERORANGAN
    Route::get('/input-data/klien-perorangan', [ClientIndividualController::class, 'index'])->name('input-data.klien-perorangan');
    Route::get('/input-data/klien-perorangan/create', [ClientIndividualController::class, 'create'])->name('input-data.klien-perorangan.create');
    Route::post('/input-data/klien-perorangan', [ClientIndividualController::class, 'store'])->name('input-data.klien-perorangan.store');
    Route::get('/input-data/klien-perorangan/{client}', [ClientIndividualController::class, 'show'])->name('input-data.klien-perorangan.show');
    Route::get('/input-data/klien-perorangan/{client}/edit', [ClientIndividualController::class, 'edit'])->name('input-data.klien-perorangan.edit');
    Route::put('/input-data/klien-perorangan/{client}', [ClientIndividualController::class, 'update'])->name('input-data.klien-perorangan.update');
    Route::delete('/input-data/klien-perorangan/{client}', [ClientIndividualController::class, 'destroy'])->name('input-data.klien-perorangan.destroy');
    Route::get('/input-data/klien-perorangan/{client}/document', [ClientIndividualController::class, 'document'])->name('input-data.klien-perorangan.document');
    Route::get('/input-data/klien-perorangan/{client}/print', [ClientIndividualController::class, 'print'])->name('input-data.klien-perorangan.print');

    // KLIEN BADAN HUKUM
    Route::get('/input-data/klien-badan-hukum', [KlienBadanHukumController::class, 'index'])->name('input-data.klien-badan-hukum');
    Route::get('/input-data/klien-badan-hukum/create', [KlienBadanHukumController::class, 'create'])->name('input-data.klien-badan-hukum.create');
    Route::post('/input-data/klien-badan-hukum', [KlienBadanHukumController::class, 'store'])->name('input-data.klien-badan-hukum.store');
    Route::get('/input-data/klien-badan-hukum/{client}', [KlienBadanHukumController::class, 'show'])->name('input-data.klien-badan-hukum.show');
    Route::get('/input-data/klien-badan-hukum/{client}/document/{kind}/{record}/{field}', [KlienBadanHukumController::class, 'document'])->name('input-data.klien-badan-hukum.document');
    Route::get('/input-data/klien-badan-hukum/{client}/edit', [KlienBadanHukumController::class, 'edit'])->name('input-data.klien-badan-hukum.edit');
    Route::put('/input-data/klien-badan-hukum/{client}', [KlienBadanHukumController::class, 'update'])->name('input-data.klien-badan-hukum.update');
    Route::delete('/input-data/klien-badan-hukum/{client}', [KlienBadanHukumController::class, 'destroy'])->name('input-data.klien-badan-hukum.destroy');
        // ==========================================
    // REFERENSI KLIEN
    // ESTIMASI BIAYA DAN BUAT ORDER
    // ==========================================

    Route::get(
        '/referensi/klien',
        [ReferensiKlienController::class, 'index']
    )->name('referensi.klien');
    // REKANAN NOTARIS & PPAT
    Route::get('/input-data/rekanan-notaris-ppat', [RekananNotarisPpatController::class, 'index'])->name('input-data.rekanan-notaris-ppat');
    Route::get('/input-data/rekanan-notaris-ppat/create', [RekananNotarisPpatController::class, 'create'])->name('input-data.rekanan-notaris-ppat.create');
    Route::post('/input-data/rekanan-notaris-ppat', [RekananNotarisPpatController::class, 'store'])->name('input-data.rekanan-notaris-ppat.store');
    Route::get('/input-data/rekanan-notaris-ppat/{rekanan}', [RekananNotarisPpatController::class, 'show'])->name('input-data.rekanan-notaris-ppat.show');
    Route::get('/input-data/rekanan-notaris-ppat/{rekanan}/edit', [RekananNotarisPpatController::class, 'edit'])->name('input-data.rekanan-notaris-ppat.edit');
    Route::put('/input-data/rekanan-notaris-ppat/{rekanan}', [RekananNotarisPpatController::class, 'update'])->name('input-data.rekanan-notaris-ppat.update');
    Route::delete('/input-data/rekanan-notaris-ppat/{rekanan}', [RekananNotarisPpatController::class, 'destroy'])->name('input-data.rekanan-notaris-ppat.destroy');
    
    // ==========================================
    // REKANAN BANK / LEMBAGA KEUANGAN
    // ==========================================

    Route::get('/input-data/rekanan-bank', [RekananBankController::class, 'index'])->name('input-data.rekanan-bank');
    Route::get('/input-data/rekanan-bank/create', [RekananBankController::class, 'create'])->name('rekanan-bank.create');
    Route::post('/input-data/rekanan-bank', [RekananBankController::class, 'store'] )->name('input-data.rekanan-bank.store');
    Route::get('/input-data/rekanan-bank/{id}', [RekananBankController::class, 'show'])->name('input-data.rekanan-bank.show');
    Route::get('/input-data/rekanan-bank/{id}/edit', [RekananBankController::class, 'edit'])->name('input-data.rekanan-bank.edit');
    Route::put('/input-data/rekanan-bank/{id}', [RekananBankController::class, 'update'])->name('input-data.rekanan-bank.update');
    Route::delete('/input-data/rekanan-bank/{id}', [RekananBankController::class, 'destroy'])->name('input-data.rekanan-bank.destroy');

    
    // ==========================================
    // MASTER LAYANAN
    // ==========================================

    Route::view('/layanan', 'layanan.index')->name('layanan');
    Route::get('/layanan/master-dokumen/{layananId}/{dokumen?}', [\App\Http\Controllers\MasterAktaM1Controller::class, 'show'])
        ->whereNumber('layananId')->whereIn('dokumen', ['minuta','salinan','sidik-jari'])->name('layanan.master-akta-m1');
    Route::post('/layanan/akta-drafts', [\App\Http\Controllers\AktaDraftController::class, 'store'])->middleware('auth')->name('layanan.akta-drafts.store');
    Route::get('/layanan/akta-drafts', [\App\Http\Controllers\AktaDraftController::class, 'index'])->middleware('auth')->name('layanan.akta-drafts.index');
    
    Route::delete('/layanan/akta-drafts/{uuid}', [\App\Http\Controllers\AktaDraftController::class, 'destroy'])->middleware('auth')->whereUuid('uuid')->name('layanan.akta-drafts.destroy');
    
    Route::get('/layanan/akta-drafts/{uuid}', [\App\Http\Controllers\AktaDraftController::class, 'show'])->middleware('auth')->whereUuid('uuid')->name('layanan.akta-drafts.show');
    Route::get('/layanan/akta-drafts/{uuid}/readiness', [\App\Http\Controllers\AktaDraftController::class, 'readiness'])->middleware('auth')->whereUuid('uuid')->name('layanan.akta-drafts.readiness');
    Route::post('/layanan/akta-drafts/{uuid}/word', [\App\Http\Controllers\AktaDraftController::class, 'word'])->middleware('auth')->whereUuid('uuid')->name('layanan.akta-drafts.word');
    Route::post('/layanan/akta-drafts/{uuid}/documents/revision', [\App\Http\Controllers\AktaDraftController::class, 'uploadRevision'])->middleware('auth')->whereUuid('uuid')->name('layanan.akta-drafts.documents.revision');
    Route::post('/layanan/akta-drafts/{uuid}/documents/{documentUuid}/print-ready', [\App\Http\Controllers\AktaDraftController::class, 'printReady'])->middleware('auth')->whereUuid(['uuid','documentUuid'])->name('layanan.akta-drafts.documents.print-ready');
    Route::get('/layanan/akta-drafts/{uuid}/documents/{documentUuid}/word', [\App\Http\Controllers\AktaDraftController::class, 'downloadWord'])->middleware('auth')->whereUuid(['uuid','documentUuid'])->name('layanan.akta-drafts.documents.word');
    Route::get('/layanan/akta-drafts/{uuid}/edit', [\App\Http\Controllers\AktaDraftController::class, 'edit'])->middleware('auth')->whereUuid('uuid')->name('layanan.akta-drafts.edit');
    Route::put('/layanan/akta-drafts/{uuid}', [\App\Http\Controllers\AktaDraftController::class, 'update'])->middleware('auth')->whereUuid('uuid')->name('layanan.akta-drafts.update');


    // ==========================================
    // SUBMENU MASTER LAYANAN
    // ==========================================

    Route::view('/layanan/akta-notaris', 'layanan.akta-notaris.index')->name('layanan.akta-notaris');
    Route::view('/layanan/akta-ppat', 'layanan.akta-ppat.index')->name('layanan.akta-ppat');
    Route::view('/layanan/instansi', 'layanan.instansi.index')->name('layanan.instansi');
    
Route::get('/layanan/akta-notaris/badan-hukum', function () {

    $badanHukum = \Illuminate\Support\Facades\DB::table('kategori_layanan')
        ->where('parent_id', 2)
        ->orderBy('id')
        ->get();

    return view('layanan.akta-notaris.badan-hukum', compact('badanHukum'));

})->name('layanan.akta-notaris.badan-hukum');

    
Route::get('/layanan/akta-notaris/badan-hukum/pt', function () {

    $jenisPT = \Illuminate\Support\Facades\DB::table('kategori_layanan')
        ->where('parent_id', 20)
        ->orderBy('id')
        ->get();

    return view('layanan.akta-notaris.badan-hukum.pt', compact('jenisPT'));

})->name('layanan.akta-notaris.badan-hukum.pt');


Route::get('/layanan/akta-notaris/badan-hukum/pt/pmdn', function () {

    $layananPt = DB::table('layanan')
        ->where('kategori_layanan_id', 24)
        ->orderBy('id')
        ->get();

    return view(
        'layanan.akta-notaris.badan-hukum.pt-layanan',
        [
            'jenisPt' => 'PT PMDN',
            'layananPt' => $layananPt
        ]
    );

});

Route::get('/layanan/akta-notaris/badan-hukum/pt/pma', function () {

    $layananPt = DB::table('layanan')
        ->where('kategori_layanan_id', 25)
        ->orderBy('id')
        ->get();

    return view(
        'layanan.akta-notaris.badan-hukum.pt-layanan',
        [
            'jenisPt' => 'PT PMA',
            'layananPt' => $layananPt
        ]
    );

});


    Route::get('/layanan/akta-notaris/badan-hukum/yayasan', function () {

    $layananYayasan = DB::table('layanan')
        ->where('kategori_layanan_id', 21)
        ->orderBy('id')
        ->get();

    return view(
        'layanan.akta-notaris.badan-hukum.yayasan',
        compact('layananYayasan')
    );

});
    
    Route::get('/layanan/akta-notaris/badan-hukum/perkumpulan', function () {

    $layananPerkumpulan = DB::table('layanan')
        ->where('kategori_layanan_id', 22)
        ->orderBy('id')
        ->get();

    return view(
        'layanan.akta-notaris.badan-hukum.perkumpulan',
        compact('layananPerkumpulan')
    );

});
    

// ==========================================
// KOPERASI - DAFTAR JENIS
// ==========================================

Route::get(
    '/layanan/akta-notaris/badan-hukum/koperasi',
    function () {

        $jenisKoperasi = DB::table('kategori_layanan')
            ->where('parent_id', 23)
            ->orderBy('id')
            ->get(['id', 'nama', 'slug']);

        return view(
            'layanan.akta-notaris.badan-hukum.koperasi',
            compact('jenisKoperasi')
        );
    }
)->name('layanan.akta-notaris.badan-hukum.koperasi');


// ==========================================
// KOPERASI - DAFTAR LAYANAN PER JENIS
// ==========================================

Route::get(
    '/layanan/akta-notaris/badan-hukum/koperasi/{jenis}',
    function ($jenis) {

        $kategori = DB::table('kategori_layanan')
            ->where('slug', 'akta-notaris-badan-hukum-koperasi-' . $jenis)
            ->where('parent_id', 23)
            ->first();

        abort_unless($kategori, 404);

        $layanan = DB::table('layanan')
            ->where('kategori_layanan_id', $kategori->id)
            ->orderBy('id')
            ->get();

        $namaKoperasi = $kategori->nama;
        $jenisKoperasi = $jenis;

        return view(
            'layanan.akta-notaris.badan-hukum.koperasi-jenis',
            compact('namaKoperasi', 'jenisKoperasi', 'layanan')
        );
    }
)->name('layanan.akta-notaris.badan-hukum.koperasi.jenis');




Route::get(
    '/layanan/akta-notaris/badan-usaha',
    function () {

        $badanUsaha = DB::table('kategori_layanan')
            ->where('parent_id', 3)
            ->orderBy('id')
            ->get(['id', 'nama', 'slug']);

        return view(
            'layanan.akta-notaris.badan-usaha.index',
            compact('badanUsaha')
        );
    }
)->name('layanan.akta-notaris.badan-usaha');


Route::get(
    '/layanan/akta-notaris/badan-usaha/cv',
    function () {

        $layanan = DB::table('layanan')
            ->where('kategori_layanan_id', 33)
            ->orderBy('id')
            ->get();

        return view(
            'layanan.akta-notaris.badan-usaha.cv',
            compact('layanan')
        );
    }
)->name('layanan.akta-notaris.badan-usaha.cv');


Route::get(
    '/layanan/akta-notaris/badan-usaha/firma',
    function () {

        $layanan = DB::table('layanan')
            ->where('kategori_layanan_id', 34)
            ->orderBy('id')
            ->get();

        return view(
            'layanan.akta-notaris.badan-usaha.firma',
            compact('layanan')
        );
    }
)->name('layanan.akta-notaris.badan-usaha.firma');


Route::get(
    '/layanan/akta-notaris/badan-usaha/persekutuan-perdata',
    function () {

        $layanan = DB::table('layanan')
            ->where('kategori_layanan_id', 35)
            ->orderBy('id')
            ->get();

        return view(
            'layanan.akta-notaris.badan-usaha.persekutuan-perdata',
            compact('layanan')
        );
    }
)->name('layanan.akta-notaris.badan-usaha.persekutuan-perdata');

/*
|--------------------------------------------------------------------------
| AKTA PERJANJIAN
|--------------------------------------------------------------------------
*/


Route::get(
    '/layanan/akta-notaris/akta-perjanjian',
    function () {

        $aktaPerjanjian = DB::table('layanan')
            ->where('kategori_layanan_id', 4)
            ->orderBy('id')
            ->get(['id', 'nama', 'slug']);

        return view(
            'layanan.akta-notaris.akta-perjanjian.index',
            compact('aktaPerjanjian')
        );
    }
)->name('layanan.akta-notaris.akta-perjanjian');

/*
|--------------------------------------------------------------------------
| AKAD SYARIAH
|--------------------------------------------------------------------------
*/
Route::get(
    '/layanan/akta-notaris/akad-syariah',
    function () {

        $layanan = DB::table('layanan')
            ->where('kategori_layanan_id', 5)
            ->orderBy('id')
            ->get(['id', 'nama', 'slug']);

        return view(
            'layanan.akta-notaris.akad-syariah.index',
            compact('layanan')
        );
    }
)->name('layanan.akta-notaris.akad-syariah');


/*
|--------------------------------------------------------------------------
| AKTA PERTANAHAN DAN PROPERTI
|--------------------------------------------------------------------------
*/

Route::get(
    '/layanan/akta-notaris/akta-pertanahan-properti',
    function () {

        $aktaPertanahan = \Illuminate\Support\Facades\DB::table('layanan')
            ->where('kategori_layanan_id', 6)
            ->orderBy('id')
            ->get(['id', 'nama', 'slug']);

        return view(
            'layanan.akta-notaris.akta-pertanahan-properti.index',
            [
                'judul' => 'Akta Pertanahan dan Properti',
                'aktaPertanahan' => $aktaPertanahan
            ]
        );
    }
)->name('layanan.akta-notaris.akta-pertanahan-properti');




/*
|--------------------------------------------------------------------------
| AKTA KELUARGA DAN WARIS
|--------------------------------------------------------------------------
*/

Route::get(
    '/layanan/akta-notaris/akta-keluarga-waris',
    function () {

        $aktaKeluargaWaris = \Illuminate\Support\Facades\DB::table('layanan')
            ->where('kategori_layanan_id', 7)
            ->orderBy('id')
            ->get(['id', 'nama', 'slug']);

        return view(
            'layanan.akta-notaris.akta-keluarga-waris.index',
            [
                'judul' => 'Akta Keluarga dan Waris',
                'aktaKeluargaWaris' => $aktaKeluargaWaris
            ]
        );
    }
)->name('layanan.akta-notaris.akta-keluarga-waris');



/*
|--------------------------------------------------------------------------
| KUASA DAN PERNYATAAN
|--------------------------------------------------------------------------
*/

Route::get(
    '/layanan/akta-notaris/kuasa-pernyataan',
    function () {

        $daftarLayanan = \Illuminate\Support\Facades\DB::table('layanan')
            ->where('kategori_layanan_id', 8)
            ->orderBy('id')
            ->get(['id', 'nama', 'slug']);

        return view(
            'layanan.akta-notaris.kuasa-pernyataan.index',
            compact('daftarLayanan')
        );
    }
)->name('layanan.akta-notaris.kuasa-pernyataan');


/*
|--------------------------------------------------------------------------
| LEGALISASI DAN WAARMERKING
|--------------------------------------------------------------------------
*/

Route::get(
    '/layanan/akta-notaris/legalisasi-waarmerking',
    function () {

        $daftarLayanan = DB::table('layanan')
            ->where('kategori_layanan_id', 9)
            ->orderBy('id')
            ->get();

        return view(
            'layanan.akta-notaris.legalisasi-waarmerking.index',
            compact('daftarLayanan')
        );
    }
)->name('layanan.akta-notaris.legalisasi-waarmerking');


/*
|--------------------------------------------------------------------------
| LAYANAN NOTARIS LAINNYA
|--------------------------------------------------------------------------
*/

Route::get(
    '/layanan/akta-notaris/layanan-lainnya',
    function () {

        $daftarLayanan = \Illuminate\Support\Facades\DB::table('layanan')
            ->where('kategori_layanan_id', 10)
            ->orderBy('id')
            ->get(['id', 'nama', 'slug']);

        return view(
            'layanan.akta-notaris.layanan-lainnya.index',
            compact('daftarLayanan')
        );
    }
)->name('layanan.akta-notaris.layanan-lainnya');


/*
|--------------------------------------------------------------------------
| LAYANAN AKTA PPAT
|--------------------------------------------------------------------------
*/

Route::get(
    '/layanan/akta-ppat',
    function () {

        // Ambil kategori Akta PPAT
        $kategori = DB::table('kategori_layanan')
            ->where('slug', 'akta-ppat')
            ->firstOrFail();

        // Ambil layanan Akta PPAT dari database
        $layananPPAT = DB::table('layanan')
            ->where('kategori_layanan_id', $kategori->id)
            ->orderBy('id')
            ->get();

        // Kirim data ke Blade
        return view(
            'layanan.akta-ppat.index',
            compact('layananPPAT')
        );
    }
)->name('layanan.akta-ppat');


/*
|--------------------------------------------------------------------------
| LAYANAN INSTANSI
|--------------------------------------------------------------------------
*/

Route::get(
    '/layanan/instansi/bpn',
    function () {

        // Ambil kategori BPN dari database
        $kategori = DB::table('kategori_layanan')
            ->where('slug', 'instansi-bpn')
            ->firstOrFail();

        // Ambil daftar layanan BPN
        $layananBPN = DB::table('layanan')
            ->where('kategori_layanan_id', $kategori->id)
            ->orderBy('id')
            ->get();

        // Kirim data ke Blade BPN
        return view(
            'layanan.instansi.bpn',
            compact('layananBPN')
        );

    }
)->name('layanan.instansi.bpn');



Route::get(
    '/layanan/instansi/bapenda',
    function () {

        $kategori = DB::table('kategori_layanan')
            ->where('slug', 'instansi-bapenda')
            ->first();

        $layananBapenda = collect();

        if ($kategori) {
            $layananBapenda = DB::table('layanan')
                ->where('kategori_layanan_id', $kategori->id)
                ->orderBy('kode')
                ->get();
        }

        return view(
            'layanan.instansi.bapenda',
            compact('layananBapenda')
        );
    }
)->name('layanan.instansi.bapenda');



/*
|--------------------------------------------------------------------------
| LAYANAN INSTANSI - KPP
|--------------------------------------------------------------------------
*/

Route::get(
    '/layanan/instansi/kpp',
    function () {

        $kategori = DB::table('kategori_layanan')
            ->where('slug', 'instansi-kantor-pajak-pratama-kpp')
            ->first();

        $layananKPP = collect();

        if ($kategori) {
            $layananKPP = DB::table('layanan')
                ->where('kategori_layanan_id', $kategori->id)
                ->orderBy('kode')
                ->get();
        }

        return view(
            'layanan.instansi.kpp',
            compact('layananKPP')
        );
    }
)->name('layanan.instansi.kpp');



/*
|--------------------------------------------------------------------------
| LAYANAN INSTANSI - KEMENKUM RI
|--------------------------------------------------------------------------
*/

Route::get(
    '/layanan/instansi/kemenkum',
    function () {

        $kategori = DB::table('kategori_layanan')
            ->where('slug', 'instansi-kemenkum-ri')
            ->first();

        $layananKemenkum = collect();

        if ($kategori) {
            $layananKemenkum = DB::table('layanan')
                ->where('kategori_layanan_id', $kategori->id)
                ->orderBy('kode')
                ->get();
        }

        return view(
            'layanan.instansi.kemenkum',
            compact('layananKemenkum')
        );
    }
)->name('layanan.instansi.kemenkum');


/*
|--------------------------------------------------------------------------
| LAYANAN INSTANSI - PERIJINAN
|--------------------------------------------------------------------------
*/

Route::get(
    '/layanan/instansi/perijinan',
    function () {

        $kategori = DB::table('kategori_layanan')
            ->where('slug', 'instansi-perijinan')
            ->first();

        $layananPerijinan = collect();

        if ($kategori) {
            $layananPerijinan = DB::table('layanan')
                ->where('kategori_layanan_id', $kategori->id)
                ->orderBy('kode')
                ->get();
        }

        return view(
            'layanan.instansi.perijinan',
            compact('layananPerijinan')
        );
    }
)->name('layanan.instansi.perijinan');


/*
|--------------------------------------------------------------------------
| LAYANAN INSTANSI - DESA/KELURAHAN
|--------------------------------------------------------------------------
*/

Route::get(
    '/layanan/instansi/desa-kelurahan',
    function () {

        $layananDesa = DB::table('layanan')
            ->where('kategori_layanan_id', 18)
            ->orderBy('id')
            ->get();

        return view(
            'layanan.instansi.desa-kelurahan',
            compact('layananDesa')
        );
    }
)->name('layanan.instansi.desa-kelurahan');




/*
|--------------------------------------------------------------------------
| LAYANAN INSTANSI - KECAMATAN
|--------------------------------------------------------------------------
*/

Route::get(
    '/layanan/instansi/kecamatan',
    function () {

        $layananKecamatan = DB::table('layanan')
            ->where('kategori_layanan_id', 19)
            ->orderBy('id')
            ->get();

        return view(
            'layanan.instansi.kecamatan',
            compact('layananKecamatan')
        );
    }
)->name('layanan.instansi.kecamatan');


    // ==========================================
    // DASHBOARD ORDER
    // ==========================================

    Route::get('/order', function () {
        return view('order.index');
    })->name('order');


/*
|--------------------------------------------------------------------------
| DASHBOARD ESTIMASI BIAYA
|--------------------------------------------------------------------------
*/

Route::get(
    '/order/estimasi-biaya',
    [EstimasiBiayaController::class, 'index']
)->name('order.estimasi-biaya');


/*
|--------------------------------------------------------------------------
| TAMBAH ESTIMASI BIAYA
|--------------------------------------------------------------------------
*/

Route::get(
    '/order/estimasi-biaya/tambah',
    function () {

        $kategoriLayanan = DB::table('kategori_layanan')
            ->where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get([
                'id',
                'nama',
                'slug',
                'parent_id'
            ]);

        $daftarLayanan = DB::table('layanan')
            ->where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get([
                'id',
                'kode',
                'nama',
                'kategori_layanan_id'
            ]);

        return view(
            'order.estimasi-biaya.create',
            compact(
                'kategoriLayanan',
                'daftarLayanan'
            )
        );
    }
)->name('order.estimasi-biaya.create');


Route::post(
    '/order/estimasi-biaya',
    [EstimasiBiayaController::class, 'store']
)->name('order.estimasi-biaya.store');

/*
|--------------------------------------------------------------------------
| PREVIEW ESTIMASI BIAYA
|--------------------------------------------------------------------------
*/

Route::get(
    '/order/estimasi-biaya/{id}/preview',
    [EstimasiBiayaController::class, 'preview']
)->whereNumber('id')
  ->name('order.estimasi-biaya.preview');

  /*
|--------------------------------------------------------------------------
| UNDUH PDF ESTIMASI BIAYA
|--------------------------------------------------------------------------
*/

Route::get(
    '/order/estimasi-biaya/{id}/pdf',
    [EstimasiBiayaController::class, 'downloadPdf']
)->whereNumber('id')
  ->name('order.estimasi-biaya.pdf');

/*
|--------------------------------------------------------------------------
| DETAIL ESTIMASI BIAYA
|--------------------------------------------------------------------------
*/

Route::get(
    '/order/estimasi-biaya/{id}',
    [EstimasiBiayaController::class, 'show']
)->whereNumber('id')
  ->name('order.estimasi-biaya.show');


/*
|--------------------------------------------------------------------------
| EDIT ESTIMASI BIAYA
|--------------------------------------------------------------------------
*/

Route::get(
    '/order/estimasi-biaya/{id}/edit',
    [EstimasiBiayaController::class, 'edit']
)->whereNumber('id')
  ->name('order.estimasi-biaya.edit');


/*
|--------------------------------------------------------------------------
| UPDATE ESTIMASI BIAYA
|--------------------------------------------------------------------------
*/

Route::put(
    '/order/estimasi-biaya/{id}',
    [EstimasiBiayaController::class, 'update']
)->whereNumber('id')
  ->name('order.estimasi-biaya.update');

/*
|--------------------------------------------------------------------------
| KEPUTUSAN KLIEN - PERUBAHAN STATUS ESTIMASI
|--------------------------------------------------------------------------
*/

Route::patch(
    '/order/estimasi-biaya/{id}/status',
    [EstimasiBiayaController::class, 'updateStatus']
)->whereNumber('id')
  ->name('order.estimasi-biaya.update-status');


/*
|--------------------------------------------------------------------------
| HAPUS SEMENTARA ESTIMASI BIAYA
|--------------------------------------------------------------------------
*/

Route::delete(
    '/order/estimasi-biaya/{id}',
    [EstimasiBiayaController::class, 'destroy']
)->whereNumber('id')
  ->name('order.estimasi-biaya.destroy');


/*
|--------------------------------------------------------------------------
| ARSIP ESTIMASI BIAYA
|--------------------------------------------------------------------------
*/

Route::get(
    '/order/estimasi-biaya/arsip',
    [EstimasiBiayaController::class, 'arsip']
)->name('order.estimasi-biaya.arsip');


/*
|--------------------------------------------------------------------------
| PULIHKAN ESTIMASI BIAYA DARI ARSIP
|--------------------------------------------------------------------------
*/

Route::patch(
    '/order/estimasi-biaya/{id}/restore',
    [EstimasiBiayaController::class, 'restore']
)->whereNumber('id')
  ->name('order.estimasi-biaya.restore');

/*
|--------------------------------------------------------------------------
| BUAT ORDER
|--------------------------------------------------------------------------
*/

// DASHBOARD BUAT ORDER

Route::get(
    '/order/buat-order',
    [OrderPekerjaanController::class, 'index']
)->name('order.buat-order');


// FORMULIR BUAT ORDER

Route::get(
    '/order/buat-order/tambah',
    [OrderPekerjaanController::class, 'create']
)->name('order.buat-order.create');

Route::post('/order/buat-order',
    [OrderPekerjaanController::class, 'store']
)->name('order.buat-order.store');

Route::get('/order/buat-order/{id}',
    [OrderPekerjaanController::class, 'show']
)->whereNumber('id')->name('order.buat-order.show');

// EDIT ORDER PEKERJAAN

Route::get('/order/buat-order/{id}/edit', [OrderPekerjaanController::class, 'edit'])
    ->whereNumber('id')
    ->name('order.buat-order.edit');


// UPDATE ORDER PEKERJAAN

Route::put('/order/buat-order/{id}', [OrderPekerjaanController::class, 'update'])
    ->whereNumber('id')
    ->name('order.buat-order.update');


// HAPUS ORDER PEKERJAAN

Route::delete('/order/buat-order/{id}', [OrderPekerjaanController::class, 'destroy'])
    ->whereNumber('id')
    ->name('order.buat-order.destroy');

    // ARSIP ORDER PEKERJAAN

Route::get('/order/buat-order/arsip', [OrderPekerjaanController::class, 'arsip'])
    ->name('order.buat-order.arsip');


// PULIHKAN ORDER PEKERJAAN

Route::patch('/order/buat-order/{id}/restore', [OrderPekerjaanController::class, 'restore'])
    ->whereNumber('id')
    ->name('order.buat-order.restore');

/*
|--------------------------------------------------------------------------
| INVOICE
|--------------------------------------------------------------------------
*/

// ==========================================
// DASHBOARD INVOICE
// ==========================================

Route::get(
    '/order/invoice',
    [InvoiceController::class, 'index']
)->name('order.invoice');


// ==========================================
// BUAT INVOICE BERDASARKAN ORDER PEKERJAAN
// ==========================================

Route::get('/order/invoice/buat/{id}', [
    InvoiceController::class,
    'create'
])
    ->whereNumber('id')
    ->name('order.invoice.create');


// ==========================================
// SIMPAN INVOICE
// ==========================================

Route::post(
    '/order/invoice',
    [InvoiceController::class, 'store']
)->name('order.invoice.store');

// ==========================================
// DETAIL INVOICE
// ==========================================

Route::get('/order/invoice/{id}', [
    InvoiceController::class,
    'show'
])
    ->whereNumber('id')
    ->name('order.invoice.show');

    // ==========================================
// PREVIEW INVOICE
// ==========================================

Route::get(
    '/order/invoice/{id}/preview',
    [InvoiceController::class, 'preview']
)
    ->whereNumber('id')
    ->name('order.invoice.preview');

    /*
|--------------------------------------------------------------------------
| UNDUH PDF INVOICE
|--------------------------------------------------------------------------
*/

Route::get(
    '/order/invoice/{id}/pdf',
    [InvoiceController::class, 'downloadPdf']
)
    ->whereNumber('id')
    ->name('order.invoice.pdf');

    // ==========================================
// EDIT INVOICE
// ==========================================

Route::get(
    '/order/invoice/{id}/edit',
    [InvoiceController::class, 'edit']
)
    ->whereNumber('id')
    ->name('order.invoice.edit');

// ==========================================
// UPDATE INVOICE
// ==========================================

Route::put(
    '/order/invoice/{id}',
    [InvoiceController::class, 'update']
)
    ->whereNumber('id')
    ->name('order.invoice.update');
    // ==========================================
// HAPUS INVOICE
// ==========================================

Route::delete(
    '/order/invoice/{id}',
    [InvoiceController::class, 'destroy']
)
    ->whereNumber('id')
    ->name('order.invoice.destroy');

    // ==========================================
// ARSIP INVOICE
// ==========================================

Route::get(
    '/order/invoice/arsip',
    [InvoiceController::class, 'arsip']
)
    ->name('order.invoice.arsip');

    Route::patch('/order/invoice/{id}/restore', [InvoiceController::class, 'restore'])
    ->whereNumber('id')
    ->name('order.invoice.restore');

    // ==========================================
// DASHBOARD KWITANSI
// ==========================================

Route::get(
    '/order/kwitansi',
    [KwitansiController::class, 'index']
)->middleware('auth')->name('order.kwitansi');

// ==========================================
// FORM BUAT KWITANSI
// ==========================================

Route::get(
    '/order/kwitansi/{invoiceId}/tambah',
    [KwitansiController::class, 'create']
)->middleware('auth')
 ->whereNumber('invoiceId')
 ->name('order.kwitansi.create');

 // ==========================================
// SIMPAN KWITANSI
// ==========================================

Route::post(
    '/order/kwitansi/{invoiceId}',
    [KwitansiController::class, 'store']
)->middleware('auth')
 ->whereNumber('invoiceId')
 ->name('order.kwitansi.store');

 // ==========================================
// DETAIL KWITANSI
// ==========================================

Route::get(
    '/order/kwitansi/{kwitansiId}',
    [KwitansiController::class, 'show']
)->middleware('auth')
 ->whereNumber('kwitansiId')
 ->name('order.kwitansi.show');

 // ==========================================
// PREVIEW KWITANSI
// ==========================================

Route::get(
    '/order/kwitansi/{kwitansiId}/preview',
    [KwitansiController::class, 'preview']
)->middleware('auth')
 ->whereNumber('kwitansiId')
 ->name('order.kwitansi.preview');


// ==========================================
// UNDUH PDF KWITANSI
// ==========================================

Route::get(
    '/order/kwitansi/{kwitansiId}/pdf',
    [KwitansiController::class, 'downloadPdf']
)->middleware('auth')
 ->whereNumber('kwitansiId')
 ->name('order.kwitansi.pdf');

 // ==========================================
// FORM EDIT KWITANSI
// ==========================================

Route::get(
    '/order/kwitansi/{kwitansiId}/edit',
    [KwitansiController::class, 'edit']
)->middleware('auth')
 ->whereNumber('kwitansiId')
 ->name('order.kwitansi.edit');

// ==========================================
// UPDATE KWITANSI
// ==========================================

Route::put(
    '/order/kwitansi/{kwitansiId}',
    [KwitansiController::class, 'update']
)->middleware('auth')
 ->whereNumber('kwitansiId')
 ->name('order.kwitansi.update');

 // ==========================================
// BATALKAN KWITANSI
// ==========================================

Route::patch(
    '/order/kwitansi/{kwitansiId}/batalkan',
    [KwitansiController::class, 'batalkan']
)->middleware('auth')
 ->whereNumber('kwitansiId')
 ->name('order.kwitansi.batalkan');
 /*
|--------------------------------------------------------------------------
| MASTER DOKUMEN
|--------------------------------------------------------------------------
*/

Route::prefix('order/master-dokumen')
    ->name('order.master-dokumen')
    ->group(function () {

        // DAFTAR MASTER DOKUMEN

        Route::get(
            '/',
            [MasterDokumenController::class, 'index']
        )->name('');


        // FORM TAMBAH MASTER DOKUMEN

        Route::get(
            '/tambah',
            [MasterDokumenController::class, 'create']
        )->name('.create');


        // SIMPAN MASTER DOKUMEN

        Route::post(
            '/',
            [MasterDokumenController::class, 'store']
        )->name('.store');


        // REFERENSI MASTER DOKUMEN

        Route::get(
            '/referensi',
            [MasterDokumenController::class, 'referensi']
        )->name('.referensi');


        // QUICK ADD MASTER DOKUMEN

        Route::post(
            '/quick-add',
            [MasterDokumenController::class, 'quickStore']
        )->name('.quick-store');


        // FORM EDIT MASTER DOKUMEN

        Route::get(
            '/{masterDokumenId}/edit',
            [MasterDokumenController::class, 'edit']
        )->whereNumber('masterDokumenId')
         ->name('.edit');


        // UPDATE MASTER DOKUMEN

        Route::put(
            '/{masterDokumenId}',
            [MasterDokumenController::class, 'update']
        )->whereNumber('masterDokumenId')
         ->name('.update');

    });
/*
|--------------------------------------------------------------------------
| TANDA TERIMA
|--------------------------------------------------------------------------
*/

Route::prefix('order/tanda-terima')
    ->name('order.tanda-terima')
    ->group(function () {

        // DASHBOARD TANDA TERIMA

        Route::get(
            '/',
            [TandaTerimaController::class, 'index']
        )->name('');


        // FORM BUAT TANDA TERIMA

        Route::get(
            '/tambah',
            [TandaTerimaController::class, 'create']
        )->name('.create');


        // SIMPAN TANDA TERIMA

        Route::post(
            '/',
            [TandaTerimaController::class, 'store']
        )->name('.store');


        // DETAIL TANDA TERIMA

        Route::get(
            '/{tandaTerimaId}',
            [TandaTerimaController::class, 'show']
        )->whereNumber('tandaTerimaId')
         ->name('.show');


        // FORM EDIT TANDA TERIMA

        Route::get(
            '/{tandaTerimaId}/edit',
            [TandaTerimaController::class, 'edit']
        )->whereNumber('tandaTerimaId')
         ->name('.edit');


        // UPDATE TANDA TERIMA

        Route::put(
            '/{tandaTerimaId}',
            [TandaTerimaController::class, 'update']
        )->whereNumber('tandaTerimaId')
         ->name('.update');


        // HAPUS TANDA TERIMA

        Route::delete(
            '/{tandaTerimaId}',
            [TandaTerimaController::class, 'destroy']
        )->whereNumber('tandaTerimaId')
         ->name('.destroy');


        // PREVIEW TANDA TERIMA

        Route::get(
            '/{tandaTerimaId}/preview',
            [TandaTerimaController::class, 'preview']
        )->whereNumber('tandaTerimaId')
         ->name('.preview');


        // UNDUH PDF TANDA TERIMA

        Route::get(
            '/{tandaTerimaId}/pdf',
            [TandaTerimaController::class, 'downloadPdf']
        )->whereNumber('tandaTerimaId')
         ->name('.pdf');

    });
/*
|--------------------------------------------------------------------------
| ORDER - SERAH TERIMA
|--------------------------------------------------------------------------
*/

Route::prefix('order/serah-terima')
    ->name('order.serah-terima')
    ->group(function () {

        // DASHBOARD SERAH TERIMA

        Route::get(
            '/',
            [SerahTerimaController::class, 'index']
        )->name('');


        // FORM BUAT SERAH TERIMA

        Route::get(
            '/tambah',
            [SerahTerimaController::class, 'create']
        )->name('.create');


        // SIMPAN SERAH TERIMA

        Route::post(
            '/',
            [SerahTerimaController::class, 'store']
        )->name('.store');


        // DETAIL SERAH TERIMA

        Route::get(
            '/{serahTerimaId}',
            [SerahTerimaController::class, 'show']
        )->whereNumber('serahTerimaId')
         ->name('.show');


        // FORM EDIT SERAH TERIMA

        Route::get(
            '/{serahTerimaId}/edit',
            [SerahTerimaController::class, 'edit']
        )->whereNumber('serahTerimaId')
         ->name('.edit');


        // UPDATE SERAH TERIMA

        Route::put(
            '/{serahTerimaId}',
            [SerahTerimaController::class, 'update']
        )->whereNumber('serahTerimaId')
         ->name('.update');


        // HAPUS SERAH TERIMA

        Route::delete(
            '/{serahTerimaId}',
            [SerahTerimaController::class, 'destroy']
        )->whereNumber('serahTerimaId')
         ->name('.destroy');


        // PREVIEW SERAH TERIMA

        Route::get(
            '/{serahTerimaId}/preview',
            [SerahTerimaController::class, 'preview']
        )->whereNumber('serahTerimaId')
         ->name('.preview');


        // UNDUH PDF SERAH TERIMA

        Route::get(
            '/{serahTerimaId}/pdf',
            [SerahTerimaController::class, 'downloadPdf']
        )->whereNumber('serahTerimaId')
         ->name('.pdf');

    });

 // ==========================================
// PEMBUKUAN
// ==========================================

Route::get('/pembukuan', [\App\Http\Controllers\PembukuanDashboardController::class, 'index'])->middleware('auth')->name('pembukuan');

// ==========================================
// PEMBUKUAN - AKUN
// ==========================================

Route::get('/pembukuan/akun', function () {

    return view('pembukuan.akun.index');

})->name('pembukuan.akun');

// ==========================================
// PEMBUKUAN - DATA
// ==========================================

Route::get('/pembukuan/data', function () {

    return view('pembukuan.data.index');

})->name('pembukuan.data');

Route::get('/pembukuan/data/dana-titipan', [\App\Http\Controllers\PembukuanDanaTitipanController::class, 'index'])->middleware('auth')->name('pembukuan.data.dana-titipan');
Route::post('/pembukuan/data/dana-titipan/pratinjau', [\App\Http\Controllers\PembukuanDanaTitipanController::class, 'preview'])->middleware('auth')->name('pembukuan.data.dana-titipan.preview');

// ==========================================
// PEMBUKUAN - TRANSAKSI
// ==========================================

Route::get('/pembukuan/transaksi', function () {

    return view('pembukuan.transaksi.index');

})->middleware('auth')->name('pembukuan.transaksi');

Route::prefix('pembukuan/transaksi')->name('pembukuan.transaksi.')->middleware('auth')->group(function () {
    foreach (['pemasukan','pengeluaran','tambah-modal','tarik-modal','penyesuaian','modal-awal'] as $slug) {
        Route::get($slug, [\App\Http\Controllers\PembukuanTransaksiController::class, 'index'])->name($slug);
        Route::get($slug.'/tambah', [\App\Http\Controllers\PembukuanTransaksiController::class, 'create'])->name($slug.'.create');
        Route::post($slug, [\App\Http\Controllers\PembukuanTransaksiController::class, 'store'])->name($slug.'.store');
        Route::post($slug.'/{transaksiId}/batalkan', [\App\Http\Controllers\PembukuanTransaksiController::class, 'batalkan'])->whereNumber('transaksiId')->name($slug.'.batalkan');
        Route::get($slug.'/{transaksiId}', [\App\Http\Controllers\PembukuanTransaksiController::class, 'show'])->whereNumber('transaksiId')->name($slug.'.show');
    }
});

// ==========================================
// PEMBUKUAN - DATA HUTANG
// ==========================================

Route::prefix('pembukuan/data/hutang')
    ->name('pembukuan.data.hutang')
    ->group(function () {

        // 01. Dashboard Data Hutang

        Route::get(
            '/',
            [PembukuanDataHutangController::class, 'index']
        )->name('');


        // 02. Form Tambah Data Hutang

        Route::get(
            '/tambah',
            [PembukuanDataHutangController::class, 'create']
        )->name('.create');


                // 03. Simpan Data Hutang

        Route::post(
            '/',
            [PembukuanDataHutangController::class, 'store']
        )->name('.store');


        // 04. Detail Data Hutang

        Route::get(
            '/{hutangId}',
            [PembukuanDataHutangController::class, 'show']
        )->whereNumber('hutangId')
         ->name('.show');


        // 05. Form Edit Data Hutang

        Route::get(
            '/{hutangId}/edit',
            [PembukuanDataHutangController::class, 'edit']
        )->whereNumber('hutangId')
         ->name('.edit');
         
// 06. Update Data Hutang

Route::put(
    '/{hutangId}',
    [PembukuanDataHutangController::class, 'update']
)->whereNumber('hutangId')
 ->name('.update');

 // 07. Form Catat Pembayaran Hutang

        Route::get(
            '/{hutangId}/pembayaran/tambah',
            [PembukuanDataHutangController::class, 'createPembayaran']
        )->whereNumber('hutangId')
         ->name('.pembayaran.create');


        // 08. Simpan Pembayaran Hutang

        Route::post(
            '/{hutangId}/pembayaran',
            [PembukuanDataHutangController::class, 'storePembayaran']
        )->whereNumber('hutangId')
         ->name('.pembayaran.store');

    });
// ==========================================
// PEMBUKUAN - DATA PIUTANG
// ==========================================

Route::prefix('pembukuan/data/piutang')
    ->name('pembukuan.data.piutang')
    ->middleware('auth')
    ->group(function () {

        // 01. Dashboard Data Piutang

        Route::get(
            '/',
            [PembukuanDataPiutangController::class, 'index']
        )->name('');


        // 02. Form Tambah Data Piutang

        Route::get(
            '/tambah',
            [PembukuanDataPiutangController::class, 'create']
        )->name('.create');


        // 03. Simpan Data Piutang

        Route::post(
            '/',
            [PembukuanDataPiutangController::class, 'store']
        )->name('.store');


        // 04. Detail Data Piutang

        Route::get(
            '/{piutangId}',
            [PembukuanDataPiutangController::class, 'show']
        )->whereNumber('piutangId')
         ->name('.show');


        // 05. Form Edit Data Piutang

        Route::get(
            '/{piutangId}/edit',
            [PembukuanDataPiutangController::class, 'edit']
        )->whereNumber('piutangId')
         ->name('.edit');


        // 06. Simpan Perubahan Data Piutang

        Route::put(
            '/{piutangId}',
            [PembukuanDataPiutangController::class, 'update']
        )->whereNumber('piutangId')
         ->name('.update');


        // 07. Form Catat Penerimaan Piutang

        Route::get(
            '/{piutangId}/penerimaan/tambah',
            [PembukuanDataPiutangController::class, 'createPenerimaan']
        )->whereNumber('piutangId')
         ->name('.penerimaan.create');


        // 08. Simpan Penerimaan Piutang

        Route::post(
            '/{piutangId}/penerimaan',
            [PembukuanDataPiutangController::class, 'storePenerimaan']
        )->whereNumber('piutangId')
         ->name('.penerimaan.store');

    });


Route::prefix('pembukuan/akun/aset')
    ->name('pembukuan.akun.aset')
    ->group(function () {

        // DAFTAR ASET
        Route::get(
            '/',
            [PembukuanAsetController::class, 'index']
        )->name('');


        // FORM TAMBAH ASET
        Route::get(
            '/tambah',
            [PembukuanAsetController::class, 'create']
        )->name('.create');


        // SIMPAN ASET
        Route::post(
            '/',
            [PembukuanAsetController::class, 'store']
        )->name('.store');


        // DETAIL ASET
        Route::get(
            '/{asetId}',
            [PembukuanAsetController::class, 'show']
        )->whereNumber('asetId')
         ->name('.show');


        // EDIT ASET
        Route::get(
            '/{asetId}/edit',
            [PembukuanAsetController::class, 'edit']
        )->whereNumber('asetId')
         ->name('.edit');


        // UPDATE ASET
        Route::put(
            '/{asetId}',
            [PembukuanAsetController::class, 'update']
        )->whereNumber('asetId')
         ->name('.update');

   

    // HAPUS ASET

Route::delete(
    '/{asetId}',
    [PembukuanAsetController::class, 'destroy']
)->whereNumber('asetId')
 ->name('.destroy');

 Route::post('/{asetId}/penyusutan', [\App\Http\Controllers\PembukuanPenyusutanAsetController::class, 'store'])->whereNumber('asetId')->name('.penyusutan');

// PELEPASAN ASET

Route::post(
    '/{asetId}/pelepasan',
    [PembukuanAsetController::class, 'pelepasan']
)->whereNumber('asetId')
 ->name('.pelepasan');

  });

// ==========================================
// MENU UTAMA
// ==========================================

Route::get('/peraturan', [\App\Http\Controllers\PeraturanController::class, 'index'])->name('peraturan');
Route::middleware('auth')->group(function () {
    Route::get('/peraturan/tambah', [\App\Http\Controllers\PeraturanController::class, 'create'])->name('peraturan.create');
    Route::post('/peraturan', [\App\Http\Controllers\PeraturanController::class, 'store'])->name('peraturan.store');
    Route::get('/peraturan/{peraturan}/edit', [\App\Http\Controllers\PeraturanController::class, 'edit'])->whereNumber('peraturan')->name('peraturan.edit');
    Route::put('/peraturan/{peraturan}', [\App\Http\Controllers\PeraturanController::class, 'update'])->whereNumber('peraturan')->name('peraturan.update');
    Route::get('/peraturan/{peraturan}/pdf', [\App\Http\Controllers\PeraturanController::class, 'pdf'])->whereNumber('peraturan')->name('peraturan.pdf');
    Route::get('/peraturan/{peraturan}/download', [\App\Http\Controllers\PeraturanController::class, 'download'])->whereNumber('peraturan')->name('peraturan.download');
    Route::delete('/peraturan/{peraturan}', [\App\Http\Controllers\PeraturanController::class, 'destroy'])->whereNumber('peraturan')->name('peraturan.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/peraturan/kategori', [\App\Http\Controllers\PeraturanKategoriController::class, 'index'])->name('peraturan.kategori');
    Route::get('/peraturan/kategori/tambah', [\App\Http\Controllers\PeraturanKategoriController::class, 'create'])->name('peraturan.kategori.create');
    Route::post('/peraturan/kategori', [\App\Http\Controllers\PeraturanKategoriController::class, 'store'])->name('peraturan.kategori.store');
    Route::get('/peraturan/kategori/{kategori}/edit', [\App\Http\Controllers\PeraturanKategoriController::class, 'edit'])->whereNumber('kategori')->name('peraturan.kategori.edit');
    Route::put('/peraturan/kategori/{kategori}', [\App\Http\Controllers\PeraturanKategoriController::class, 'update'])->whereNumber('kategori')->name('peraturan.kategori.update');
});

Route::get('/link', [\App\Http\Controllers\LinkController::class, 'index'])->name('link');
Route::middleware('auth')->group(function () {
    Route::get('/link/kategori', [\App\Http\Controllers\LinkController::class, 'manage'])->name('link.kategori');
    Route::post('/link/kategori', [\App\Http\Controllers\LinkController::class, 'categorySave'])->name('link.kategori.store');
    Route::put('/link/kategori/{id}', [\App\Http\Controllers\LinkController::class, 'categorySave'])->whereNumber('id')->name('link.kategori.update');
    Route::get('/link/tambah', [\App\Http\Controllers\LinkController::class, 'form'])->name('link.create');
    Route::post('/link', [\App\Http\Controllers\LinkController::class, 'save'])->name('link.store');
    Route::get('/link/{id}/edit', [\App\Http\Controllers\LinkController::class, 'form'])->whereNumber('id')->name('link.edit');
    Route::put('/link/{id}', [\App\Http\Controllers\LinkController::class, 'save'])->whereNumber('id')->name('link.update');
    Route::delete('/link/{id}', [\App\Http\Controllers\LinkController::class, 'destroy'])->whereNumber('id')->name('link.destroy');
    Route::post('/link/{id}/favorite', [\App\Http\Controllers\LinkController::class, 'favorite'])->whereNumber('id')->name('link.favorite');
    Route::post('/link/pulihkan', [\App\Http\Controllers\LinkController::class, 'restore'])->name('link.restore');
});

Route::middleware('auth')->group(function () {
    Route::prefix('proses')->name('proses.')->group(function () {
        Route::get('/', function () {
            return view('pages.proses.index', [
                'modules' => [
                    ['title' => 'Pembuatan Surat', 'description' => 'Kelola proses pembuatan surat.', 'route' => 'proses.pembuatan-surat'],
                    ['title' => 'Minuta Akta', 'description' => 'Buka pengelolaan minuta akta.', 'route' => 'proses.minuta-akta'],
                    ['title' => 'Salinan Akta', 'description' => 'Buka pengelolaan salinan akta.', 'route' => 'proses.salinan-akta'],
                    ['title' => 'Bayar Pajak', 'description' => 'Buka proses pembayaran pajak.', 'route' => 'proses.bayar-pajak'],
                    ['title' => 'Bayar PNBP', 'description' => 'Buka proses pembayaran PNBP.', 'route' => 'proses.bayar-pnbp'],
                ],
            ]);
        })->name('index');
        Route::view('/pembuatan-surat', 'pages.proses.pembuatan-surat')->name('pembuatan-surat');
        Route::view('/minuta-akta', 'pages.proses.minuta-akta')->name('minuta-akta');
        Route::view('/salinan-akta', 'pages.proses.salinan-akta')->name('salinan-akta');
        Route::view('/bayar-pajak', 'pages.proses.bayar-pajak')->name('bayar-pajak');
        Route::view('/bayar-pnbp', 'pages.proses.bayar-pnbp')->name('bayar-pnbp');
    });

    Route::prefix('pendaftaran')->name('pendaftaran.')->group(function () {
        Route::get('/', function () {
            return view('pages.pendaftaran.index', [
                'modules' => [
                    ['title' => 'Pendaftaran Instansi', 'description' => 'Kelola pendaftaran instansi.', 'route' => 'pendaftaran.instansi'],
                    ['title' => 'Biaya Pendaftaran', 'description' => 'Lihat dan kelola biaya pendaftaran.', 'route' => 'pendaftaran.biaya'],
                    ['title' => 'Tanda Terima Pendaftaran', 'description' => 'Buka tanda terima pendaftaran.', 'route' => 'pendaftaran.tanda-terima'],
                    ['title' => 'Upload Tanda Terima Pendaftaran', 'description' => 'Unggah dokumen tanda terima pendaftaran.', 'route' => 'pendaftaran.upload-tanda-terima'],
                ],
            ]);
        })->name('index');
        Route::view('/instansi', 'pages.pendaftaran.pendaftaran-instansi')->name('instansi');
        Route::view('/biaya', 'pages.pendaftaran.biaya-pendaftaran')->name('biaya');
        Route::view('/tanda-terima', 'pages.pendaftaran.tanda-terima-pendaftaran')->name('tanda-terima');
        Route::view('/upload-tanda-terima', 'pages.pendaftaran.upload-tanda-terima-pendaftaran')->name('upload-tanda-terima');
    });

    Route::prefix('monitoring')->name('monitoring.')->group(function () {
        Route::get('/', function () {
            return view('pages.monitoring.index', [
                'modules' => [
                    ['title' => 'Monitoring Pekerjaan', 'description' => 'Pantau pekerjaan yang sedang berjalan.', 'route' => 'monitoring.pekerjaan'],
                    ['title' => 'Pengecekan Instansi', 'description' => 'Periksa status dan kelengkapan instansi.', 'route' => 'monitoring.pengecekan-instansi'],
                    ['title' => 'Kendala dan Tindak Lanjut', 'description' => 'Catat kendala dan tindak lanjut pekerjaan.', 'route' => 'monitoring.kendala-tindak-lanjut'],
                    ['title' => 'Riwayat Monitoring', 'description' => 'Lihat riwayat kegiatan monitoring.', 'route' => 'monitoring.riwayat'],
                ],
            ]);
        })->name('index');
        Route::view('/pekerjaan', 'pages.monitoring.monitoring-pekerjaan')->name('pekerjaan');
        Route::view('/pengecekan-instansi', 'pages.monitoring.pengecekan-instansi')->name('pengecekan-instansi');
        Route::view('/kendala-tindak-lanjut', 'pages.monitoring.kendala-tindak-lanjut')->name('kendala-tindak-lanjut');
        Route::view('/riwayat', 'pages.monitoring.riwayat-monitoring')->name('riwayat');
    });

    Route::get('/kbli', [\App\Http\Controllers\KbliController::class, 'index'])->name('kbli.index');

    require __DIR__ . '/modules/surat-surat.php';
    require __DIR__ . '/modules/laporan-bulanan.php';
});

// ==========================================
// PEMBUKUAN - AKUN MODAL
// ==========================================

Route::prefix('pembukuan/akun/modal')
    ->name('pembukuan.akun.modal')
    ->group(function () {

        // DAFTAR AKUN MODAL

        Route::get(
            '/',
            [PembukuanAkunModalController::class, 'index']
        )->name('');


        // FORM TAMBAH AKUN MODAL

        Route::get(
            '/tambah',
            [PembukuanAkunModalController::class, 'create']
        )->name('.create');


        // SIMPAN AKUN MODAL

        Route::post(
            '/',
            [PembukuanAkunModalController::class, 'store']
        )->name('.store');

    // EDIT AKUN MODAL

Route::get(
    '/{akunId}/edit',
    [PembukuanAkunModalController::class, 'edit']
)->whereNumber('akunId')
 ->name('.edit');


// UPDATE AKUN MODAL

Route::put(
    '/{akunId}',
    [PembukuanAkunModalController::class, 'update']
)->whereNumber('akunId')
 ->name('.update');
 
 /* =========================================
   PERUBAHAN STATUS AKUN MODAL
========================================= */

Route::patch(
    '/{akunId}/status',
    [PembukuanAkunModalController::class, 'ubahStatus']
)
    ->whereNumber('akunId')
    ->name('.status');
  
});


// ==========================================
// PEMBUKUAN - AKUN PEMASUKAN
// ==========================================

Route::prefix('pembukuan/akun/pemasukan')
    ->name('pembukuan.akun.pemasukan')
    ->group(function () {

        // DAFTAR AKUN PEMASUKAN

        Route::get(
            '/',
            [PembukuanAkunPemasukanController::class, 'index']
        )->name('');


        // FORM TAMBAH AKUN PEMASUKAN

        Route::get(
            '/tambah',
            [PembukuanAkunPemasukanController::class, 'create']
        )->name('.create');


        // SIMPAN AKUN PEMASUKAN

        Route::post(
            '/',
            [PembukuanAkunPemasukanController::class, 'store']
        )->name('.store');
        // FORM EDIT AKUN PEMASUKAN

        Route::get(
            '/{akunId}/edit',
            [PembukuanAkunPemasukanController::class, 'edit']
        )->whereNumber('akunId')->name('.edit');


        // UPDATE AKUN PEMASUKAN

        Route::put(
            '/{akunId}',
            [PembukuanAkunPemasukanController::class, 'update']
        )->whereNumber('akunId')->name('.update');

                // PERUBAHAN STATUS AKUN PEMASUKAN

        Route::patch(
            '/{akunId}/status',
            [PembukuanAkunPemasukanController::class, 'ubahStatus']
        )->whereNumber('akunId')->name('.status');
      
    });
    // ==========================================
// PEMBUKUAN - AKUN PENGELUARAN
// ==========================================

Route::prefix('pembukuan/akun/pengeluaran')
    ->name('pembukuan.akun.pengeluaran')
    ->group(function () {

        // DAFTAR AKUN PENGELUARAN

        Route::get(
            '/',
            [PembukuanAkunPengeluaranController::class, 'index']
        )->name('');


        // FORM TAMBAH AKUN PENGELUARAN

        Route::get(
            '/tambah',
            [PembukuanAkunPengeluaranController::class, 'create']
        )->name('.create');


        // SIMPAN AKUN PENGELUARAN

        Route::post(
            '/',
            [PembukuanAkunPengeluaranController::class, 'store']
        )->name('.store');
        // FORM EDIT AKUN PENGELUARAN

        Route::get(
            '/{akunId}/edit',
            [PembukuanAkunPengeluaranController::class, 'edit']
        )->whereNumber('akunId')
         ->name('.edit');


        // SIMPAN PERUBAHAN AKUN PENGELUARAN

        Route::put(
            '/{akunId}',
            [PembukuanAkunPengeluaranController::class, 'update']
        )->whereNumber('akunId')
         ->name('.update');

         Route::patch(
    '/{akunId}/status',
    [PembukuanAkunPengeluaranController::class, 'ubahStatus']
)
    ->whereNumber('akunId')
    ->name('.status');

    });


// ==========================================
// PEMBUKUAN - AKUN HUTANG
// ==========================================

Route::prefix('pembukuan/akun/hutang')
    ->name('pembukuan.akun.hutang')
    ->group(function () {

        // DAFTAR AKUN HUTANG

        Route::get(
            '/',
            [PembukuanAkunHutangController::class, 'index']
        )->name('');


        // FORM TAMBAH AKUN HUTANG

        Route::get(
            '/tambah',
            [PembukuanAkunHutangController::class, 'create']
        )->name('.create');


        // SIMPAN AKUN HUTANG

        Route::post(
            '/',
            [PembukuanAkunHutangController::class, 'store']
        )->name('.store');


        // FORM EDIT AKUN HUTANG

        Route::get(
            '/{akunId}/edit',
            [PembukuanAkunHutangController::class, 'edit']
        )
            ->whereNumber('akunId')
            ->name('.edit');


        // SIMPAN PERUBAHAN AKUN HUTANG

        Route::put(
            '/{akunId}',
            [PembukuanAkunHutangController::class, 'update']
        )
            ->whereNumber('akunId')
            ->name('.update');


        // UBAH STATUS AKUN HUTANG

        Route::patch(
            '/{akunId}/status',
            [PembukuanAkunHutangController::class, 'ubahStatus']
        )
            ->whereNumber('akunId')
            ->name('.status');

    });

// ==========================================
// PEMBUKUAN - AKUN PIUTANG
// ==========================================

Route::prefix('pembukuan/akun/piutang')
    ->name('pembukuan.akun.piutang')
    ->group(function () {

        // DAFTAR AKUN PIUTANG

        Route::get(
            '/',
            [PembukuanAkunPiutangController::class, 'index']
        )->name('');


        // FORM TAMBAH AKUN PIUTANG

        Route::get(
            '/tambah',
            [PembukuanAkunPiutangController::class, 'create']
        )->name('.create');


        // SIMPAN AKUN PIUTANG

        Route::post(
            '/',
            [PembukuanAkunPiutangController::class, 'store']
        )->name('.store');
        // FORM EDIT AKUN PIUTANG

        Route::get(
            '/{akunId}/edit',
            [PembukuanAkunPiutangController::class, 'edit']
        )
            ->whereNumber('akunId')
            ->name('.edit');


        // SIMPAN PERUBAHAN AKUN PIUTANG

        Route::put(
            '/{akunId}',
            [PembukuanAkunPiutangController::class, 'update']
        )
            ->whereNumber('akunId')
            ->name('.update');
                    // UBAH STATUS AKUN PIUTANG

        Route::patch(
            '/{akunId}/status',
            [PembukuanAkunPiutangController::class, 'ubahStatus']
        )
            ->whereNumber('akunId')
            ->name('.status');
    });




    // MASTER WILAYAH INDONESIA
    Route::prefix('wilayah')->name('wilayah.')->group(function () {
        Route::get('/provinces', [WilayahController::class, 'provinces'])->name('provinces');
        Route::get('/regencies/{provinceId}', [WilayahController::class, 'regencies'])->name('regencies');
        Route::get('/districts/{regencyId}', [WilayahController::class, 'districts'])->name('districts');
        Route::get('/villages/{districtId}', [WilayahController::class, 'villages'])->name('villages');
    });
});

Route::middleware('auth')->prefix('pembukuan/laporan-jurnal')->name('pembukuan.laporan-jurnal')->group(function () {
    Route::get('/', [\App\Http\Controllers\PembukuanLaporanJurnalController::class, 'index']);
    Route::get('/buku-besar', [\App\Http\Controllers\PembukuanLaporanJurnalController::class, 'bukuBesar'])->name('.buku-besar');
    Route::get('/neraca-saldo', [\App\Http\Controllers\PembukuanLaporanJurnalController::class, 'neracaSaldo'])->name('.neraca-saldo');
    Route::get('/neraca', [\App\Http\Controllers\PembukuanLaporanJurnalController::class, 'neraca'])->name('.neraca');
    Route::get('/rugi-laba', [\App\Http\Controllers\PembukuanLaporanJurnalController::class, 'rugiLaba'])->name('.rugi-laba');
    Route::get('/informasi-saldo', [\App\Http\Controllers\PembukuanLaporanJurnalController::class, 'informasiSaldo'])->name('.informasi-saldo');
    Route::get('/laporan-bulanan', [\App\Http\Controllers\PembukuanLaporanJurnalController::class, 'laporanBulanan'])->name('.laporan-bulanan');
    Route::get('/laporan-tahunan', [\App\Http\Controllers\PembukuanLaporanJurnalController::class, 'laporanTahunan'])->name('.laporan-tahunan');
});

Route::middleware('auth')->prefix('pembukuan/spt-tahunan')->name('pembukuan.spt-tahunan')->group(function () {
    Route::get('/', [\App\Http\Controllers\PembukuanSptTahunanController::class, 'index']);
    Route::post('/', [\App\Http\Controllers\PembukuanSptTahunanController::class, 'store'])->name('.store');
    Route::get('/{spt}', [\App\Http\Controllers\PembukuanSptTahunanController::class, 'show'])->name('.show');
    Route::get('/{spt}/edit', [\App\Http\Controllers\PembukuanSptTahunanController::class, 'edit'])->name('.edit');
    Route::get('/{spt}/finalisasi', [\App\Http\Controllers\PembukuanSptFinalisasiController::class,'index'])->name('.finalisasi');
    Route::post('/{spt}/finalisasi', [\App\Http\Controllers\PembukuanSptFinalisasiController::class,'finalize'])->name('.finalize');
    Route::post('/{spt}/pelaporan', [\App\Http\Controllers\PembukuanSptFinalisasiController::class,'report'])->name('.report');
    Route::get('/{spt}/bpe', [\App\Http\Controllers\PembukuanSptFinalisasiController::class,'download'])->name('.bpe');
    Route::get('/{spt}/rekap-final', [\App\Http\Controllers\PembukuanSptFinalisasiController::class,'pdf'])->name('.rekap');
    Route::put('/{spt}', [\App\Http\Controllers\PembukuanSptTahunanController::class, 'update'])->name('.update');
    Route::get('/{spt}/bukti-potong', [\App\Http\Controllers\PembukuanSptBuktiPotongController::class,'index'])->name('.bukti-potong');
    Route::post('/{spt}/bukti-potong', [\App\Http\Controllers\PembukuanSptBuktiPotongController::class,'save'])->name('.bukti-potong.save');
    Route::post('/{spt}/bukti-potong/{bukti}/status', [\App\Http\Controllers\PembukuanSptBuktiPotongController::class,'status'])->name('.bukti-potong.status');
    Route::get('/{spt}/bukti-potong/{bukti}/dokumen', [\App\Http\Controllers\PembukuanSptBuktiPotongController::class,'download'])->name('.bukti-potong.download');
    Route::get('/{spt}/pph25', [\App\Http\Controllers\PembukuanSptPph25Controller::class,'index'])->name('.pph25');
    Route::post('/{spt}/pph25', [\App\Http\Controllers\PembukuanSptPph25Controller::class,'save'])->name('.pph25.save');
    Route::post('/{spt}/pph25/{bukti}/status', [\App\Http\Controllers\PembukuanSptPph25Controller::class,'status'])->name('.pph25.status');
    Route::get('/{spt}/pph25/{bukti}/dokumen', [\App\Http\Controllers\PembukuanSptPph25Controller::class,'download'])->name('.pph25.download');
    Route::get('/{spt}/harta', [\App\Http\Controllers\PembukuanSptHartaController::class,'index'])->name('.harta');
    Route::post('/{spt}/harta/sinkronisasi', [\App\Http\Controllers\PembukuanSptHartaController::class,'sync'])->name('.harta.sync');
    Route::post('/{spt}/harta', [\App\Http\Controllers\PembukuanSptHartaController::class,'save'])->name('.harta.save');
    Route::delete('/{spt}/harta/{harta}', [\App\Http\Controllers\PembukuanSptHartaController::class,'remove'])->name('.harta.remove');
    Route::get('/{spt}/hutang', [\App\Http\Controllers\PembukuanSptHutangController::class,'index'])->name('.hutang');
    Route::post('/{spt}/hutang/sinkronisasi', [\App\Http\Controllers\PembukuanSptHutangController::class,'sync'])->name('.hutang.sync');
    Route::post('/{spt}/hutang', [\App\Http\Controllers\PembukuanSptHutangController::class,'save'])->name('.hutang.save');
    Route::delete('/{spt}/hutang/{hutang}', [\App\Http\Controllers\PembukuanSptHutangController::class,'remove'])->name('.hutang.remove');
});

Route::middleware('auth')->prefix('pembukuan/slip-gaji')->name('pembukuan.slip-gaji')->group(function(){
 Route::get('/', [\App\Http\Controllers\PembukuanSlipGajiController::class,'index']);
 Route::get('/buat', [\App\Http\Controllers\PembukuanSlipGajiController::class,'create'])->name('.create');
 Route::post('/', [\App\Http\Controllers\PembukuanSlipGajiController::class,'store'])->name('.store');
 Route::get('/{slip}', [\App\Http\Controllers\PembukuanSlipGajiController::class,'show'])->whereNumber('slip')->name('.show');
 Route::get('/{slip}/edit', [\App\Http\Controllers\PembukuanSlipGajiController::class,'edit'])->whereNumber('slip')->name('.edit');
 Route::get('/{slip}/pembayaran', [\App\Http\Controllers\PembukuanSlipGajiController::class,'pembayaran'])->whereNumber('slip')->name('.pembayaran');
 Route::post('/{slip}/pembayaran/periksa', [\App\Http\Controllers\PembukuanSlipGajiController::class,'periksaPembayaran'])->whereNumber('slip')->name('.pembayaran.periksa');
 Route::post('/{slip}/pembayaran', [\App\Http\Controllers\PembukuanSlipGajiController::class,'simpanPembayaran'])->whereNumber('slip')->name('.pembayaran.simpan');
 Route::get('/{slip}/preview', [\App\Http\Controllers\PembukuanSlipGajiController::class,'preview'])->whereNumber('slip')->name('.preview');
 Route::get('/{slip}/pdf', [\App\Http\Controllers\PembukuanSlipGajiController::class,'pdf'])->whereNumber('slip')->name('.pdf');
 Route::get('/{slip}/cetak', [\App\Http\Controllers\PembukuanSlipGajiController::class,'cetak'])->whereNumber('slip')->name('.cetak');
 Route::put('/{slip}', [\App\Http\Controllers\PembukuanSlipGajiController::class,'update'])->whereNumber('slip')->name('.update');
});

Route::post('/pembukuan/data/dana-titipan/simpan', [\App\Http\Controllers\PembukuanDanaTitipanController::class, 'store'])->middleware('auth')->name('pembukuan.data.dana-titipan.store');


// M3-D-2A: tenant-scoped reference for master akta.
\Illuminate\Support\Facades\Route::middleware(['auth', 'throttle:60,1'])->group(function () {
    \Illuminate\Support\Facades\Route::get('layanan/akta-referensi/klien', [\App\Http\Controllers\AktaClientReferenceController::class, 'index'])->name('layanan.akta-referensi.klien.index');
    \Illuminate\Support\Facades\Route::get('layanan/akta-referensi/klien/{id}', [\App\Http\Controllers\AktaClientReferenceController::class, 'show'])->whereNumber('id')->name('layanan.akta-referensi.klien.show');
});
