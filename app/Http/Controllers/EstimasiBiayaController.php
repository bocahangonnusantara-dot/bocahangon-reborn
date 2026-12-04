<?php

namespace App\Http\Controllers;

use App\Models\EstimasiBiaya;
use App\Models\EstimasiBiayaLayanan;
use App\Models\EstimasiBiayaObjek;
use App\Models\EstimasiBiayaRincian;
use App\Models\EstimasiBiayaPajak;

use App\Services\Tenancy\ClientIndividualTenant;
use App\Services\Tenancy\ClientCorporateTenant;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class EstimasiBiayaController extends Controller
{
    // Must run inside the transaction before persisting a client reference.
    private function lockClientReference(array $data): void
    {
        if ($data['sumber_klien'] === 'manual') {
            return;
        }

        $individual = $data['jenis_klien'] === 'perorangan';
        $tenantId = $individual
            ? app(ClientIndividualTenant::class)->resolve()
            : app(ClientCorporateTenant::class)->resolve();
        $table = $individual ? 'client_individuals' : 'klien_badan_hukums';

        $client = DB::table($table)
            ->where('tenant_id', $tenantId)
            ->where('id', $data['klien_id'])
            ->lockForUpdate()
            ->first(['id']);

        if (!$client) {
            throw ValidationException::withMessages([
                'klien_id' => 'Klien terdaftar tidak tersedia pada kantor aktif.',
            ]);
        }
    }

    /**
     * Menampilkan daftar estimasi biaya.
     */
   

public function index(Request $request)
{
    $pencarian = trim((string) $request->query('cari', ''));

    $bulan = (string) $request->query('bulan', now()->format('m'));
    $tahun = (string) $request->query('tahun', now()->format('Y'));

    // Validasi pilihan filter.
    if ($bulan !== 'semua' &&
        (!ctype_digit($bulan) || (int) $bulan < 1 || (int) $bulan > 12)) {
        $bulan = now()->format('m');
    }

    if (!preg_match('/^\d{4}$/', $tahun)) {
        $tahun = now()->format('Y');
    }

    // Filter periode yang dapat digunakan kembali.
    $filterPeriode = function ($query) use ($bulan, $tahun) {
        $query->whereYear('tanggal_estimasi', (int) $tahun);

        if ($bulan !== 'semua') {
            $query->whereMonth('tanggal_estimasi', (int) $bulan);
        }

        return $query;
    };

   $query = DB::table('estimasi_biaya')
    ->whereNull('estimasi_biaya.deleted_at')
    ->select('estimasi_biaya.*')

    // NAMA LAYANAN ESTIMASI

    ->selectSub(function ($subquery) {
        $subquery->from('estimasi_biaya_layanan')
            ->select('uraian_layanan')
            ->whereColumn(
                'estimasi_biaya_layanan.estimasi_biaya_id',
                'estimasi_biaya.id'
            )
            ->orderBy('urutan')
            ->limit(1);
    }, 'nama_layanan')

    // ID ORDER TERKAIT

    ->selectSub(function ($subquery) {
        $subquery->from('order_pekerjaan')
            ->select('id')
            ->whereColumn(
                'order_pekerjaan.estimasi_biaya_id',
                'estimasi_biaya.id'
            )
            ->limit(1);
    }, 'order_id')

    // NOMOR ORDER TERKAIT

    ->selectSub(function ($subquery) {
        $subquery->from('order_pekerjaan')
            ->select('nomor_order')
            ->whereColumn(
                'order_pekerjaan.estimasi_biaya_id',
                'estimasi_biaya.id'
            )
            ->limit(1);
    }, 'nomor_order')

    // STATUS ARSIP ORDER

    ->selectSub(function ($subquery) {
        $subquery->from('order_pekerjaan')
            ->select('deleted_at')
            ->whereColumn(
                'order_pekerjaan.estimasi_biaya_id',
                'estimasi_biaya.id'
            )
            ->limit(1);
    }, 'order_deleted_at');

    $filterPeriode($query);

    if ($pencarian !== '') {
        $query->where(function ($q) use ($pencarian) {
            $q->where('nomor_estimasi', 'like', "%{$pencarian}%")
              ->orWhere('nama_klien', 'like', "%{$pencarian}%");
        });
    }

    $daftarEstimasi = $query
        ->orderByDesc('estimasi_biaya.id')
        ->paginate(10)
        ->withQueryString();

    // Statistik mengikuti periode, bukan teks pencarian.
    $statistik = $filterPeriode(
        DB::table('estimasi_biaya')->whereNull('deleted_at')
    );

    $totalEstimasi = (clone $statistik)->count();

    $menungguKonfirmasi = (clone $statistik)
        ->where('status', 'menunggu_konfirmasi')
        ->count();

    $disetujui = (clone $statistik)
        ->where('status', 'disetujui')
        ->count();

    $tidakDilanjutkan = (clone $statistik)
        ->where('status', 'tidak_dilanjutkan')
        ->count();

    return view('order.estimasi-biaya.index', compact(
        'daftarEstimasi',
        'totalEstimasi',
        'menungguKonfirmasi',
        'disetujui',
        'tidakDilanjutkan',
        'pencarian',
        'bulan',
        'tahun'
    ));



    $daftarEstimasi = $query
        ->orderByDesc('estimasi_biaya.id')
        ->paginate(10)
        ->withQueryString();

    $totalEstimasi = DB::table('estimasi_biaya')
    ->whereNull('deleted_at')
    ->count();

    $menungguKonfirmasi = DB::table('estimasi_biaya')
    ->whereNull('deleted_at')
    ->where('status', 'menunggu_konfirmasi')
    ->count();
        

    $disetujui = DB::table('estimasi_biaya')
    ->whereNull('deleted_at')
    ->where('status', 'disetujui')
    ->count();

    $tidakDilanjutkan = DB::table('estimasi_biaya')
    ->whereNull('deleted_at')
    ->where('status', 'tidak_dilanjutkan')
    ->count();

    return view('order.estimasi-biaya.index', compact(
        'daftarEstimasi',
        'totalEstimasi',
        'menungguKonfirmasi',
        'disetujui',
        'tidakDilanjutkan',
        'pencarian'
    ));
}


    /**
     * Menampilkan formulir tambah estimasi.
     */
    public function create()
    {
        $kategoriLayanan = DB::table('kategori_layanan')
            ->where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get([
                'id',
                'nama',
                'slug',
                'parent_id',
            ]);

        $daftarLayanan = DB::table('layanan')
            ->where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get([
                'id',
                'kode',
                'nama',
                'kategori_layanan_id',
            ]);

        return view(
            'order.estimasi-biaya.create',
            compact('kategoriLayanan', 'daftarLayanan')
        );
    }

    /**
     * Menyimpan seluruh data estimasi biaya.
     * Akan kita lengkapi setelah memeriksa
     * struktur data yang dikirim JavaScript.
     */
   

public function store(Request $request)
{
    $data = $request->validate([
        'tanggal_estimasi' => ['required', 'date'],
        'dibuat_oleh' => ['nullable', 'string', 'max:255'],
        'sumber_klien' => ['required', 'in:terdaftar,manual'],
        'jenis_klien' => ['required', 'in:perorangan,badan_hukum'],
        'klien_id' => ['nullable', 'required_if:sumber_klien,terdaftar', 'prohibited_if:sumber_klien,manual', 'integer', 'min:1'],
        'nama_klien' => ['nullable', 'string', 'max:255'],
        'kontak_klien' => ['nullable', 'string', 'max:255'],
        'email_klien' => ['nullable', 'email', 'max:255'],
        'alamat_klien' => ['nullable', 'string'],

        'layanan' => ['required', 'array', 'min:1'],
        'layanan.*.id' => ['required', 'integer', 'min:1'],
        'layanan.*.utama' => ['nullable', 'string', 'max:255'],
        'layanan.*.uraian' => ['required', 'string'],

        'objek' => ['present', 'array'],
        'objek.*.id' => ['required', 'string', 'max:255'],
        'objek.*.alasHak' => ['required', 'string', 'max:255'],
        'objek.*.nomor' => ['required', 'string', 'max:255'],
        'objek.*.pemegangHak' => ['nullable', 'string'],
        'objek.*.luasTanah' => ['nullable', 'numeric', 'min:0'],
        'objek.*.luasBangunan' => ['nullable', 'numeric', 'min:0'],
        'objek.*.njop' => ['nullable', 'numeric', 'min:0'],
        'objek.*.nilaiTransaksi' => ['nullable', 'numeric', 'min:0'],
        'objek.*.lokasi' => ['nullable', 'string'],
        'objek.*.provinsiId' => ['nullable', 'string'],
        'objek.*.provinsiNama' => ['nullable', 'string'],
        'objek.*.kabupatenId' => ['nullable', 'string'],
        'objek.*.kabupatenNama' => ['nullable', 'string'],
        'objek.*.kecamatanId' => ['nullable', 'string'],
        'objek.*.kecamatanNama' => ['nullable', 'string'],
        'objek.*.kelurahanId' => ['nullable', 'string'],
        'objek.*.kelurahanNama' => ['nullable', 'string'],

        'rincian' => ['required', 'array', 'min:1'],
        'rincian.*.layananId' => ['required', 'integer', 'min:1'],
        'rincian.*.objekId' => ['nullable', 'string'],
        'rincian.*.uraian' => ['required', 'string'],
        'rincian.*.dasarKode' => ['required', 'string'],
        'rincian.*.persen' => ['nullable', 'numeric', 'min:0'],
        'rincian.*.tarif' => ['nullable', 'numeric', 'min:0'],
        'rincian.*.nominal' => ['nullable', 'numeric', 'min:0'],
        'rincian.*.rumus' => ['nullable', 'string'],
        'rincian.*.jumlah' => ['required', 'numeric', 'min:0'],

        'pajak' => ['present', 'array'],
        'pajak.*.objekId' => ['required', 'string'],
        'pajak.*.jenis' => ['required', 'in:pph,bphtb'],
        'pajak.*.layananPajak' => ['nullable', 'string'],
        'pajak.*.dasar' => ['required', 'numeric', 'min:0'],
        'pajak.*.tarif' => ['required', 'numeric', 'min:0'],
        'pajak.*.npoptkp' => ['nullable', 'numeric', 'min:0'],
        'pajak.*.nilaiKenaPajak' => ['nullable', 'numeric', 'min:0'],
        'pajak.*.pernah' => ['nullable', 'in:ya,tidak,1,0'],
        'pajak.*.jumlahAhliWaris' => ['nullable', 'integer', 'min:0'],
        'pajak.*.penerima' => ['nullable', 'integer', 'min:0'],
        'pajak.*.sisaAhliWaris' => ['nullable', 'integer', 'min:0'],
        'pajak.*.jumlah' => ['required', 'numeric', 'min:0'],
    ]);

    // Pastikan referensi layanan dan objek sesuai.
    $layananIds = collect($data['layanan'])
        ->pluck('id')
        ->map(fn ($id) => (int) $id)
        ->all();

    $objekIds = collect($data['objek'])
        ->pluck('id')
        ->all();

    foreach ($data['rincian'] as $item) {
        if (!in_array((int) $item['layananId'], $layananIds, true)) {
            return response()->json([
                'message' => 'Ada rincian dengan layanan yang tidak dipilih.',
            ], 422);
        }

        if (
            !empty($item['objekId']) &&
            !in_array($item['objekId'], $objekIds, true)
        ) {
            return response()->json([
                'message' => 'Ada rincian yang mengacu pada objek tidak tersedia.',
            ], 422);
        }
    }

    foreach ($data['pajak'] as $item) {
        if (!in_array($item['objekId'], $objekIds, true)) {
            return response()->json([
                'message' => 'Ada pajak yang mengacu pada objek tidak tersedia.',
            ], 422);
        }
    }

    // Subtotal berasal dari rincian, bukan total yang dikirim browser.
    $subtotalLayanan = collect($data['rincian'])->sum('jumlah');

    $subtotalPph = collect($data['pajak'])
        ->where('jenis', 'pph')
        ->sum('jumlah');

    $subtotalBphtb = collect($data['pajak'])
        ->where('jenis', 'bphtb')
        ->sum('jumlah');

    $totalEstimasi = $subtotalLayanan
        + $subtotalPph
        + $subtotalBphtb;

    $estimasi = DB::transaction(function () use (
        $data,
        $subtotalLayanan,
        $subtotalPph,
        $subtotalBphtb,
        $totalEstimasi
    ) {
        $this->lockClientReference($data);

        // Nomor unik berdasarkan ID database.
        // Nomor sementara diperlukan karena kolom nomor_estimasi wajib unik.
        $nomorSementara = 'TMP-' . (string) \Illuminate\Support\Str::uuid();

        $estimasiId = DB::table('estimasi_biaya')->insertGetId([
            'nomor_estimasi' => $nomorSementara,
            'tanggal_estimasi' => $data['tanggal_estimasi'],
            'dibuat_oleh' => $data['dibuat_oleh'] ?? null,
            'sumber_klien' => $data['sumber_klien'],
            'jenis_klien' => $data['jenis_klien'],
            'klien_id' => $data['klien_id'] ?? null,
            'nama_klien' => $data['nama_klien'] ?? null,
            'kontak_klien' => $data['kontak_klien'] ?? null,
            'email_klien' => $data['email_klien'] ?? null,
            'alamat_klien' => $data['alamat_klien'] ?? null,
            'subtotal_layanan' => $subtotalLayanan,
            'subtotal_pph' => $subtotalPph,
            'subtotal_bphtb' => $subtotalBphtb,
            'total_estimasi' => $totalEstimasi,
            'status' => 'menunggu_konfirmasi',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        
// Tentukan periode dari tanggal estimasi.
$tanggalEstimasi = \Carbon\Carbon::parse(
    $data['tanggal_estimasi']
);

$tahun = (int) $tanggalEstimasi->format('Y');
$bulan = (int) $tanggalEstimasi->format('n');

// Konversi bulan ke angka Romawi.
$bulanRomawi = [
    1 => 'I',
    2 => 'II',
    3 => 'III',
    4 => 'IV',
    5 => 'V',
    6 => 'VI',
    7 => 'VII',
    8 => 'VIII',
    9 => 'IX',
    10 => 'X',
    11 => 'XI',
    12 => 'XII',
];

// Pastikan satu periode memiliki satu pencatat nomor.
DB::table('nomor_urut_estimasi')->insertOrIgnore([
    'tahun' => $tahun,
    'bulan' => $bulan,
    'nomor_terakhir' => 0,
    'created_at' => now(),
    'updated_at' => now(),
]);

// Kunci pencatat nomor selama transaksi.
$penomoran = DB::table('nomor_urut_estimasi')
    ->where('tahun', $tahun)
    ->where('bulan', $bulan)
    ->lockForUpdate()
    ->first();

$nomorBerikutnya = $penomoran->nomor_terakhir + 1;

// Simpan nomor urut terakhir.
DB::table('nomor_urut_estimasi')
    ->where('id', $penomoran->id)
    ->update([
        'nomor_terakhir' => $nomorBerikutnya,
        'updated_at' => now(),
    ]);

// Bentuk nomor estimasi.
$nomorEstimasi = str_pad(
    (string) $nomorBerikutnya,
    3,
    '0',
    STR_PAD_LEFT
) . '/EST/' . $bulanRomawi[$bulan] . '/' . $tahun;


        DB::table('estimasi_biaya')
            ->where('id', $estimasiId)
            ->update([
                'nomor_estimasi' => $nomorEstimasi,
                'updated_at' => now(),
            ]);

        foreach ($data['layanan'] as $index => $item) {
            DB::table('estimasi_biaya_layanan')->insert([
                'estimasi_biaya_id' => $estimasiId,
                'layanan_id' => $item['id'],
                'layanan_utama' => $item['utama'] ?? null,
                'uraian_layanan' => $item['uraian'],
                'urutan' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($data['objek'] as $index => $item) {
            DB::table('estimasi_biaya_objek')->insert([
                'estimasi_biaya_id' => $estimasiId,
                'objek_uuid' => $item['id'],
                'alas_hak' => $item['alasHak'],
                'nomor' => $item['nomor'],
                'pemegang_hak' => $item['pemegangHak'] ?? null,
                'luas_tanah' => $item['luasTanah'] ?? 0,
                'luas_bangunan' => $item['luasBangunan'] ?? 0,
                'njop' => $item['njop'] ?? 0,
                'nilai_transaksi' => $item['nilaiTransaksi'] ?? 0,
                'lokasi' => $item['lokasi'] ?? null,
                'provinsi_id' => $item['provinsiId'] ?? null,
                'provinsi_nama' => $item['provinsiNama'] ?? null,
                'kabupaten_id' => $item['kabupatenId'] ?? null,
                'kabupaten_nama' => $item['kabupatenNama'] ?? null,
                'kecamatan_id' => $item['kecamatanId'] ?? null,
                'kecamatan_nama' => $item['kecamatanNama'] ?? null,
                'kelurahan_id' => $item['kelurahanId'] ?? null,
                'kelurahan_nama' => $item['kelurahanNama'] ?? null,
                'urutan' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($data['rincian'] as $index => $item) {
            DB::table('estimasi_biaya_rincian')->insert([
                'estimasi_biaya_id' => $estimasiId,
                'layanan_id' => $item['layananId'],
                'objek_uuid' => $item['objekId'] ?? null,
                'uraian_layanan' => $item['uraian'],
                'dasar_perhitungan' => $item['dasarKode'],
                'persentase' => $item['persen'] ?? null,
                'tarif_per_m2' => $item['tarif'] ?? null,
                'nominal_manual' => $item['nominal'] ?? null,
                'rumus' => $item['rumus'] ?? null,
                'jumlah' => $item['jumlah'],
                'urutan' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($data['pajak'] as $item) {
            DB::table('estimasi_biaya_pajak')->insert([
                'estimasi_biaya_id' => $estimasiId,
                'objek_uuid' => $item['objekId'],
                'jenis_pajak' => $item['jenis'],
                'jenis_layanan_pajak' => $item['layananPajak'] ?? null,
                'dasar_pengenaan' => $item['dasar'],
                'tarif' => $item['tarif'],
                'npoptkp' => $item['npoptkp'] ?? 0,
                'nilai_kena_pajak' => $item['nilaiKenaPajak'] ?? 0,
                'pernah_memperoleh_hak' => $item['pernah'] ?? null,
                'jumlah_ahli_waris' => $item['jumlahAhliWaris'] ?? null,
                'jumlah_penerima_hak' => $item['penerima'] ?? null,
                'sisa_ahli_waris' => $item['sisaAhliWaris'] ?? null,
                'jumlah' => $item['jumlah'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return [
            'id' => $estimasiId,
            'nomor_estimasi' => $nomorEstimasi,
        ];
    });

    return response()->json([
        'success' => true,
        'message' => 'Estimasi biaya berhasil disimpan ke database.',
        'estimasi' => $estimasi,
        'subtotal_layanan' => $subtotalLayanan,
        'subtotal_pph' => $subtotalPph,
        'subtotal_bphtb' => $subtotalBphtb,
        'total_estimasi' => $totalEstimasi,
    ], 201);
}

/**
 * Menampilkan detail estimasi biaya
 * beserta seluruh data yang tersimpan.
 */
public function show($id)
{
    $estimasi = DB::table('estimasi_biaya')
    ->where('id', $id)
    ->whereNull('deleted_at')
    ->first();

    if (!$estimasi) {
        abort(404, 'Data estimasi biaya tidak ditemukan.');
    }

if (!$estimasi) {
    abort(404, 'Data estimasi biaya tidak ditemukan.');
}


// ======================================
// AMBIL ORDER TERKAIT
// ======================================

$orderTerkait = DB::table('order_pekerjaan')
    ->where('estimasi_biaya_id', $estimasi->id)
    ->first([
        'id',
        'nomor_order',
        'deleted_at',
    ]);


// ======================================
// INFORMASI ORDER PADA ESTIMASI
// ======================================

$estimasi->order_id = $orderTerkait->id ?? null;

$estimasi->nomor_order = $orderTerkait->nomor_order ?? null;

$estimasi->order_deleted_at = $orderTerkait->deleted_at ?? null;



    $layanan = DB::table('estimasi_biaya_layanan')
        ->where('estimasi_biaya_id', $estimasi->id)
        ->orderBy('urutan')
        ->get();

    $objek = DB::table('estimasi_biaya_objek')
        ->where('estimasi_biaya_id', $estimasi->id)
        ->orderBy('urutan')
        ->get();

    $rincian = DB::table('estimasi_biaya_rincian')
        ->where('estimasi_biaya_id', $estimasi->id)
        ->orderBy('urutan')
        ->get();

    $pajak = DB::table('estimasi_biaya_pajak')
        ->where('estimasi_biaya_id', $estimasi->id)
        ->orderBy('id')
        ->get();

    return view(
        'order.estimasi-biaya.show',
        compact(
            'estimasi',
            'layanan',
            'objek',
            'rincian',
            'pajak'
        )
    );
}

/**
 * Mengambil data dokumen estimasi biaya.
 * Digunakan bersama oleh Preview dan PDF.
 */
private function dataDokumenEstimasi($id)
{
    $estimasi = DB::table('estimasi_biaya')
        ->where('id', $id)
        ->whereNull('deleted_at')
        ->first();

    if (!$estimasi) {
        abort(404, 'Data estimasi biaya tidak ditemukan.');
    }

    $layanan = DB::table('estimasi_biaya_layanan')
        ->where('estimasi_biaya_id', $estimasi->id)
        ->orderBy('urutan')
        ->get();

    $objek = DB::table('estimasi_biaya_objek')
        ->where('estimasi_biaya_id', $estimasi->id)
        ->orderBy('urutan')
        ->get();

    $rincian = DB::table('estimasi_biaya_rincian')
        ->where('estimasi_biaya_id', $estimasi->id)
        ->orderBy('urutan')
        ->get();

    $pajak = DB::table('estimasi_biaya_pajak')
        ->where('estimasi_biaya_id', $estimasi->id)
        ->orderBy('id')
        ->get();

    return compact(
        'estimasi',
        'layanan',
        'objek',
        'rincian',
        'pajak'
    );
}
/**
 * Mengunduh dokumen estimasi biaya dalam format PDF.
 */
public function downloadPdf($id)
{
    $data = $this->dataDokumenEstimasi($id);

    $nomorEstimasi = str_replace(
        ['/', '\\'],
        '-',
        $data['estimasi']->nomor_estimasi
    );

    $namaFile = 'Estimasi-Biaya-' . $nomorEstimasi . '.pdf';

    $pdf = Pdf::loadView(
        'order.estimasi-biaya.pdf',
        $data
    )->setPaper('a4', 'portrait');

    return $pdf->download($namaFile);
}
/**
 * Menampilkan preview dokumen estimasi biaya.
 */
public function preview($id)
{
    return view(
        'order.estimasi-biaya.preview',
        $this->dataDokumenEstimasi($id)
    );
}

    /**
     * Menyiapkan data estimasi biaya untuk diedit.
     */
    

/**
 * Menyiapkan data estimasi biaya untuk diedit.
 */
public function edit($id)
{
    $estimasi = DB::table('estimasi_biaya')
        ->where('id', $id)
        ->whereNull('deleted_at')
        ->first();

    if (!$estimasi) {
        abort(404, 'Data estimasi biaya tidak ditemukan.');
    }

    // Estimasi hanya dapat diedit sebelum keputusan klien ditetapkan.
    if ($estimasi->status !== 'menunggu_konfirmasi') {
        abort(403, 'Estimasi biaya sudah mendapat keputusan klien dan tidak dapat diedit.');
    }

    // Kode berikutnya tetap seperti semula:
    // Referensi kategori dan layanan untuk dropdown.

        $kategoriLayanan = DB::table('kategori_layanan')
            ->where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get([
                'id',
                'nama',
                'slug',
                'parent_id',
            ]);

        $daftarLayanan = DB::table('layanan')
            ->where('aktif', true)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get([
                'id',
                'kode',
                'nama',
                'kategori_layanan_id',
            ]);

        // Layanan yang sebelumnya dipilih.
        $layananTersimpan = DB::table('estimasi_biaya_layanan')
            ->where('estimasi_biaya_id', $estimasi->id)
            ->orderBy('urutan')
            ->get();

        // Objek yang sebelumnya disimpan.
        $objekTersimpan = DB::table('estimasi_biaya_objek')
            ->where('estimasi_biaya_id', $estimasi->id)
            ->orderBy('urutan')
            ->get();

        // Rincian biaya sebelumnya.
        $rincianTersimpan = DB::table('estimasi_biaya_rincian')
            ->where('estimasi_biaya_id', $estimasi->id)
            ->orderBy('urutan')
            ->get();

        // PPh dan BPHTB sebelumnya.
        $pajakTersimpan = DB::table('estimasi_biaya_pajak')
            ->where('estimasi_biaya_id', $estimasi->id)
            ->orderBy('id')
            ->get();

        /* =========================================
           DATA AWAL FORMULIR EDIT
        ========================================= */

        $dataEdit = [
            'klien' => [
                'sumber_klien' => $estimasi->sumber_klien,
                'jenis_klien' => $estimasi->jenis_klien,
                'klien_id' => $estimasi->klien_id,
                'nama_klien' => $estimasi->nama_klien,
                'kontak_klien' => $estimasi->kontak_klien,
                'email_klien' => $estimasi->email_klien,
                'alamat_klien' => $estimasi->alamat_klien,
            ],

            'layanan' => $layananTersimpan->map(function ($item) {
                return [
                    'id' => $item->layanan_id,
                    'utama' => $item->layanan_utama,
                    'uraian' => $item->uraian_layanan,
                ];
            })->values()->all(),

            'objek' => $objekTersimpan->map(function ($item) {
                return [
                    'id' => $item->objek_uuid,
                    'alasHak' => $item->alas_hak,
                    'nomor' => $item->nomor,
                    'pemegangHak' => $item->pemegang_hak,
                    'luasTanah' => (float) $item->luas_tanah,
                    'luasBangunan' => (float) $item->luas_bangunan,
                    'njop' => (float) $item->njop,
                    'nilaiTransaksi' => (float) $item->nilai_transaksi,
                    'lokasi' => $item->lokasi,
                    'provinsiId' => $item->provinsi_id,
                    'provinsiNama' => $item->provinsi_nama,
                    'kabupatenId' => $item->kabupaten_id,
                    'kabupatenNama' => $item->kabupaten_nama,
                    'kecamatanId' => $item->kecamatan_id,
                    'kecamatanNama' => $item->kecamatan_nama,
                    'kelurahanId' => $item->kelurahan_id,
                    'kelurahanNama' => $item->kelurahan_nama,
                ];
            })->values()->all(),

            'rincian' => $rincianTersimpan->map(function ($item) {
                return [
                    'layananId' => $item->layanan_id,
                    'objekId' => $item->objek_uuid,
                    'uraian' => $item->uraian_layanan,
                    'dasarKode' => $item->dasar_perhitungan,
                    'persen' => $item->persentase !== null
                        ? (float) $item->persentase : null,
                    'tarif' => $item->tarif_per_m2 !== null
                        ? (float) $item->tarif_per_m2 : null,
                    'nominal' => $item->nominal_manual !== null
                        ? (float) $item->nominal_manual : null,
                    'rumus' => $item->rumus,
                    'jumlah' => (float) $item->jumlah,
                ];
            })->values()->all(),

            'pajak' => $pajakTersimpan->map(function ($item) {
                return [
                    'objekId' => $item->objek_uuid,
                    'jenis' => $item->jenis_pajak,
                    'layananPajak' => $item->jenis_layanan_pajak,
                    'dasar' => (float) $item->dasar_pengenaan,
                    'tarif' => (float) $item->tarif,
                    'npoptkp' => (float) $item->npoptkp,
                    'nilaiKenaPajak' => (float) $item->nilai_kena_pajak,
                    'pernah' => $item->pernah_memperoleh_hak,
                    'jumlahAhliWaris' => $item->jumlah_ahli_waris,
                    'jumlahPenerima' => $item->jumlah_penerima_hak,
                    'sisaAhliWaris' => $item->sisa_ahli_waris,
                    'jumlah' => (float) $item->jumlah,
                ];
            })->values()->all(),
        ];

                    return view(
    'order.estimasi-biaya.create',
            compact(
                'estimasi',
                'kategoriLayanan',
                'daftarLayanan',
                'layananTersimpan',
                'objekTersimpan',
                'rincianTersimpan',
                'pajakTersimpan',
'dataEdit'
            )
        );
    }

/**
 * Memperbarui estimasi biaya yang sudah tersimpan.
 */
public function update(Request $request, $id)
{
    $data = $request->validate([
        'tanggal_estimasi' => ['required', 'date'],
        'dibuat_oleh' => ['nullable', 'string', 'max:255'],
        'sumber_klien' => ['required', 'in:terdaftar,manual'],
        'jenis_klien' => ['required', 'in:perorangan,badan_hukum'],
        'klien_id' => ['nullable', 'required_if:sumber_klien,terdaftar', 'prohibited_if:sumber_klien,manual', 'integer', 'min:1'],
        'nama_klien' => ['nullable', 'string', 'max:255'],
        'kontak_klien' => ['nullable', 'string', 'max:255'],
        'email_klien' => ['nullable', 'email', 'max:255'],
        'alamat_klien' => ['nullable', 'string'],

        'layanan' => ['required', 'array', 'min:1'],
        'layanan.*.id' => ['required', 'integer', 'min:1'],
        'layanan.*.utama' => ['nullable', 'string', 'max:255'],
        'layanan.*.uraian' => ['required', 'string'],

        'objek' => ['present', 'array'],
        'objek.*.id' => ['required', 'string', 'max:255'],
        'objek.*.alasHak' => ['required', 'string', 'max:255'],
        'objek.*.nomor' => ['required', 'string', 'max:255'],
        'objek.*.pemegangHak' => ['nullable', 'string'],
        'objek.*.luasTanah' => ['nullable', 'numeric', 'min:0'],
        'objek.*.luasBangunan' => ['nullable', 'numeric', 'min:0'],
        'objek.*.njop' => ['nullable', 'numeric', 'min:0'],
        'objek.*.nilaiTransaksi' => ['nullable', 'numeric', 'min:0'],
        'objek.*.lokasi' => ['nullable', 'string'],
        'objek.*.provinsiId' => ['nullable', 'string'],
        'objek.*.provinsiNama' => ['nullable', 'string'],
        'objek.*.kabupatenId' => ['nullable', 'string'],
        'objek.*.kabupatenNama' => ['nullable', 'string'],
        'objek.*.kecamatanId' => ['nullable', 'string'],
        'objek.*.kecamatanNama' => ['nullable', 'string'],
        'objek.*.kelurahanId' => ['nullable', 'string'],
        'objek.*.kelurahanNama' => ['nullable', 'string'],

        'rincian' => ['required', 'array', 'min:1'],
        'rincian.*.layananId' => ['required', 'integer', 'min:1'],
        'rincian.*.objekId' => ['nullable', 'string'],
        'rincian.*.uraian' => ['required', 'string'],
        'rincian.*.dasarKode' => ['required', 'string'],
        'rincian.*.persen' => ['nullable', 'numeric', 'min:0'],
        'rincian.*.tarif' => ['nullable', 'numeric', 'min:0'],
        'rincian.*.nominal' => ['nullable', 'numeric', 'min:0'],
        'rincian.*.rumus' => ['nullable', 'string'],
        'rincian.*.jumlah' => ['required', 'numeric', 'min:0'],

        'pajak' => ['present', 'array'],
        'pajak.*.objekId' => ['required', 'string'],
        'pajak.*.jenis' => ['required', 'in:pph,bphtb'],
        'pajak.*.layananPajak' => ['nullable', 'string'],
        'pajak.*.dasar' => ['required', 'numeric', 'min:0'],
        'pajak.*.tarif' => ['required', 'numeric', 'min:0'],
        'pajak.*.npoptkp' => ['nullable', 'numeric', 'min:0'],
        'pajak.*.nilaiKenaPajak' => ['nullable', 'numeric', 'min:0'],
        'pajak.*.pernah' => ['nullable', 'in:ya,tidak,1,0'],
        'pajak.*.jumlahAhliWaris' => ['nullable', 'integer', 'min:0'],
        'pajak.*.penerima' => ['nullable', 'integer', 'min:0'],
        'pajak.*.jumlahPenerima' => ['nullable', 'integer', 'min:0'],
        'pajak.*.sisaAhliWaris' => ['nullable', 'integer', 'min:0'],
        'pajak.*.jumlah' => ['required', 'numeric', 'min:0'],
    ]);

    // Periksa keterkaitan layanan, objek, rincian, dan pajak.
    $layananIds = collect($data['layanan'])
        ->pluck('id')
        ->map(fn ($value) => (int) $value)
        ->all();

    $objekIds = collect($data['objek'])
        ->pluck('id')
        ->all();

    if (count($objekIds) !== count(array_unique($objekIds))) {
        return response()->json([
            'message' => 'Terdapat ID objek yang sama.',
        ], 422);
    }

    foreach ($data['rincian'] as $item) {
        if (!in_array((int) $item['layananId'], $layananIds, true)) {
            return response()->json([
                'message' => 'Ada rincian dengan layanan yang tidak dipilih.',
            ], 422);
        }

        if (
            !empty($item['objekId']) &&
            !in_array($item['objekId'], $objekIds, true)
        ) {
            return response()->json([
                'message' => 'Ada rincian yang mengacu pada objek tidak tersedia.',
            ], 422);
        }
    }

    foreach ($data['pajak'] as $item) {
        if (!in_array($item['objekId'], $objekIds, true)) {
            return response()->json([
                'message' => 'Ada pajak yang mengacu pada objek tidak tersedia.',
            ], 422);
        }
    }

    // Hitung ulang total dari data rincian dan pajak.
    $subtotalLayanan = collect($data['rincian'])->sum('jumlah');

    $subtotalPph = collect($data['pajak'])
        ->where('jenis', 'pph')
        ->sum('jumlah');

    $subtotalBphtb = collect($data['pajak'])
        ->where('jenis', 'bphtb')
        ->sum('jumlah');

    $totalEstimasi = $subtotalLayanan
        + $subtotalPph
        + $subtotalBphtb;

    $estimasi = DB::transaction(function () use (
        $id,
        $data,
        $subtotalLayanan,
        $subtotalPph,
        $subtotalBphtb,
        $totalEstimasi
    ) {
        $estimasiLama = DB::table('estimasi_biaya')
    ->where('id', $id)
    ->whereNull('deleted_at')
    ->lockForUpdate()
    ->first();

        if (!$estimasiLama) {
            abort(404, 'Data estimasi biaya tidak ditemukan.');
        }

// Tolak perubahan jika keputusan klien sudah final.
if ($estimasiLama->status !== 'menunggu_konfirmasi') {
    return response()->json([
        'success' => false,
        'message' => 'Estimasi biaya sudah mendapat keputusan klien dan tidak dapat diubah.',
    ], 409);
}


        $this->lockClientReference($data);

        // Nomor estimasi dan status lama tetap dipertahankan.
        DB::table('estimasi_biaya')
            ->where('id', $id)
            ->update([
                'tanggal_estimasi' => $data['tanggal_estimasi'],
                'dibuat_oleh' => $data['dibuat_oleh'] ?? null,
                'sumber_klien' => $data['sumber_klien'],
                'jenis_klien' => $data['jenis_klien'],
                'klien_id' => $data['klien_id'] ?? null,
                'nama_klien' => $data['nama_klien'] ?? null,
                'kontak_klien' => $data['kontak_klien'] ?? null,
                'email_klien' => $data['email_klien'] ?? null,
                'alamat_klien' => $data['alamat_klien'] ?? null,
                'subtotal_layanan' => $subtotalLayanan,
                'subtotal_pph' => $subtotalPph,
                'subtotal_bphtb' => $subtotalBphtb,
                'total_estimasi' => $totalEstimasi,
                'updated_at' => now(),
            ]);

        // Ganti rincian anak dalam transaksi yang sama.
        foreach ([
            'estimasi_biaya_layanan',
            'estimasi_biaya_objek',
            'estimasi_biaya_rincian',
            'estimasi_biaya_pajak',
        ] as $tabel) {
            DB::table($tabel)
                ->where('estimasi_biaya_id', $id)
                ->delete();
        }

        foreach ($data['layanan'] as $index => $item) {
            DB::table('estimasi_biaya_layanan')->insert([
                'estimasi_biaya_id' => $id,
                'layanan_id' => $item['id'],
                'layanan_utama' => $item['utama'] ?? null,
                'uraian_layanan' => $item['uraian'],
                'urutan' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($data['objek'] as $index => $item) {
            DB::table('estimasi_biaya_objek')->insert([
                'estimasi_biaya_id' => $id,
                'objek_uuid' => $item['id'],
                'alas_hak' => $item['alasHak'],
                'nomor' => $item['nomor'],
                'pemegang_hak' => $item['pemegangHak'] ?? null,
                'luas_tanah' => $item['luasTanah'] ?? 0,
                'luas_bangunan' => $item['luasBangunan'] ?? 0,
                'njop' => $item['njop'] ?? 0,
                'nilai_transaksi' => $item['nilaiTransaksi'] ?? 0,
                'lokasi' => $item['lokasi'] ?? null,
                'provinsi_id' => $item['provinsiId'] ?? null,
                'provinsi_nama' => $item['provinsiNama'] ?? null,
                'kabupaten_id' => $item['kabupatenId'] ?? null,
                'kabupaten_nama' => $item['kabupatenNama'] ?? null,
                'kecamatan_id' => $item['kecamatanId'] ?? null,
                'kecamatan_nama' => $item['kecamatanNama'] ?? null,
                'kelurahan_id' => $item['kelurahanId'] ?? null,
                'kelurahan_nama' => $item['kelurahanNama'] ?? null,
                'urutan' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($data['rincian'] as $index => $item) {
            DB::table('estimasi_biaya_rincian')->insert([
                'estimasi_biaya_id' => $id,
                'layanan_id' => $item['layananId'],
                'objek_uuid' => $item['objekId'] ?? null,
                'uraian_layanan' => $item['uraian'],
                'dasar_perhitungan' => $item['dasarKode'],
                'persentase' => $item['persen'] ?? null,
                'tarif_per_m2' => $item['tarif'] ?? null,
                'nominal_manual' => $item['nominal'] ?? null,
                'rumus' => $item['rumus'] ?? null,
                'jumlah' => $item['jumlah'],
                'urutan' => $index + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($data['pajak'] as $item) {
            DB::table('estimasi_biaya_pajak')->insert([
                'estimasi_biaya_id' => $id,
                'objek_uuid' => $item['objekId'],
                'jenis_pajak' => $item['jenis'],
                'jenis_layanan_pajak' => $item['layananPajak'] ?? null,
                'dasar_pengenaan' => $item['dasar'],
                'tarif' => $item['tarif'],
                'npoptkp' => $item['npoptkp'] ?? 0,
                'nilai_kena_pajak' => $item['nilaiKenaPajak'] ?? 0,
                'pernah_memperoleh_hak' => $item['pernah'] ?? null,
                'jumlah_ahli_waris' => $item['jumlahAhliWaris'] ?? null,
                'jumlah_penerima_hak' =>
                    $item['jumlahPenerima'] ?? $item['penerima'] ?? null,
                'sisa_ahli_waris' => $item['sisaAhliWaris'] ?? null,
                'jumlah' => $item['jumlah'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return [
            'id' => $estimasiLama->id,
            'nomor_estimasi' => $estimasiLama->nomor_estimasi,
        ];
    });

    return response()->json([
        'success' => true,
        'message' => 'Perubahan estimasi biaya berhasil disimpan.',
        'estimasi' => $estimasi,
        'subtotal_layanan' => $subtotalLayanan,
        'subtotal_pph' => $subtotalPph,
        'subtotal_bphtb' => $subtotalBphtb,
        'total_estimasi' => $totalEstimasi,
    ]);
}

/*
|--------------------------------------------------------------------------
| HAPUS SEMENTARA ESTIMASI BIAYA
|--------------------------------------------------------------------------
*/

public function destroy($id)
{
    $estimasi = DB::table('estimasi_biaya')
        ->where('id', $id)
        ->whereNull('deleted_at')
        ->first();

    if (!$estimasi) {
        return response()->json([
            'success' => false,
            'message' => 'Estimasi biaya tidak ditemukan atau sudah dihapus.'
        ], 404);
    }

    DB::table('estimasi_biaya')
        ->where('id', $id)
        ->whereNull('deleted_at')
        ->update([
            'deleted_at' => now(),
            'updated_at' => now()
        ]);

    return response()->json([
        'success' => true,
        'message' => 'Estimasi biaya berhasil dipindahkan ke arsip penghapusan.',
        'nomor_estimasi' => $estimasi->nomor_estimasi
    ]);
}

/*
|--------------------------------------------------------------------------
| DAFTAR ARSIP ESTIMASI BIAYA
|--------------------------------------------------------------------------
*/

public function arsip(Request $request)
{
    $pencarian = trim((string) $request->query('cari', ''));

    $query = DB::table('estimasi_biaya')
        ->whereNotNull('deleted_at');

    if ($pencarian !== '') {
        $query->where(function ($q) use ($pencarian) {
            $q->where('nomor_estimasi', 'like', "%{$pencarian}%")
              ->orWhere('nama_klien', 'like', "%{$pencarian}%");
        });
    }

    $daftarArsip = $query
        ->orderByDesc('deleted_at')
        ->paginate(10)
        ->withQueryString();

    return view('order.estimasi-biaya.arsip', compact(
        'daftarArsip',
        'pencarian'
    ));
}

/*
|--------------------------------------------------------------------------
| PULIHKAN ESTIMASI BIAYA DARI ARSIP
|--------------------------------------------------------------------------
*/

public function restore($id)
{
    $estimasi = DB::table('estimasi_biaya')
        ->where('id', $id)
        ->whereNotNull('deleted_at')
        ->first();

    if (!$estimasi) {
        return response()->json([
            'success' => false,
            'message' => 'Estimasi tidak ditemukan dalam arsip.'
        ], 404);
    }

    $dipulihkan = DB::table('estimasi_biaya')
        ->where('id', $id)
        ->whereNotNull('deleted_at')
        ->update([
            'deleted_at' => null,
            'updated_at' => now()
        ]);

    if (!$dipulihkan) {
        return response()->json([
            'success' => false,
            'message' => 'Estimasi gagal dipulihkan.'
        ], 409);
    }

    return response()->json([
        'success' => true,
        'message' => 'Estimasi biaya berhasil dipulihkan.',
        'nomor_estimasi' => $estimasi->nomor_estimasi
    ]);
}


/*
|--------------------------------------------------------------------------
| UPDATE STATUS ESTIMASI - KEPUTUSAN KLIEN
|--------------------------------------------------------------------------
*/

public function updateStatus(Request $request, $id)
{
    // Validasi keputusan klien
    $data = $request->validate([
        'status' => [
            'required',
            'in:disetujui,tidak_dilanjutkan',
        ],
    ]);

    // Proses dalam transaksi agar pemeriksaan dan perubahan status konsisten
    return DB::transaction(function () use ($id, $data) {

        // Pastikan estimasi masih aktif dan kunci baris selama proses
        $estimasi = DB::table('estimasi_biaya')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first();

        if (!$estimasi) {
            return response()->json([
                'message' => 'Estimasi biaya tidak ditemukan atau sudah diarsipkan.',
            ], 404);
        }

        // Keputusan yang sudah final tidak boleh diubah kembali
        if ($estimasi->status !== 'menunggu_konfirmasi') {
            return response()->json([
                'message' => 'Keputusan klien sudah ditetapkan dan tidak dapat diubah kembali.',
            ], 409);
        }

        // Simpan keputusan klien
        DB::table('estimasi_biaya')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->where('status', 'menunggu_konfirmasi')
            ->update([
                'status' => $data['status'],
                'updated_at' => now(),
            ]);

        return response()->json([
            'message' => 'Keputusan klien berhasil disimpan.',
            'status' => $data['status'],
        ]);
    });
}


}

