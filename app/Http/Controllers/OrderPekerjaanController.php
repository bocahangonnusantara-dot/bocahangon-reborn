<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class OrderPekerjaanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD BUAT ORDER
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        // PENCARIAN DAN FILTER PERIODE

        $pencarian = trim((string) $request->query('cari', ''));

        $bulan = (string) $request->query(
            'bulan',
            now()->format('m')
        );

        $tahun = (string) $request->query(
            'tahun',
            now()->format('Y')
        );


        // VALIDASI FILTER BULAN

        if (
            $bulan !== 'semua' &&
            (
                !ctype_digit($bulan) ||
                (int) $bulan < 1 ||
                (int) $bulan > 12
            )
        ) {
            $bulan = now()->format('m');
        }

        if ($bulan !== 'semua') {
            $bulan = str_pad($bulan, 2, '0', STR_PAD_LEFT);
        }


        // VALIDASI FILTER TAHUN

        if (
            !preg_match('/^\d{4}$/', $tahun) ||
            (int) $tahun < 2026 ||
            (int) $tahun > now()->year + 1
        ) {
            $tahun = now()->format('Y');
        }


        // FILTER PERIODE

        $filterPeriode = function ($query) use ($bulan, $tahun) {

            $query->whereYear('tanggal_order', (int) $tahun);

            if ($bulan !== 'semua') {
                $query->whereMonth('tanggal_order', (int) $bulan);
            }

            return $query;
        };


        // QUERY DAFTAR ORDER PEKERJAAN

        $query = DB::table('order_pekerjaan')
            ->whereNull('order_pekerjaan.deleted_at')
            ->select('order_pekerjaan.*')

            ->selectSub(function ($subquery) {

                $subquery->from('order_pekerjaan_layanan')
                    ->select('uraian_layanan')
                    ->whereColumn(
                        'order_pekerjaan_layanan.order_pekerjaan_id',
                        'order_pekerjaan.id'
                    )
                    ->orderBy('urutan')
                    ->orderBy('id')
                    ->limit(1);

            }, 'nama_layanan')

            ->selectSub(function ($subquery) {

                $subquery->from('order_pekerjaan_layanan')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'order_pekerjaan_layanan.order_pekerjaan_id',
                        'order_pekerjaan.id'
                    );

            }, 'jumlah_layanan');


        // TERAPKAN FILTER PERIODE

        $filterPeriode($query);


        // PENCARIAN ORDER

        if ($pencarian !== '') {

            $query->where(function ($q) use ($pencarian) {

                $q->where(
                    'nomor_order',
                    'like',
                    "%{$pencarian}%"
                )

                ->orWhere(
                    'nama_klien',
                    'like',
                    "%{$pencarian}%"
                );

            });
        }


        // DAFTAR ORDER DAN PAGINATION

        $daftarOrder = $query
            ->orderByDesc('order_pekerjaan.id')
            ->paginate(10)
            ->withQueryString();


        // STATISTIK ORDER BERDASARKAN PERIODE

        $statistik = $filterPeriode(
            DB::table('order_pekerjaan')
                ->whereNull('deleted_at')
        );


        // TOTAL ORDER

        $totalOrder = (clone $statistik)
            ->count();


        // ORDER BARU

        $orderBaru = (clone $statistik)
            ->where('status', 'baru')
            ->count();


        // ORDER DALAM PROSES

        $dalamProses = (clone $statistik)
            ->where('status', 'dalam_proses')
            ->count();


        // ORDER SELESAI

        $orderSelesai = (clone $statistik)
            ->where('status', 'selesai')
            ->count();


        // KIRIM DATA KE DASHBOARD BUAT ORDER

        return view('order.buat-order.index', compact(
            'daftarOrder',
            'totalOrder',
            'orderBaru',
            'dalamProses',
            'orderSelesai',
            'pencarian',
            'bulan',
            'tahun'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | FORMULIR BUAT ORDER
    |--------------------------------------------------------------------------
    */

   public function create(Request $request)
    {
        // DATA MASTER KATEGORI LAYANAN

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


        // DATA MASTER LAYANAN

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


        

        // ==========================================
// DATA AWAL ORDER
// ==========================================

$estimasiAsal = null;

$dataEstimasiAsal = null;


// ==========================================
// PEMERIKSAAN SUMBER ESTIMASI BIAYA
// ==========================================

if ($request->has('estimasi_id')) {

    $request->validate([
        'estimasi_id' => 'required|integer|min:1',
    ]);

    $estimasiId = (int) $request->query('estimasi_id');


    // AMBIL ESTIMASI ASAL

    $estimasiAsal = DB::table('estimasi_biaya')
        ->where('id', $estimasiId)
        ->whereNull('deleted_at')
        ->first();


    // PASTIKAN ESTIMASI TERSEDIA

    abort_if(
        !$estimasiAsal,
        404,
        'Estimasi biaya tidak ditemukan.'
    );


    // PASTIKAN ESTIMASI SUDAH DISETUJUI

    abort_if(
        $estimasiAsal->status !== 'disetujui',
        403,
        'Hanya estimasi yang telah disetujui dapat ditindaklanjuti.'
    );


    // PERIKSA APAKAH ORDER SUDAH PERNAH DIBUAT

    $orderTersedia = DB::table('order_pekerjaan')
        ->where('estimasi_biaya_id', $estimasiId)
        ->first();


    if ($orderTersedia) {

    abort_if(
        $orderTersedia->deleted_at !== null,
        409,
        'Order dari estimasi ini sudah tersedia dalam arsip.'
    );

    return redirect()->route(
        'order.buat-order.show',
        $orderTersedia->id
    );
}

// ==========================================
// DATA IDENTITAS KLIEN DARI ESTIMASI ASAL
// ==========================================

$dataEstimasiAsal = [

    'klien' => [

        'sumber_klien' =>
            $estimasiAsal->sumber_klien,

        'jenis_klien' =>
            $estimasiAsal->jenis_klien,

        'klien_id' =>
            $estimasiAsal->klien_id,

        'nama_klien' =>
            $estimasiAsal->nama_klien,

        'kontak_klien' =>
            $estimasiAsal->kontak_klien,

        'email_klien' =>
            $estimasiAsal->email_klien,

        'alamat_klien' =>
            $estimasiAsal->alamat_klien,

    ],

    // ==========================================
// DAFTAR LAYANAN ESTIMASI ASAL
// ==========================================

'layanan' => DB::table('estimasi_biaya_layanan')

    ->where('estimasi_biaya_id', $estimasiId)

    ->orderBy('urutan')

    ->orderBy('id')

    ->get()

    ->map(function ($item) {

        return [

            'id' =>
                (int) $item->layanan_id,

            'utama' =>
                $item->layanan_utama,

            'uraian' =>
                $item->uraian_layanan,

        ];

    })

    ->values()

    ->all(),

    // ==========================================
// DAFTAR OBJEK ESTIMASI ASAL
// ==========================================

'objek' => DB::table('estimasi_biaya_objek')

    ->where('estimasi_biaya_id', $estimasiId)

    ->orderBy('urutan')

    ->orderBy('id')

    ->get()

    ->map(function ($item) {

        return [

            'id' =>
                $item->objek_uuid,

            'alasHak' =>
                $item->alas_hak,

            'nomor' =>
                $item->nomor,

            'pemegangHak' =>
                $item->pemegang_hak,

            'luasTanah' =>
                (float) $item->luas_tanah,

            'luasBangunan' =>
                (float) $item->luas_bangunan,

            'njop' =>
                (float) $item->njop,

            'nilaiTransaksi' =>
                (float) $item->nilai_transaksi,

            'lokasi' =>
                $item->lokasi,

            'provinsiId' =>
                $item->provinsi_id,

            'provinsiNama' =>
                $item->provinsi_nama,

            'kabupatenId' =>
                $item->kabupaten_id,

            'kabupatenNama' =>
                $item->kabupaten_nama,

            'kecamatanId' =>
                $item->kecamatan_id,

            'kecamatanNama' =>
                $item->kecamatan_nama,

            'kelurahanId' =>
                $item->kelurahan_id,

            'kelurahanNama' =>
                $item->kelurahan_nama,

        ];

    })

    ->values()

    ->all(),

    // ==========================================
// RINCIAN BIAYA ESTIMASI ASAL
// ==========================================

'rincian' => DB::table('estimasi_biaya_rincian')

    ->where('estimasi_biaya_id', $estimasiId)

    ->orderBy('urutan')

    ->orderBy('id')

    ->get()

    ->map(function ($item) {

        return [

            'layananId' =>
                (int) $item->layanan_id,

            'objekId' =>
                $item->objek_uuid,

            'uraian' =>
                $item->uraian_layanan,

            'dasarKode' =>
                $item->dasar_perhitungan,

            'persen' =>
                $item->persentase !== null
                    ? (float) $item->persentase
                    : null,

            'tarif' =>
                $item->tarif_per_m2 !== null
                    ? (float) $item->tarif_per_m2
                    : null,

            'nominal' =>
                $item->nominal_manual !== null
                    ? (float) $item->nominal_manual
                    : null,

            'rumus' =>
                $item->rumus,

            'jumlah' =>
                (float) $item->jumlah,

        ];

    })

    ->values()

    ->all(),

    // ==========================================
// KOMPONEN PAJAK ESTIMASI ASAL
// ==========================================

'pajak' => DB::table('estimasi_biaya_pajak')

    ->where('estimasi_biaya_id', $estimasiId)

    ->orderBy('id')

    ->get()

    ->map(function ($item) {

        return [

            'objekId' =>
                $item->objek_uuid,

            'jenis' =>
                $item->jenis_pajak,

            'layananPajak' =>
                $item->jenis_layanan_pajak,

            'dasar' =>
                (float) $item->dasar_pengenaan,

            'tarif' =>
                (float) $item->tarif,

            'npoptkp' =>
                (float) $item->npoptkp,

            'nilaiKenaPajak' =>
                (float) $item->nilai_kena_pajak,

            'pernah' =>
                $item->pernah_memperoleh_hak,

            'jumlahAhliWaris' =>
                $item->jumlah_ahli_waris !== null
                    ? (int) $item->jumlah_ahli_waris
                    : null,

            'jumlahPenerima' =>
                $item->jumlah_penerima_hak !== null
                    ? (int) $item->jumlah_penerima_hak
                    : null,

            'sisaAhliWaris' =>
                $item->sisa_ahli_waris !== null
                    ? (int) $item->sisa_ahli_waris
                    : null,

            'jumlah' =>
                (float) $item->jumlah,

        ];

    })

    ->values()

    ->all(),

];
    }



        // TAMPILKAN FORMULIR BUAT ORDER

return view(
    'order.buat-order.create',
    compact(
        'kategoriLayanan',
        'daftarLayanan',
        'estimasiAsal',
        'dataEstimasiAsal'
    )
);
    }
        /*
    |--------------------------------------------------------------------------
    | DETAIL ORDER PEKERJAAN
    |--------------------------------------------------------------------------
    */

    public function show(int $id)
    {
        // ==========================================
        // 01. DATA UTAMA ORDER
        // ==========================================

        $order = DB::table('order_pekerjaan')

            ->where('id', $id)

            ->whereNull('deleted_at')

            ->first();


        // PASTIKAN ORDER TERSEDIA

        abort_if(
            !$order,
            404,
            'Order pekerjaan tidak ditemukan.'
        );


        // ==========================================
        // 02. DATA ESTIMASI ASAL
        // ==========================================

        $estimasiAsal = null;

        if ($order->estimasi_biaya_id) {

            $estimasiAsal = DB::table('estimasi_biaya')

                ->where(
                    'id',
                    $order->estimasi_biaya_id
                )

                ->first();

        }


        // ==========================================
        // 03. DAFTAR LAYANAN ORDER
        // ==========================================

        $daftarLayanan = DB::table(
            'order_pekerjaan_layanan'
        )

            ->where('order_pekerjaan_id', $id)

            ->orderBy('urutan')

            ->orderBy('id')

            ->get();


        // ==========================================
        // 04. DAFTAR OBJEK ORDER
        // ==========================================

        $daftarObjek = DB::table(
            'order_pekerjaan_objek'
        )

            ->where('order_pekerjaan_id', $id)

            ->orderBy('urutan')

            ->orderBy('id')

            ->get();


        // ==========================================
        // 05. RINCIAN BIAYA ORDER
        // ==========================================

        $daftarRincian = DB::table(
            'order_pekerjaan_rincian'
        )

            ->where('order_pekerjaan_id', $id)

            ->orderBy('urutan')

            ->orderBy('id')

            ->get();


        // ==========================================
        // 06. DAFTAR PAJAK ORDER
        // ==========================================

        $daftarPajak = DB::table(
            'order_pekerjaan_pajak'
        )

            ->where('order_pekerjaan_id', $id)

            ->orderBy('id')

            ->get();


        // ==========================================
        // 07. REFERENSI OBJEK
        // ==========================================

        $objekMap = $daftarObjek
            ->keyBy('objek_uuid');


        // ==========================================
        // 08. TAMPILKAN DETAIL ORDER
        // ==========================================

        return view(

            'order.buat-order.show',

            compact(

                'order',

                'estimasiAsal',

                'daftarLayanan',

                'daftarObjek',

                'daftarRincian',

                'daftarPajak',

                'objekMap'

            )

        );
    }
    /*
|--------------------------------------------------------------------------
| EDIT ORDER PEKERJAAN
|--------------------------------------------------------------------------
*/

public function edit(int $id)
{
    // 01. AMBIL DATA ORDER

    $order = DB::table('order_pekerjaan')
        ->where('id', $id)
        ->whereNull('deleted_at')
        ->first();

    abort_if(
        !$order,
        404,
        'Order pekerjaan tidak ditemukan.'
    );


    // 02. DATA MASTER KATEGORI LAYANAN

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


    // 03. DATA MASTER LAYANAN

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


    // 04. ESTIMASI ASAL

    $estimasiAsal = null;

    if ($order->estimasi_biaya_id) {

        $estimasiAsal = DB::table('estimasi_biaya')
            ->where('id', $order->estimasi_biaya_id)
            ->first();
    }


    // 05. DATA EDIT ORDER

    $dataOrderEdit = [

        // IDENTITAS KLIEN

        'klien' => [
            'sumber_klien' => $order->sumber_klien,
            'jenis_klien' => $order->jenis_klien,
            'klien_id' => $order->klien_id,
            'nama_klien' => $order->nama_klien,
            'kontak_klien' => $order->kontak_klien,
            'email_klien' => $order->email_klien,
            'alamat_klien' => $order->alamat_klien,
        ],


        // DAFTAR LAYANAN

        'layanan' => DB::table('order_pekerjaan_layanan')
            ->where('order_pekerjaan_id', $id)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->map(function ($item) {

                return [
                    'id' => (int) $item->layanan_id,
                    'utama' => $item->layanan_utama,
                    'uraian' => $item->uraian_layanan,
                ];

            })
            ->values()
            ->all(),


        // DATA OBJEK

        'objek' => DB::table('order_pekerjaan_objek')
            ->where('order_pekerjaan_id', $id)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->map(function ($item) {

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

            })
            ->values()
            ->all(),


        // RINCIAN BIAYA

        'rincian' => DB::table('order_pekerjaan_rincian')
            ->where('order_pekerjaan_id', $id)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->map(function ($item) {

                return [
                    'layananId' => (int) $item->layanan_id,

                    'objekId' => $item->objek_uuid,

                    'uraian' => $item->uraian_layanan,

                    'dasarKode' => $item->dasar_perhitungan,

                    'persen' => $item->persentase !== null
                        ? (float) $item->persentase
                        : null,

                    'tarif' => $item->tarif_per_m2 !== null
                        ? (float) $item->tarif_per_m2
                        : null,

                    'nominal' => $item->nominal_manual !== null
                        ? (float) $item->nominal_manual
                        : null,

                    'rumus' => $item->rumus,

                    'jumlah' => (float) $item->jumlah,
                ];

            })
            ->values()
            ->all(),


        // KOMPONEN PAJAK

        'pajak' => DB::table('order_pekerjaan_pajak')
            ->where('order_pekerjaan_id', $id)
            ->orderBy('id')
            ->get()
            ->map(function ($item) {

                return [
                    'objekId' => $item->objek_uuid,

                    'jenis' => $item->jenis_pajak,

                    'layananPajak' => $item->jenis_layanan_pajak,

                    'dasar' => (float) $item->dasar_pengenaan,

                    'tarif' => (float) $item->tarif,

                    'npoptkp' => (float) $item->npoptkp,

                    'nilaiKenaPajak' => (float) $item->nilai_kena_pajak,

                    'pernah' => $item->pernah_memperoleh_hak,

                    'jumlahAhliWaris' => $item->jumlah_ahli_waris !== null
                        ? (int) $item->jumlah_ahli_waris
                        : null,

                    'jumlahPenerima' => $item->jumlah_penerima_hak !== null
                        ? (int) $item->jumlah_penerima_hak
                        : null,

                    'sisaAhliWaris' => $item->sisa_ahli_waris !== null
                        ? (int) $item->sisa_ahli_waris
                        : null,

                    'jumlah' => (float) $item->jumlah,
                ];

            })
            ->values()
            ->all(),

    ];


    // 06. DATA AWAL ESTIMASI

    $dataEstimasiAsal = null;


    // 07. TAMPILKAN FORMULIR EDIT ORDER

    return view(
        'order.buat-order.create',
        compact(
            'order',
            'kategoriLayanan',
            'daftarLayanan',
            'estimasiAsal',
            'dataEstimasiAsal',
            'dataOrderEdit'
        )
    );
}
        /*
    |--------------------------------------------------------------------------
    | SIMPAN ORDER PEKERJAAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
{
    return $this->simpanOrder($request);
}

public function update(Request $request, int $id)
{
    return $this->simpanOrder($request, $id);
}
/*
|--------------------------------------------------------------------------
| HAPUS ORDER PEKERJAAN (SOFT DELETE)
|--------------------------------------------------------------------------
*/

public function destroy(int $id)
{
    $hasil = DB::transaction(function () use ($id) {

        // 01. AMBIL DAN KUNCI DATA ORDER

        $order = DB::table('order_pekerjaan')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first();


        // 02. PASTIKAN ORDER TERSEDIA

        abort_if(
            !$order,
            404,
            'Order pekerjaan tidak ditemukan atau telah diarsipkan.'
        );


        // 03. VALIDASI STATUS ORDER

        if ($order->status !== 'baru') {

            throw ValidationException::withMessages([
                'status' => [
                    'Hanya Order berstatus Baru yang dapat dihapus.'
                ],
            ]);

        }


        // 04. PINDAHKAN ORDER KE ARSIP

        $waktu = now();

        DB::table('order_pekerjaan')
            ->where('id', $id)
            ->update([
                'deleted_at' => $waktu,
                'updated_at' => $waktu,
            ]);


        // 05. HASIL PENGHAPUSAN

        return [
            'id' => $order->id,
            'nomor_order' => $order->nomor_order,
        ];

    }, 3);


    // 06. RESPONSE BERHASIL

    return response()->json([
        'success' => true,
        'message' => 'Order pekerjaan berhasil dipindahkan ke arsip.',
        'id' => $hasil['id'],
        'nomor_order' => $hasil['nomor_order'],
    ]);
}
/*
|--------------------------------------------------------------------------
| ARSIP ORDER PEKERJAAN
|--------------------------------------------------------------------------
*/

public function arsip(Request $request)
{
    // 01. PENCARIAN

    $pencarian = trim(
        (string) $request->input('cari', '')
    );


    // 02. QUERY ORDER YANG DIARSIPKAN

    $query = DB::table('order_pekerjaan')
        ->whereNotNull('deleted_at');


    // 03. TOTAL ORDER DIARSIPKAN

    $totalArsip = (clone $query)->count();


    // 04. FILTER PENCARIAN

    if ($pencarian !== '') {

        $query->where(function ($q) use ($pencarian) {

            $q->where(
                'nomor_order',
                'like',
                '%' . $pencarian . '%'
            )
            ->orWhere(
                'nama_klien',
                'like',
                '%' . $pencarian . '%'
            );

        });

    }


    // 05. DAFTAR ORDER DIARSIPKAN

    $daftarArsip = $query
        ->orderByDesc('deleted_at')
        ->orderByDesc('id')
        ->paginate(10)
        ->withQueryString();


    // 06. TAMPILKAN HALAMAN ARSIP

    return view('order.buat-order.arsip', compact(
        'daftarArsip',
        'totalArsip',
        'pencarian'
    ));
}
/*
|--------------------------------------------------------------------------
| PULIHKAN ORDER PEKERJAAN
|--------------------------------------------------------------------------
*/

public function restore(int $id)
{
    $hasil = DB::transaction(function () use ($id) {

        // 01. AMBIL DAN KUNCI DATA ARSIP

        $order = DB::table('order_pekerjaan')
            ->where('id', $id)
            ->whereNotNull('deleted_at')
            ->lockForUpdate()
            ->first();


        // 02. VALIDASI DATA ARSIP

        abort_if(
            !$order,
            404,
            'Order pekerjaan tidak ditemukan dalam arsip.'
        );


        // 03. PULIHKAN ORDER

        DB::table('order_pekerjaan')
            ->where('id', $id)
            ->update([
                'deleted_at' => null,
                'updated_at' => now(),
            ]);


        // 04. HASIL PEMULIHAN

        return [
            'id' => $order->id,
            'nomor_order' => $order->nomor_order,
        ];

    }, 3);


    // 05. RESPONSE BERHASIL

    return response()->json([
        'success' => true,
        'message' => 'Order pekerjaan berhasil dipulihkan.',
        'id' => $hasil['id'],
        'nomor_order' => $hasil['nomor_order'],
    ]);
}
private function simpanOrder(
    Request $request,
    ?int $id = null
) {
        // ==========================================
        // 01. VALIDASI DATA ORDER
        // ==========================================

        $validated = $request->validate([

            // INFORMASI ORDER

            'tanggal_order' => 'required|date',
            'estimasi_biaya_id' => 'nullable|integer|exists:estimasi_biaya,id',
            'dibuat_oleh' => 'nullable|string|max:255',


            // IDENTITAS KLIEN

            'sumber_klien' => 'required|in:terdaftar,manual',
            'jenis_klien' => 'required|in:perorangan,badan_hukum',

            'klien_id' => 'nullable|required_if:sumber_klien,terdaftar|integer|min:1',

            'nama_klien' => 'nullable|required_if:sumber_klien,manual|string|max:255',
            'kontak_klien' => 'nullable|string|max:255',
            'email_klien' => 'nullable|email|max:255',
            'alamat_klien' => 'nullable|string',


            // PEMILIHAN LAYANAN

            'layanan' => 'required|array|min:1',

            'layanan.*.id' => 'required|integer|distinct|exists:layanan,id',
            'layanan.*.utama' => 'nullable|string|max:255',
            'layanan.*.uraian' => 'required|string',


            // DATA OBJEK

            'objek' => 'present|array',

            'objek.*.id' => 'required|string|max:100|distinct',
            'objek.*.alasHak' => 'required|string|max:255',
            'objek.*.nomor' => 'required|string|max:255',
            'objek.*.pemegangHak' => 'nullable|string|max:255',

            'objek.*.luasTanah' => 'nullable|numeric|min:0',
            'objek.*.luasBangunan' => 'nullable|numeric|min:0',

            'objek.*.njop' => 'nullable|numeric|min:0',
            'objek.*.nilaiTransaksi' => 'nullable|numeric|min:0',

            'objek.*.lokasi' => 'nullable|string',

            'objek.*.provinsiId' => 'nullable|string|max:30',
            'objek.*.provinsiNama' => 'nullable|string|max:255',

            'objek.*.kabupatenId' => 'nullable|string|max:30',
            'objek.*.kabupatenNama' => 'nullable|string|max:255',

            'objek.*.kecamatanId' => 'nullable|string|max:30',
            'objek.*.kecamatanNama' => 'nullable|string|max:255',

            'objek.*.kelurahanId' => 'nullable|string|max:30',
            'objek.*.kelurahanNama' => 'nullable|string|max:255',


            // RINCIAN BIAYA LAYANAN

            'rincian' => 'required|array|min:1',

            'rincian.*.layananId' => 'required|integer|exists:layanan,id',
            'rincian.*.objekId' => 'nullable|string|max:100',

            'rincian.*.uraian' => 'required|string',
            'rincian.*.dasarKode' => 'required|string|max:30',

            'rincian.*.persen' => 'nullable|numeric|min:0',
            'rincian.*.tarif' => 'nullable|numeric|min:0',
            'rincian.*.nominal' => 'nullable|numeric|min:0',

            'rincian.*.rumus' => 'nullable|string',
            'rincian.*.jumlah' => 'required|numeric|min:0',


            // PERHITUNGAN PAJAK

            'pajak' => 'present|array',

            'pajak.*.objekId' => 'required|string|max:100',

            'pajak.*.jenis' => 'required|in:pph,bphtb',
            'pajak.*.layananPajak' => 'nullable|string|max:30',

            'pajak.*.dasar' => 'required|numeric|min:0',
            'pajak.*.tarif' => 'required|numeric|min:0',

            'pajak.*.npoptkp' => 'nullable|numeric|min:0',
            'pajak.*.nilaiKenaPajak' => 'nullable|numeric|min:0',

            'pajak.*.pernah' => 'nullable|in:ya,tidak,1,0',

            'pajak.*.jumlahAhliWaris' => 'nullable|integer|min:0',
            'pajak.*.penerima' => 'nullable|integer|min:0',
            'pajak.*.jumlahPenerima' => 'nullable|integer|min:0',
            'pajak.*.sisaAhliWaris' => 'nullable|integer|min:0',

            'pajak.*.jumlah' => 'required|numeric|min:0',


            // CATATAN ORDER

            'catatan' => 'nullable|string',

        ]);
                // ==========================================
        // 02. VALIDASI IDENTITAS KLIEN
        // ==========================================

                // ==========================================
        // 03. VALIDASI RELASI LAYANAN DAN OBJEK
        // ==========================================

        $layananIds = collect($validated['layanan'])
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $objekIds = collect($validated['objek'])
            ->pluck('id')
            ->all();


        // PASTIKAN LAYANAN MASIH AKTIF

        $jumlahLayananAktif = DB::table('layanan')

            ->whereIn('id', $layananIds)

            ->where('aktif', true)

            ->count();

        if ($jumlahLayananAktif !== count($layananIds)) {

            throw ValidationException::withMessages([
                'layanan' => [
                    'Terdapat layanan yang tidak aktif atau tidak tersedia.'
                ],
            ]);

        }


        // VALIDASI RINCIAN BIAYA

        foreach ($validated['rincian'] as $index => $rincian) {

            if (!in_array(
                (int) $rincian['layananId'],
                $layananIds,
                true
            )) {

                throw ValidationException::withMessages([
                    "rincian.{$index}.layananId" => [
                        'Rincian biaya tidak sesuai dengan layanan terpilih.'
                    ],
                ]);

            }

            if (
                filled($rincian['objekId'] ?? null) &&
                !in_array(
                    $rincian['objekId'],
                    $objekIds,
                    true
                )
            ) {

                throw ValidationException::withMessages([
                    "rincian.{$index}.objekId" => [
                        'Objek pada rincian biaya tidak ditemukan.'
                    ],
                ]);

            }

        }


        // PASTIKAN SETIAP LAYANAN MEMILIKI RINCIAN

        $layananDalamRincian = collect($validated['rincian'])
            ->pluck('layananId')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->all();

        if (array_diff($layananIds, $layananDalamRincian)) {

            throw ValidationException::withMessages([
                'rincian' => [
                    'Setiap layanan harus memiliki rincian biaya.'
                ],
            ]);

        }


        // VALIDASI RELASI PAJAK DAN OBJEK

        $kunciPajak = [];

        foreach ($validated['pajak'] as $index => $pajak) {

            if (!in_array(
                $pajak['objekId'],
                $objekIds,
                true
            )) {

                throw ValidationException::withMessages([
                    "pajak.{$index}.objekId" => [
                        'Objek pada perhitungan pajak tidak ditemukan.'
                    ],
                ]);

            }

            $kunci = json_encode([
                $pajak['objekId'],
                $pajak['jenis'],
                $pajak['layananPajak'] ?? '',
            ]);

            if (isset($kunciPajak[$kunci])) {

                throw ValidationException::withMessages([
                    "pajak.{$index}" => [
                        'Terdapat perhitungan pajak yang sama lebih dari satu kali.'
                    ],
                ]);

            }

            $kunciPajak[$kunci] = true;

        }
                // ==========================================
        // VALIDASI NOMINAL RINCIAN BIAYA
        // ==========================================

        $objekMap = collect($validated['objek'])
            ->keyBy('id');

        foreach ($validated['rincian'] as $index => $rincian) {

            $dasar = $rincian['dasarKode'];

            $objek = $objekMap->get(
                $rincian['objekId'] ?? ''
            );

            $jumlahSeharusnya = 0;


            // DASAR NOMINAL

            if ($dasar === 'nominal') {

                $jumlahSeharusnya =
                    (float) ($rincian['nominal'] ?? 0);

            }


            // DASAR NJOP, TRANSAKSI DAN LUAS TANAH

            elseif (in_array(
                $dasar,
                ['njop', 'transaksi', 'luas'],
                true
            )) {

                if (!$objek) {

                    throw ValidationException::withMessages([
                        "rincian.{$index}.objekId" => [
                            'Dasar perhitungan membutuhkan data objek.'
                        ],
                    ]);

                }

                if ($dasar === 'njop') {

                    $jumlahSeharusnya =
                        (float) ($objek['njop'] ?? 0) *
                        (float) ($rincian['persen'] ?? 0) / 100;

                } elseif ($dasar === 'transaksi') {

                    $jumlahSeharusnya =
                        (float) ($objek['nilaiTransaksi'] ?? 0) *
                        (float) ($rincian['persen'] ?? 0) / 100;

                } elseif ($dasar === 'luas') {

                    $jumlahSeharusnya =
                        (float) ($objek['luasTanah'] ?? 0) *
                        (float) ($rincian['tarif'] ?? 0);

                }

            } else {

                throw ValidationException::withMessages([
                    "rincian.{$index}.dasarKode" => [
                        'Dasar perhitungan biaya tidak dikenali.'
                    ],
                ]);

            }


            // PEMBULATAN SESUAI JAVASCRIPT

            $jumlahSeharusnya = round($jumlahSeharusnya);


            // VALIDASI HASIL PERHITUNGAN

            if (
                abs(
                    (float) $rincian['jumlah'] -
                    $jumlahSeharusnya
                ) > 0.01
            ) {

                throw ValidationException::withMessages([
                    "rincian.{$index}.jumlah" => [
                        'Jumlah biaya tidak sesuai dengan dasar perhitungan.'
                    ],
                ]);

            }

            $validated['rincian'][$index]['jumlah'] =
                $jumlahSeharusnya;

        }
                // ==========================================
        // VALIDASI NOMINAL PERHITUNGAN PAJAK
        // ==========================================

        foreach ($validated['pajak'] as $index => $pajak) {

            $dasar = (float) $pajak['dasar'];

            $tarif = (float) $pajak['tarif'];

            $npoptkp = (float) ($pajak['npoptkp'] ?? 0);


            // PERHITUNGAN PPH

            if ($pajak['jenis'] === 'pph') {

                $nilaiKenaPajak = $dasar;

            }


            // PERHITUNGAN BPHTB

            else {

                $nilaiKenaPajak = max(
                    0,
                    $dasar - $npoptkp
                );

            }


            // HITUNG JUMLAH PAJAK

            $jumlahSeharusnya = round(
                $nilaiKenaPajak * $tarif / 100
            );


            // VALIDASI JUMLAH PAJAK

            if (
                abs(
                    (float) $pajak['jumlah'] -
                    $jumlahSeharusnya
                ) > 0.01
            ) {

                throw ValidationException::withMessages([
                    "pajak.{$index}.jumlah" => [
                        'Jumlah pajak tidak sesuai dengan dasar perhitungan.'
                    ],
                ]);

            }


            // GUNAKAN HASIL PERHITUNGAN SERVER

            $validated['pajak'][$index]['nilaiKenaPajak'] =
                $nilaiKenaPajak;

            $validated['pajak'][$index]['jumlah'] =
                $jumlahSeharusnya;

        }


                // ==========================================
        // 04. HITUNG SUBTOTAL DAN TOTAL BIAYA
        // ==========================================

        $subtotalLayanan = round(
            collect($validated['rincian'])
                ->sum('jumlah'),
            2
        );

        $subtotalPph = round(
            collect($validated['pajak'])
                ->where('jenis', 'pph')
                ->sum('jumlah'),
            2
        );

        $subtotalBphtb = round(
            collect($validated['pajak'])
                ->where('jenis', 'bphtb')
                ->sum('jumlah'),
            2
        );

        $totalBiaya = round(
            $subtotalLayanan +
            $subtotalPph +
            $subtotalBphtb,
            2
        );


        
        // ==========================================
        // 05. TRANSAKSI PENYIMPANAN ORDER
        // ==========================================

       $hasil = DB::transaction(function () use (
    $validated,
    $subtotalLayanan,
    $subtotalPph,
    $subtotalBphtb,
    $totalBiaya,
    $id
) {

        if ($validated['sumber_klien'] === 'terdaftar') {

            $perorangan =
                $validated['jenis_klien'] === 'perorangan';

            $tabelKlien = $perorangan
                ? 'client_individuals'
                : 'klien_badan_hukums';

            $kolomKontak = $perorangan
                ? 'no_hp'
                : 'no_telp';


            // AMBIL IDENTITAS KLIEN DARI DATABASE

            $tenantId = $perorangan
                ? app(\App\Services\Tenancy\ClientIndividualTenant::class)->resolve()
                : app(\App\Services\Tenancy\ClientCorporateTenant::class)->resolve();

            // Lock the parent before reading its identity or writing references.
            $parent = DB::table($tabelKlien)
                ->where('tenant_id', $tenantId)
                ->where('id', $validated['klien_id'])
                ->lockForUpdate()
                ->first(['id']);

            if (!$parent) {
                throw ValidationException::withMessages([
                    'klien_id' => ['Klien terdaftar tidak tersedia pada kantor aktif.'],
                ]);
            }

            $klien = DB::table($tabelKlien . ' as k')->where('k.tenant_id', $tenantId)

                ->leftJoin(
                    'provinces as p',
                    'k.province_id',
                    '=',
                    'p.id'
                )

                ->leftJoin(
                    'regencies as r',
                    'k.regency_id',
                    '=',
                    'r.id'
                )

                ->leftJoin(
                    'districts as d',
                    'k.district_id',
                    '=',
                    'd.id'
                )

                ->leftJoin(
                    'villages as v',
                    'k.village_id',
                    '=',
                    'v.id'
                )

                ->where(
                    'k.id',
                    $validated['klien_id']
                )

                ->select([
                    'k.id',
                    'k.nama',
                    'k.email',
                    'k.' . $kolomKontak . ' as kontak',
                    'k.jalan',
                    'k.rt',
                    'k.rw',
                    'k.kode_pos',
                    'p.name as provinsi',
                    'r.name as kabupaten',
                    'd.name as kecamatan',
                    'v.name as kelurahan',
                ])

                ->first();


            // PASTIKAN KLIEN TERSEDIA

            if (!$klien) {

                throw ValidationException::withMessages([
                    'klien_id' => [
                        'Klien terdaftar tidak ditemukan.'
                    ],
                ]);

            }


            // SUSUN ALAMAT LENGKAP

            $rtRw = implode(' / ', array_filter([

                filled($klien->rt)
                    ? 'RT ' . $klien->rt
                    : null,

                filled($klien->rw)
                    ? 'RW ' . $klien->rw
                    : null,

            ]));

            $alamat = implode(', ', array_filter([

                $klien->jalan,

                $rtRw,

                $klien->kelurahan
                    ? 'Desa/Kel. ' . $klien->kelurahan
                    : null,

                $klien->kecamatan
                    ? 'Kec. ' . $klien->kecamatan
                    : null,

                $klien->kabupaten,

                $klien->provinsi,

                $klien->kode_pos,

            ]));


            // IDENTITAS RESMI DARI DATABASE

            $validated['nama_klien'] = $klien->nama;

            $validated['kontak_klien'] = $klien->kontak;

            $validated['email_klien'] = $klien->email;

            $validated['alamat_klien'] = $alamat;

        } else {

            // CALON KLIEN / INPUT MANUAL

            $validated['klien_id'] = null;

        }

    // ======================================
    // VALIDASI ESTIMASI ASAL
    // ======================================

    $estimasiId = $validated['estimasi_biaya_id'] ?? null;

$orderLama = null;

if ($id !== null) {

    $orderLama = DB::table('order_pekerjaan')
        ->where('id', $id)
        ->whereNull('deleted_at')
        ->lockForUpdate()
        ->first();

    abort_if(
        !$orderLama,
        404,
        'Order pekerjaan tidak ditemukan.'
    );

    // PERTAHANKAN HUBUNGAN ESTIMASI ASAL

    $estimasiId = $orderLama->estimasi_biaya_id;
}

// VALIDASI ESTIMASI HANYA UNTUK ORDER BARU

if ($id === null && $estimasiId !== null) {

        // KUNCI DATA ESTIMASI SELAMA TRANSAKSI

        $estimasiAsal = DB::table('estimasi_biaya')
            ->where('id', $estimasiId)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first();


        // PASTIKAN ESTIMASI TERSEDIA

        if (!$estimasiAsal) {

            throw ValidationException::withMessages([
                'estimasi_biaya_id' => [
                    'Estimasi biaya tidak ditemukan atau telah diarsipkan.'
                ],
            ]);

        }


        // PASTIKAN ESTIMASI TELAH DISETUJUI

        if ($estimasiAsal->status !== 'disetujui') {

            throw ValidationException::withMessages([
                'estimasi_biaya_id' => [
                    'Hanya estimasi yang telah disetujui dapat dijadikan Order.'
                ],
            ]);

        }


        // CEGAH PEMBUATAN ORDER GANDA

        $orderTersedia = DB::table('order_pekerjaan')
            ->where('estimasi_biaya_id', $estimasiId)
            ->lockForUpdate()
            ->first();


        if ($orderTersedia) {

            $pesan = $orderTersedia->deleted_at !== null
                ? 'Order dari estimasi ini sudah tersedia dalam arsip.'
                : 'Estimasi ini sudah memiliki Order dengan nomor '
                    . $orderTersedia->nomor_order . '.';

            throw ValidationException::withMessages([
                'estimasi_biaya_id' => [$pesan],
            ]);

        }

    }


    $waktu = now();

            $tanggalOrder = Carbon::parse(
                $validated['tanggal_order']
            )->format('Y-m-d');


            // ======================================
            // A. GENERATE NOMOR ORDER
            // ======================================

           $nomorOrder = $orderLama
    ? $orderLama->nomor_order
    : $this->generateNomorOrder($tanggalOrder);


            // ======================================
            // B. SIMPAN DATA UTAMA ORDER
            // ======================================

            $dataOrder = [

                    'estimasi_biaya_id' => $estimasiId,

                    'nomor_order' => $nomorOrder,

                    'tanggal_order' => $tanggalOrder,

                    'dibuat_oleh' =>
                        $validated['dibuat_oleh']
                        ?? auth()->user()?->name
                        ?? 'Administrator',

                    'sumber_klien' =>
                        $validated['sumber_klien'],

                    'jenis_klien' =>
                        $validated['jenis_klien'],

                    'klien_id' =>
                        $validated['klien_id'] ?? null,

                    'nama_klien' =>
                        $validated['nama_klien'] ?? null,

                    'kontak_klien' =>
                        $validated['kontak_klien'] ?? null,

                    'email_klien' =>
                        $validated['email_klien'] ?? null,

                    'alamat_klien' =>
                        $validated['alamat_klien'] ?? null,

                    'subtotal_layanan' => $subtotalLayanan,

                    'subtotal_pph' => $subtotalPph,

                    'subtotal_bphtb' => $subtotalBphtb,

                    'total_biaya' => $totalBiaya,

                    'status' => $orderLama
    ? $orderLama->status
    : 'baru',

                    'catatan' =>
                        $validated['catatan'] ?? null,

                    'created_at' => $orderLama
    ? $orderLama->created_at
    : $waktu,

'updated_at' => $waktu,

];
// ======================================
// SIMPAN ORDER BARU ATAU UPDATE ORDER
// ======================================

if ($orderLama) {

    // GUNAKAN ID ORDER LAMA

    $orderId = $orderLama->id;

    // UPDATE DATA UTAMA ORDER

    DB::table('order_pekerjaan')
        ->where('id', $orderId)
        ->update($dataOrder);


    // HAPUS RINCIAN LAMA SEBELUM DISIMPAN ULANG

    DB::table('order_pekerjaan_pajak')
        ->where('order_pekerjaan_id', $orderId)
        ->delete();

    DB::table('order_pekerjaan_rincian')
        ->where('order_pekerjaan_id', $orderId)
        ->delete();

    DB::table('order_pekerjaan_objek')
        ->where('order_pekerjaan_id', $orderId)
        ->delete();

    DB::table('order_pekerjaan_layanan')
        ->where('order_pekerjaan_id', $orderId)
        ->delete();

} else {

    // SIMPAN ORDER BARU

    $orderId = DB::table('order_pekerjaan')
        ->insertGetId($dataOrder);

}


            // ======================================
            // C. SIMPAN DAFTAR LAYANAN
            // ======================================

            foreach (
                $validated['layanan'] as $index => $layanan
            ) {

                DB::table('order_pekerjaan_layanan')
                    ->insert([

                        'order_pekerjaan_id' => $orderId,

                        'layanan_id' => $layanan['id'],

                        'layanan_utama' =>
                            $layanan['utama'] ?? null,

                        'uraian_layanan' =>
                            $layanan['uraian'],

                        'urutan' => $index + 1,

                        'created_at' => $waktu,

                        'updated_at' => $waktu,

                    ]);

            }


            // ======================================
            // D. SIMPAN DATA OBJEK
            // ======================================

            foreach (
                $validated['objek'] as $index => $objek
            ) {

                DB::table('order_pekerjaan_objek')
                    ->insert([

                        'order_pekerjaan_id' => $orderId,

                        'objek_uuid' => $objek['id'],

                        'alas_hak' => $objek['alasHak'],

                        'nomor' => $objek['nomor'],

                        'pemegang_hak' =>
                            $objek['pemegangHak'] ?? null,

                        'luas_tanah' =>
                            $objek['luasTanah'] ?? 0,

                        'luas_bangunan' =>
                            $objek['luasBangunan'] ?? 0,

                        'njop' =>
                            $objek['njop'] ?? 0,

                        'nilai_transaksi' =>
                            $objek['nilaiTransaksi'] ?? 0,

                        'lokasi' =>
                            $objek['lokasi'] ?? null,

                        'provinsi_id' =>
                            $objek['provinsiId'] ?? null,

                        'provinsi_nama' =>
                            $objek['provinsiNama'] ?? null,

                        'kabupaten_id' =>
                            $objek['kabupatenId'] ?? null,

                        'kabupaten_nama' =>
                            $objek['kabupatenNama'] ?? null,

                        'kecamatan_id' =>
                            $objek['kecamatanId'] ?? null,

                        'kecamatan_nama' =>
                            $objek['kecamatanNama'] ?? null,

                        'kelurahan_id' =>
                            $objek['kelurahanId'] ?? null,

                        'kelurahan_nama' =>
                            $objek['kelurahanNama'] ?? null,

                        'urutan' => $index + 1,

                        'created_at' => $waktu,

                        'updated_at' => $waktu,

                    ]);

            }


            // ======================================
            // E. SIMPAN RINCIAN BIAYA
            // ======================================

            foreach (
                $validated['rincian'] as $index => $rincian
            ) {

                DB::table('order_pekerjaan_rincian')
                    ->insert([

                        'order_pekerjaan_id' => $orderId,

                        'layanan_id' =>
                            $rincian['layananId'],

                        'objek_uuid' =>
                            $rincian['objekId'] ?? null,

                        'uraian_layanan' =>
                            $rincian['uraian'],

                        'dasar_perhitungan' =>
                            $rincian['dasarKode'],

                        'persentase' =>
                            $rincian['persen'] ?? null,

                        'tarif_per_m2' =>
                            $rincian['tarif'] ?? null,

                        'nominal_manual' =>
                            $rincian['nominal'] ?? null,

                        'rumus' =>
                            $rincian['rumus'] ?? null,

                        'jumlah' =>
                            $rincian['jumlah'],

                        'urutan' => $index + 1,

                        'created_at' => $waktu,

                        'updated_at' => $waktu,

                    ]);

            }


            // ======================================
            // F. SIMPAN PERHITUNGAN PAJAK
            // ======================================

            foreach ($validated['pajak'] as $pajak) {

                DB::table('order_pekerjaan_pajak')
                    ->insert([

                        'order_pekerjaan_id' => $orderId,

                        'objek_uuid' =>
                            $pajak['objekId'],

                        'jenis_pajak' =>
                            $pajak['jenis'],

                        'jenis_layanan_pajak' =>
                            $pajak['layananPajak'] ?? null,

                        'dasar_pengenaan' =>
                            $pajak['dasar'],

                        'tarif' =>
                            $pajak['tarif'],

                        'npoptkp' =>
                            $pajak['npoptkp'] ?? 0,

                        'nilai_kena_pajak' =>
                            $pajak['nilaiKenaPajak'] ?? 0,

                        'pernah_memperoleh_hak' =>
                            $pajak['pernah'] ?? null,

                        'jumlah_ahli_waris' =>
                            $pajak['jumlahAhliWaris'] ?? null,

                        'jumlah_penerima_hak' =>
                            $pajak['jumlahPenerima']
                            ?? $pajak['penerima']
                            ?? null,

                        'sisa_ahli_waris' =>
                            $pajak['sisaAhliWaris'] ?? null,

                        'jumlah' =>
                            $pajak['jumlah'],

                        'created_at' => $waktu,

                        'updated_at' => $waktu,

                    ]);

            }


            // ======================================
            // G. HASIL PENYIMPANAN
            // ======================================

            return [

                'id' => $orderId,

                'nomor_order' => $nomorOrder,

            ];

        }, 3);


        // ==========================================
        // 06. RESPONSE PENYIMPANAN BERHASIL
        // ==========================================

        return response()->json([

            'success' => true,

            'message' => $id !== null
    ? 'Perubahan Order pekerjaan berhasil disimpan.'
    : 'Order pekerjaan berhasil disimpan.',

            'id' => $hasil['id'],

            'nomor_order' => $hasil['nomor_order'],

            'subtotal_layanan' => $subtotalLayanan,

            'subtotal_pph' => $subtotalPph,

            'subtotal_bphtb' => $subtotalBphtb,

            'total_biaya' => $totalBiaya,

            'redirect_url' => route('order.buat-order'),

        ], $id !== null ? 200 : 201);
    }
        /*
    |--------------------------------------------------------------------------
    | GENERATE NOMOR ORDER
    |--------------------------------------------------------------------------
    */

    private function generateNomorOrder(string $tanggalOrder): string
    {
        $tanggal = Carbon::parse($tanggalOrder);

        $tahun = (int) $tanggal->format('Y');

        $bulan = (int) $tanggal->format('m');


        // DAFTAR BULAN ROMAWI

        $bulanRomawi = [

            1  => 'I',
            2  => 'II',
            3  => 'III',
            4  => 'IV',
            5  => 'V',
            6  => 'VI',
            7  => 'VII',
            8  => 'VIII',
            9  => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII',

        ];


        // SIAPKAN NOMOR URUT BULAN BERJALAN

        DB::table('nomor_urut_order')->insertOrIgnore([

            'tahun' => $tahun,

            'bulan' => $bulan,

            'nomor_terakhir' => 0,

            'created_at' => now(),

            'updated_at' => now(),

        ]);


        // KUNCI NOMOR URUT DALAM TRANSAKSI

        $nomorUrut = DB::table('nomor_urut_order')

            ->where('tahun', $tahun)

            ->where('bulan', $bulan)

            ->lockForUpdate()

            ->first();


        // NOMOR BERIKUTNYA

        $nomorBerikutnya =
            (int) $nomorUrut->nomor_terakhir + 1;


        // PERBARUI NOMOR URUT

        DB::table('nomor_urut_order')

            ->where('tahun', $tahun)

            ->where('bulan', $bulan)

            ->update([

                'nomor_terakhir' => $nomorBerikutnya,

                'updated_at' => now(),

            ]);


        // FORMAT NOMOR ORDER

        return sprintf(

            '%03d/ORD/%s/%04d',

            $nomorBerikutnya,

            $bulanRomawi[$bulan],

            $tahun

        );
    }
}