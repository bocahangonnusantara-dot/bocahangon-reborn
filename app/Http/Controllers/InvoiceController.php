<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD INVOICE
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        // ==========================================
        // 01. FILTER DAN PENCARIAN
        // ==========================================

        $bulan = (string) $request->input(
            'bulan',
            now()->format('m')
        );

        $tahun = (int) $request->input(
            'tahun',
            now()->year
        );

        $pencarian = trim(
            (string) $request->input('cari', '')
        );

        // Validasi filter bulan

        if ($bulan !== 'semua') {

            if (!ctype_digit($bulan) ||
                (int) $bulan < 1 ||
                (int) $bulan > 12) {

                $bulan = now()->format('m');

            } else {

                $bulan = str_pad(
                    (string) (int) $bulan,
                    2,
                    '0',
                    STR_PAD_LEFT
                );
            }
        }

        // Validasi filter tahun

        if ($tahun < 2026 || $tahun > now()->year + 1) {

            $tahun = now()->year;
        }


        // ==========================================
        // 02. TAB DASHBOARD INVOICE
        // ==========================================

        $tab = (string) $request->input(
            'tab',
            'order'
        );

        if (!in_array($tab, ['order', 'invoice'], true)) {

            $tab = 'order';
        }


        // ==========================================
        // 03. STATISTIK INVOICE
        // ==========================================

        $queryStatistik = DB::table('invoice')

            ->whereNull('deleted_at')

            ->whereYear('tanggal_invoice', $tahun);

        if ($bulan !== 'semua') {

            $queryStatistik->whereMonth(
                'tanggal_invoice',
                (int) $bulan
            );
        }

        $totalInvoice = (clone $queryStatistik)
            ->count();

        $belumDibayar = (clone $queryStatistik)
            ->where('status', 'belum_dibayar')
            ->count();

        $dibayarSebagian = (clone $queryStatistik)
            ->where('status', 'dibayar_sebagian')
            ->count();

        $lunas = (clone $queryStatistik)
            ->where('status', 'lunas')
            ->count();


        // ==========================================
        // 04. DAFTAR ORDER PEKERJAAN
        // ==========================================

        $queryOrder = DB::table('order_pekerjaan as op')

            ->leftJoin(
                'invoice as inv',
                'inv.order_pekerjaan_id',
                '=',
                'op.id'
            )

            ->whereNull('op.deleted_at')

            ->whereYear('op.tanggal_order', $tahun);

        // Filter bulan Order

        if ($bulan !== 'semua') {

            $queryOrder->whereMonth(
                'op.tanggal_order',
                (int) $bulan
            );
        }

        // Total Order berdasarkan periode

        $totalOrder = (clone $queryOrder)->count();


        // Pencarian Order

        if ($tab === 'order' && $pencarian !== '') {

            $queryOrder->where(function ($query) use ($pencarian) {

                $query->where(
                    'op.nomor_order',
                    'like',
                    '%' . $pencarian . '%'
                )

                ->orWhere(
                    'op.nama_klien',
                    'like',
                    '%' . $pencarian . '%'
                );
            });
        }


        // Ambil daftar Order beserta status Invoice

        $daftarOrder = $queryOrder

            ->select([
                'op.id',
                'op.nomor_order',
                'op.tanggal_order',
                'op.nama_klien',
                'op.total_biaya',
                'op.status',

                'inv.id as invoice_id',
                'inv.nomor_invoice',
                'inv.status as status_invoice',
                'inv.deleted_at as invoice_deleted_at',
            ])

            ->orderByDesc('op.id')

            ->paginate(10)

            ->withQueryString();


        // ==========================================
        // 05. DAFTAR INVOICE
        // ==========================================

        $queryInvoice = DB::table('invoice as inv')

            ->join(
                'order_pekerjaan as op',
                'op.id',
                '=',
                'inv.order_pekerjaan_id'
            )

            ->whereNull('inv.deleted_at')

            ->whereYear('inv.tanggal_invoice', $tahun);


        // Filter bulan Invoice

        if ($bulan !== 'semua') {

            $queryInvoice->whereMonth(
                'inv.tanggal_invoice',
                (int) $bulan
            );
        }


        // Pencarian Invoice

        if ($tab === 'invoice' && $pencarian !== '') {

            $queryInvoice->where(function ($query) use ($pencarian) {

                $query->where(
                    'inv.nomor_invoice',
                    'like',
                    '%' . $pencarian . '%'
                )

                ->orWhere(
                    'inv.nama_klien',
                    'like',
                    '%' . $pencarian . '%'
                )

                ->orWhere(
                    'op.nomor_order',
                    'like',
                    '%' . $pencarian . '%'
                );
            });
        }


        // Ambil daftar Invoice

        $daftarInvoice = $queryInvoice

            ->select([
                'inv.id',
                'inv.order_pekerjaan_id',
                'inv.nomor_invoice',
                'inv.tanggal_invoice',
                'inv.nama_klien',
                'inv.total_tagihan',
                'inv.total_dibayar',
                'inv.sisa_tagihan',
                'inv.status',

                'op.nomor_order',
            ])

            ->orderByDesc('inv.id')

            ->paginate(10)

            ->withQueryString();


        // ==========================================
        // 06. TAMPILKAN DASHBOARD
        // ==========================================

        return view('order.invoice.index', compact(

            'bulan',
            'tahun',
            'pencarian',
            'tab',

            'totalInvoice',
            'belumDibayar',
            'dibayarSebagian',
            'lunas',

            'totalOrder',
            'daftarOrder',
            'daftarInvoice'

        ));
    }
        /*
    |--------------------------------------------------------------------------
    | BUAT INVOICE
    |--------------------------------------------------------------------------
    */

    public function create(int $id)
    {
        // ==========================================
        // 01. AMBIL ORDER PEKERJAAN
        // ==========================================

        $order = DB::table('order_pekerjaan')

            ->where('id', $id)

            ->whereNull('deleted_at')

            ->first();

        abort_if(
            !$order,
            404,
            'Order Pekerjaan tidak ditemukan.'
        );


        // ==========================================
        // 02. CEGAH PEMBUATAN INVOICE GANDA
        // ==========================================

        $invoiceTerdaftar = DB::table('invoice')

            ->where('order_pekerjaan_id', $id)

            ->first();

        if ($invoiceTerdaftar) {

            return redirect()

                ->route('order.invoice', [
                    'tab' => 'order'
                ])

                ->with(
                    'error',
                    'Order Pekerjaan ini sudah memiliki Invoice.'
                );
        }


        // ==========================================
        // 03. AMBIL LAYANAN ORDER
        // ==========================================

        $daftarLayanan = DB::table(
            'order_pekerjaan_layanan'
        )

            ->where('order_pekerjaan_id', $id)

            ->orderBy('urutan')

            ->get();


        // ==========================================
        // 04. AMBIL DATA OBJEK
        // ==========================================

        $daftarObjek = DB::table(
            'order_pekerjaan_objek'
        )

            ->where('order_pekerjaan_id', $id)

            ->orderBy('urutan')

            ->get();


        // ==========================================
        // 05. AMBIL RINCIAN BIAYA
        // ==========================================

        $daftarRincian = DB::table(
            'order_pekerjaan_rincian'
        )

            ->where('order_pekerjaan_id', $id)

            ->orderBy('urutan')

            ->get();


        // ==========================================
        // 06. AMBIL RINCIAN PAJAK
        // ==========================================

        $daftarPajak = DB::table(
            'order_pekerjaan_pajak'
        )

            ->where('order_pekerjaan_id', $id)

            ->orderBy('id')

            ->get();

// ==========================================
// 07. PENGELOMPOKAN AWAL RINCIAN TAGIHAN
// ==========================================

$kelompokTagihan = [];


// ------------------------------------------
// A. KELOMPOK BERDASARKAN DATA OBJEK
// ------------------------------------------

foreach ($daftarObjek as $objek) {

    $namaKelompok = trim(

        ($objek->alas_hak ?? '') .

        ' No. ' .

        ($objek->nomor ?? '')

    );

    if (!empty($objek->pemegang_hak)) {

        $namaKelompok .=
            ' - An. ' . $objek->pemegang_hak;
    }

    $kelompokTagihan[$objek->objek_uuid] = [

        'objek_uuid' => $objek->objek_uuid,

        'nama_kelompok' => $namaKelompok,

        'subtotal' => 0,

        'rincian' => [],

    ];
}


// ------------------------------------------
// B. KELOMPOK PEKERJAAN TANPA OBJEK
// ------------------------------------------

$kelompokTagihan['umum'] = [

    'objek_uuid' => null,

    'nama_kelompok' => 'Pekerjaan Umum',

    'subtotal' => 0,

    'rincian' => [],

];
// ------------------------------------------
// PENENTUAN KELOMPOK DEFAULT
// ------------------------------------------

$kelompokDefault = 'umum';

if ($daftarObjek->count() === 1) {

    $kelompokDefault =
        $daftarObjek->first()->objek_uuid;
}

// ------------------------------------------
// C. MASUKKAN RINCIAN BIAYA LAYANAN
// ------------------------------------------

foreach ($daftarRincian as $rincian) {

    $key = !empty($rincian->objek_uuid)
    ? $rincian->objek_uuid
    : $kelompokDefault;

if (!isset($kelompokTagihan[$key])) {

    $key = 'umum';
}

    $kelompokTagihan[$key]['rincian'][] = [

        'jenis_rincian' => 'layanan',

        'sumber_tabel' => 'order_pekerjaan_rincian',

        'sumber_id' => $rincian->id,

        'uraian_biaya' => $rincian->uraian_layanan,

        'jumlah' => $rincian->jumlah,

    ];
}


// ------------------------------------------
// D. MASUKKAN RINCIAN BIAYA PAJAK
// ------------------------------------------

foreach ($daftarPajak as $pajak) {

    $key = $pajak->objek_uuid ?? 'umum';

    if (!isset($kelompokTagihan[$key])) {

        $key = 'umum';
    }

    $kelompokTagihan[$key]['rincian'][] = [

        'jenis_rincian' => 'pajak',

        'sumber_tabel' => 'order_pekerjaan_pajak',

        'sumber_id' => $pajak->id,

        'uraian_biaya' => match (
    strtolower(trim($pajak->jenis_pajak))
) {
    'pph' => 'PPh',
    'bphtb' => 'BPHTB',
    default => $pajak->jenis_pajak,
},

        'jumlah' => $pajak->jumlah,

    ];
}


// ------------------------------------------
// E. HAPUS KELOMPOK KOSONG
// ------------------------------------------

$kelompokTagihan = array_filter(

    $kelompokTagihan,

    function ($kelompok) {

        return !empty($kelompok['rincian']);
    }

);


// ------------------------------------------
// F. HITUNG SUBTOTAL SETIAP KELOMPOK
// ------------------------------------------

foreach ($kelompokTagihan as $key => $kelompok) {

    $kelompokTagihan[$key]['subtotal'] =

        array_sum(

            array_column(
                $kelompok['rincian'],
                'jumlah'
            )

        );
}


// ------------------------------------------
// G. SUSUN ULANG INDEX KELOMPOK
// ------------------------------------------

$kelompokTagihan = array_values(
    $kelompokTagihan
);


// ------------------------------------------
// H. HITUNG TOTAL TAGIHAN
// ------------------------------------------

$totalTagihan = array_sum(

    array_column(
        $kelompokTagihan,
        'subtotal'
    )

);
        // ==========================================
        // 07. TAMPILKAN FORMULIR INVOICE
        // ==========================================
// ==========================================
// 08. TAMPILKAN FORMULIR INVOICE
// ==========================================

$terbilangTagihan = ucfirst(
    $this->terbilang((int) round($totalTagihan)) . ' rupiah'
);

return view('order.invoice.create', compact(

    'order',
    'daftarLayanan',
    'daftarObjek',
    'daftarRincian',
    'daftarPajak',

    'kelompokTagihan',
    'totalTagihan',
    'terbilangTagihan'

));
    }


    /* =========================================
       FUNGSI TERBILANG INVOICE
    ========================================= */

    private function terbilang(int $angka): string
    {
        $huruf = ['nol', 'satu', 'dua', 'tiga', 'empat', 'lima',
            'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];

        if ($angka < 0) {
            return 'minus ' . $this->terbilang(abs($angka));
        }
        if ($angka < 12) {
            return $huruf[$angka];
        }
        if ($angka < 20) {
            return $this->terbilang($angka - 10) . ' belas';
        }
        if ($angka < 100) {
            return trim($this->terbilang(intdiv($angka, 10)) . ' puluh ' .
                ($angka % 10 ? $this->terbilang($angka % 10) : ''));
        }
        if ($angka < 200) {
            return trim('seratus ' . ($angka % 100 ? $this->terbilang($angka % 100) : ''));
        }
        if ($angka < 1000) {
            return trim($this->terbilang(intdiv($angka, 100)) . ' ratus ' .
                ($angka % 100 ? $this->terbilang($angka % 100) : ''));
        }
        if ($angka < 2000) {
            return trim('seribu ' . ($angka % 1000 ? $this->terbilang($angka % 1000) : ''));
        }
        foreach ([1000000000000000 => 'kuadriliun', 1000000000000 => 'triliun',
            1000000000 => 'miliar', 1000000 => 'juta', 1000 => 'ribu'] as $nilai => $nama) {
            if ($angka >= $nilai) {
                return trim($this->terbilang(intdiv($angka, $nilai)) . ' ' . $nama . ' ' .
                    ($angka % $nilai ? $this->terbilang($angka % $nilai) : ''));
            }
        }
        return '';
    }
}
