<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;

class KwitansiController extends Controller
{
    /* =========================================
       DASHBOARD KWITANSI
    ========================================= */

    public function index(Request $request)
    {
        // =========================================
// 01. PARAMETER FILTER
// =========================================

// PENENTUAN TAB DASHBOARD

$tab = (string) $request->input(
    'tab',
    'invoice'
);

if (!in_array($tab, [
    'invoice',
    'kwitansi',
    'riwayat',
], true)) {

    $tab = 'invoice';

}


// FILTER BULAN

$bulan = (string) $request->input(

    'bulan',

    $tab === 'riwayat'
        ? 'semua'
        : now()->format('m')

);


// FILTER TAHUN

$tahun = (string) $request->input(

    'tahun',

    $tab === 'riwayat'
        ? 'semua'
        : now()->year

);


// FILTER METODE PEMBAYARAN

$metode = (string) $request->input(
    'metode',
    'semua'
);

if (!in_array($metode, [
    'semua',
    'tunai',
    'transfer',
], true)) {

    $metode = 'semua';

}


// PENCARIAN

$pencarian = trim(
    (string) $request->input('cari', '')
);

// FILTER RIWAYAT BERDASARKAN INVOICE

$invoiceId = null;

$invoiceRiwayat = null;

$jumlahKwitansiRiwayat = 0;

if ($tab === 'kwitansi' && $request->filled('invoice_id')) {

    $request->validate([

        'invoice_id' => [
            'required',
            'integer',
            'min:1',
        ],

    ]);

    $invoiceId = (int) $request->input('invoice_id');
    // PERIODE DEFAULT RIWAYAT KHUSUS INVOICE

$bulan = (string) $request->input(
    'bulan',
    'semua'
);

$tahun = (string) $request->input(
    'tahun',
    'semua'
);

    $invoiceRiwayat = DB::table('invoice')
        ->where('id', $invoiceId)
        ->whereNull('deleted_at')
        ->first();
abort_if(
    !$invoiceRiwayat,
    404,
    'Invoice tidak ditemukan atau sudah diarsipkan.'
);


// HITUNG SELURUH KWITANSI DALAM RIWAYAT

$jumlahKwitansiRiwayat = DB::table('kwitansi')
    ->where('invoice_id', $invoiceId)
    ->whereNull('deleted_at')
    ->count();

}

        // =========================================
        // 02. VALIDASI FILTER
        // =========================================

        $daftarBulan = [
            'semua' => 'Semua Bulan',
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];

        // TENTUKAN MODE RIWAYAT PEMBAYARAN

$modeRiwayat = $tab === 'riwayat'
    || $invoiceId !== null;


// VALIDASI BULAN

if (!array_key_exists($bulan, $daftarBulan)) {

    $bulan = $modeRiwayat
        ? 'semua'
        : now()->format('m');

}


// DAFTAR TAHUN

$daftarTahun = array_map(
    'strval',
    range(2026, now()->year + 1)
);


// TAMBAHKAN PILIHAN SEMUA TAHUN
// KHUSUS MODE RIWAYAT

if ($modeRiwayat) {

    array_unshift(
        $daftarTahun,
        'semua'
    );

}


// VALIDASI TAHUN

if (!in_array($tahun, $daftarTahun, true)) {

    $tahun = $modeRiwayat
        ? 'semua'
        : (string) now()->year;

}


        // =========================================
        // 03. STATISTIK INVOICE AKTIF
        // =========================================

        $statistik = DB::table('invoice')
            ->whereNull('deleted_at')
            ->selectRaw('
                COUNT(*) as total_invoice,
                COALESCE(SUM(total_dibayar), 0) as total_penerimaan,
                COALESCE(SUM(sisa_tagihan), 0) as sisa_tagihan
            ')
            ->first();


        // =========================================
        // 04. STATISTIK DASHBOARD
        // =========================================
$totalInvoice = DB::table('invoice')
    ->whereNull('deleted_at')
    ->count();
    
        // TOTAL KWITANSI AKTIF

$totalKwitansi = DB::table('kwitansi')
    ->whereNull('deleted_at')
    ->where('status', 'aktif')
    ->count();

// TOTAL SELURUH DOKUMEN KWITANSI

$totalSeluruhKwitansi = DB::table('kwitansi')
    ->whereNull('deleted_at')
    ->count();

        $totalPenerimaan = $statistik->total_penerimaan;

        $sisaTagihan = $statistik->sisa_tagihan;


        // =========================================
// 05. QUERY DAFTAR INVOICE
// =========================================

$queryInvoice = DB::table('invoice')
    ->select('invoice.*')

    ->selectSub(
        DB::table('kwitansi')
            ->selectRaw('COUNT(*)')
            ->whereColumn(
                'kwitansi.invoice_id',
                'invoice.id'
            )
            ->whereNull('kwitansi.deleted_at'),

        'jumlah_kwitansi'
    )

    ->whereNull('invoice.deleted_at');


        // =========================================
// 06. FILTER TAHUN
// =========================================

if ($tahun !== 'semua') {

    $queryInvoice->whereYear(
        'tanggal_invoice',
        (int) $tahun
    );

}


        // =========================================
        // 07. FILTER BULAN
        // =========================================

        if ($bulan !== 'semua') {

            $queryInvoice->whereMonth(
                'tanggal_invoice',
                (int) $bulan
            );

        }


        // =========================================
        // 08. PENCARIAN INVOICE
        // =========================================

        if ($pencarian !== '') {

            $queryInvoice->where(function ($query) use ($pencarian) {

                $query->where(
                    'nomor_invoice',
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


        // =========================================
        // 09. PAGINATION DAFTAR INVOICE
        // =========================================

        $daftarInvoice = $queryInvoice
            ->orderByDesc('tanggal_invoice')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();


                $queryKwitansi = DB::table('kwitansi as kwt')
    ->join(
        'invoice as inv',
        'inv.id',
        '=',
        'kwt.invoice_id'
    )
    ->whereNull('kwt.deleted_at')
    ->whereNull('inv.deleted_at')
    ->select(
        'kwt.*',
        'inv.nomor_invoice'
    );
// FILTER KWITANSI BERDASARKAN INVOICE

if ($invoiceId !== null) {

    $queryKwitansi->where(
        'kwt.invoice_id',
        $invoiceId
    );

}
        // =========================================
// 11. FILTER TAHUN KWITANSI
// =========================================

if ($tahun !== 'semua') {

    $queryKwitansi->whereYear(
        'kwt.tanggal_kwitansi',
        (int) $tahun
    );

}


// =========================================
// 12. FILTER BULAN KWITANSI
// =========================================

if ($bulan !== 'semua') {

    $queryKwitansi->whereMonth(
        'kwt.tanggal_kwitansi',
        (int) $bulan
    );

}

// =========================================
// 12A. FILTER METODE PEMBAYARAN
// =========================================

if (
    $modeRiwayat
    && $metode !== 'semua'
) {

    $queryKwitansi->where(
        'kwt.metode_pembayaran',
        $metode
    );

}

        // =========================================
        // 13. PENCARIAN KWITANSI
        // =========================================

        if ($pencarian !== '') {

            $queryKwitansi->where(
                function ($query) use ($pencarian) {

                    $query->where(
                        'kwt.nomor_kwitansi',
                        'like',
                        '%' . $pencarian . '%'
                    )

                    ->orWhere(
                        'inv.nomor_invoice',
                        'like',
                        '%' . $pencarian . '%'
                    )

                    ->orWhere(
                        'kwt.nama_klien',
                        'like',
                        '%' . $pencarian . '%'
                    );

                }
            );

        }
// =========================================
// 13A. STATISTIK RIWAYAT PEMBAYARAN
// =========================================

$statistikRiwayat = null;

if ($modeRiwayat) {

    $statistikRiwayat = (clone $queryKwitansi)

        ->where('kwt.status', 'aktif')

        ->select([])

        ->selectRaw('
            COUNT(DISTINCT kwt.invoice_id) as jumlah_invoice,
            COUNT(kwt.id) as jumlah_pembayaran,
            COALESCE(SUM(kwt.jumlah_pembayaran), 0) as total_penerimaan
        ')

        ->first();

}

        // =========================================
        // 14. PAGINATION DAFTAR KWITANSI
        // =========================================

        $daftarKwitansi = $queryKwitansi
            ->orderByDesc('kwt.tanggal_kwitansi')
            ->orderByDesc('kwt.id')
            ->paginate(10)
            ->withQueryString();


        return view('order.kwitansi.index', compact(

    'totalInvoice',
'totalKwitansi',
'totalSeluruhKwitansi',
'totalPenerimaan',
'sisaTagihan',

    'daftarInvoice',
    'daftarKwitansi',

    'bulan',
    'tahun',
    'metode',
    'pencarian',
    'tab',

    'daftarBulan',
    'daftarTahun',

    'invoiceId',
    'invoiceRiwayat',
    'jumlahKwitansiRiwayat',

    'modeRiwayat',
    'statistikRiwayat'

));
    }

    /* =========================================
       DETAIL KWITANSI
    ========================================= */

    public function show(
        Request $request,
        int $kwitansiId
    )
    {
        $data = $this->dataPembayaranKwitansi($kwitansiId);


        $kwitansi = $data['kwitansi'];
        $terbilangPembayaran = $data['terbilangPembayaran'];
        // INFORMASI PENGGUNA PEMBATALAN

$namaPembatal = null;

if ($kwitansi->status === 'dibatalkan') {

    $namaPembatal = DB::table('kwitansi_riwayat')
        ->where('kwitansi_id', $kwitansi->id)
        ->where('jenis_aktivitas', 'pembatalan')
        ->orderByDesc('id')
        ->value('nama_pengguna');

}

        // Pertahankan konteks daftar tanpa menerima URL eksternal.
        $tab = $request->query('tab') === 'riwayat' ? 'riwayat' : 'kwitansi';
        $parameterKembali = ['tab' => $tab];
        $labelKembali = $tab === 'riwayat'
            ? 'Kembali ke Riwayat Pembayaran'
            : 'Kembali ke Daftar Kwitansi';

        if ($tab === 'kwitansi' && (string) $kwitansi->invoice_id === $request->query('invoice_id')) {
            $parameterKembali['invoice_id'] = $kwitansi->invoice_id;
            $labelKembali = 'Kembali ke Riwayat Kwitansi';
        }

        foreach (['bulan', 'tahun', 'metode', 'cari', 'page'] as $filter) {
            $nilai = $request->query($filter);
            if (is_string($nilai)) {
                $parameterKembali[$filter] = $nilai;
            }
        }

        $alokasi = DB::table('kwitansi_alokasi')->where('kwitansi_id',$kwitansiId)->first();
        $rincianAlokasi = $alokasi ? DB::table('kwitansi_alokasi_rincian')->where('alokasi_id',$alokasi->id)->orderBy('invoice_rincian_id')->get() : collect();
        return view('order.kwitansi.show', compact(
    'alokasi', 'rincianAlokasi',
    'kwitansi',
    'terbilangPembayaran',
    'parameterKembali',
    'labelKembali',
    'namaPembatal'
));

    }


    /* =========================================
       SUMBER DATA PEMBAYARAN KWITANSI
    ========================================= */
    private function dataPembayaranKwitansi(int $kwitansiId): array
    {
        // =========================================
        // 01. AMBIL DATA KWITANSI DAN INVOICE
        // =========================================

        $kwitansi = DB::table('kwitansi as kwt')

            ->join(
                'invoice as inv',
                'inv.id',
                '=',
                'kwt.invoice_id'
            )

            ->where('kwt.id', $kwitansiId)

            ->whereNull('kwt.deleted_at')

            ->whereNull('inv.deleted_at')

            ->select(

                // IDENTITAS KWITANSI

                'kwt.id',
                'kwt.invoice_id',
                'kwt.nomor_kwitansi',
                'kwt.tanggal_kwitansi',
                'kwt.dibuat_oleh',

                // INFORMASI PEMBAYARAN

'kwt.nama_klien',
'kwt.diterima_dari',
'kwt.jumlah_pembayaran',
'kwt.metode_pembayaran',
'kwt.keterangan',
// INFORMASI PEMBATALAN KWITANSI

'kwt.status',
'kwt.dibatalkan_at',
'kwt.dibatalkan_oleh',
'kwt.alasan_pembatalan',

// SNAPSHOT PEMBAYARAN

'kwt.tagihan_sebelum_pembayaran',
'kwt.sisa_tagihan_saat_kwitansi',
'kwt.status_invoice_saat_kwitansi',

                // INFORMASI INVOICE

                'inv.nomor_invoice',
                'inv.tanggal_invoice',
                'inv.total_tagihan'

            )

            ->first();


        // =========================================
        // 02. VALIDASI KETERSEDIAAN DATA
        // =========================================

        abort_if(
            !$kwitansi,
            404,
            'Kwitansi tidak ditemukan atau sudah diarsipkan.'
        );


        // =========================================
// 03. BACA SNAPSHOT PEMBAYARAN KWITANSI
// =========================================

// VALIDASI KELENGKAPAN SNAPSHOT

abort_if(
    $kwitansi->tagihan_sebelum_pembayaran === null
    || $kwitansi->sisa_tagihan_saat_kwitansi === null
    || $kwitansi->status_invoice_saat_kwitansi === null,
    409,
    'Snapshot pembayaran Kwitansi belum lengkap.'
);

// KONVERSI NOMINAL SNAPSHOT KE SATUAN SEN

$tagihanSebelumPembayaran = $this->nominalKeSen(
    (string) $kwitansi->tagihan_sebelum_pembayaran
);

$jumlahPembayaranSaatKwitansi = $this->nominalKeSen(
    (string) $kwitansi->jumlah_pembayaran
);

$sisaTagihanSaatKwitansi = $this->nominalKeSen(
    (string) $kwitansi->sisa_tagihan_saat_kwitansi
);

// VALIDASI KONSISTENSI NOMINAL SNAPSHOT

abort_if(
    $jumlahPembayaranSaatKwitansi <= 0
    || $jumlahPembayaranSaatKwitansi > $tagihanSebelumPembayaran
    || $tagihanSebelumPembayaran - $jumlahPembayaranSaatKwitansi
        !== $sisaTagihanSaatKwitansi,
    409,
    'Nominal snapshot pembayaran Kwitansi tidak konsisten.'
);

// VALIDASI STATUS SNAPSHOT

$statusSnapshot = $sisaTagihanSaatKwitansi === 0
    ? 'lunas'
    : 'dibayar_sebagian';

abort_if(
    $kwitansi->status_invoice_saat_kwitansi !== $statusSnapshot,
    409,
    'Status snapshot pembayaran Kwitansi tidak konsisten.'
);

// PERTAHANKAN KOMPATIBILITAS DENGAN BLADE

$kwitansi->status_invoice =
    $kwitansi->status_invoice_saat_kwitansi;

        // =========================================
        // 04. TERBILANG PEMBAYARAN
        // =========================================

        $terbilangPembayaran = $this->terbilangPembayaran(
            (string) $kwitansi->jumlah_pembayaran
        );

        return compact('kwitansi', 'terbilangPembayaran');
    }

    /* =========================================
       PREVIEW DAN PDF KWITANSI
    ========================================= */
    public function preview(Request $request, int $kwitansiId)
    {
        $data = $this->dataDokumenKwitansi($kwitansiId);
        $data['parameterKembali'] = array_filter(
            $request->only(['tab', 'invoice_id', 'bulan', 'tahun', 'metode', 'cari', 'page']),
            'is_string'
        );
        return view('order.kwitansi.preview', $data);
    }

    public function downloadPdf(int $kwitansiId)
{
    $data = $this->dataDokumenKwitansi($kwitansiId);

    $nomor = str_replace(
        ['/', chr(92)],
        '-',
        $data['kwitansi']->nomor_kwitansi
    );

    $namaFile = 'Kwitansi-' . $nomor . '.pdf';

    $pdf = Pdf::loadView(
        'order.kwitansi.pdf',
        $data
    )->setPaper('a4', 'portrait');

    // =========================================
    // RENDER DOKUMEN PDF
    // =========================================

    $pdf->render();

    // =========================================
    // NOMOR HALAMAN OTOMATIS
    // =========================================

    $dompdf = $pdf->getDomPDF();

    $canvas = $dompdf->getCanvas();

    $canvas->page_script(function (
        $pageNumber,
        $pageCount,
        $canvas,
        $fontMetrics
    ) {
        $font = $fontMetrics->getFont(
            'Helvetica',
            'normal'
        );

        $fontSize = 9;

        $text = "Page {$pageNumber} of {$pageCount}";

        $textWidth = $fontMetrics->getTextWidth(
            $text,
            $font,
            $fontSize
        );

        $marginKanan = 42.52;

        $x = $canvas->get_width()
            - $marginKanan
            - $textWidth;

        $y = $canvas->get_height() - 28;

        $canvas->text(
            $x,
            $y,
            $text,
            $font,
            $fontSize,
            [0.39, 0.45, 0.55]
        );
    });

    return $pdf->download($namaFile);
}

    private function dataDokumenKwitansi(int $kwitansiId): array
    {
        $data = $this->dataPembayaranKwitansi($kwitansiId);
// =========================================
// VALIDASI STATUS DOKUMEN KWITANSI
// =========================================

abort_if(
    $data['kwitansi']->status !== 'aktif',
    409,
    'Kwitansi sudah tidak aktif. Dokumen tidak dapat dipreview, diunduh, atau dicetak.'
);
        // Profil penerbit kantor, bukan pengguna yang sedang login.
        $profile = DB::table('notary_ppat_profiles')
            ->where('id', 1)
            ->select('id', 'nama_lengkap', 'gelar_depan', 'gelar_belakang',
                'alamat_kantor', 'kantor_rt', 'kantor_rw', 'kantor_kode_pos',
                'telepon_kantor', 'email_kantor', 'kantor_regency_id',
                'notaris_regency_id', 'ppat_regency_id')
            ->first();

        abort_if(!$profile || blank($profile->nama_lengkap) || blank($profile->alamat_kantor),
            422, 'Profil penerbit Kwitansi belum lengkap.');

        $namaNotaris = trim(implode(' ', array_filter([
            $profile->gelar_depan, $profile->nama_lengkap, $profile->gelar_belakang,
        ])));
        $wilayahKantor = DB::table('regencies')->where('id', $profile->kantor_regency_id)->value('name');
        $wilayahNotaris = DB::table('regencies')->where('id', $profile->notaris_regency_id)->value('name');
        $wilayahPpat = DB::table('regencies')->where('id', $profile->ppat_regency_id)->value('name');

        return array_merge($data, compact('profile', 'namaNotaris',
            'wilayahKantor', 'wilayahNotaris', 'wilayahPpat'));
    }

    /* =========================================
       TERBILANG PEMBAYARAN KWITANSI
    ========================================= */

    private function terbilangPembayaran(string $nominal): string
    {
        $sen = $this->nominalKeSen($nominal);
        $hasil = $this->terbilangAngka(intdiv($sen, 100)) . ' rupiah';
        if ($sen % 100 !== 0) {
            $hasil .= ' ' . $this->terbilangAngka($sen % 100) . ' sen';
        }
        return ucfirst($hasil);
    }

    private function terbilangAngka(int $angka): string
    {
        $kata = ['nol', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];
        if ($angka < 12) return $kata[$angka];
        if ($angka < 20) return $kata[$angka - 10] . ' belas';
        if ($angka < 100) {
            $hasil = $kata[intdiv($angka, 10)] . ' puluh';
            return $hasil . ($angka % 10 ? ' ' . $this->terbilangAngka($angka % 10) : '');
        }
        foreach ([1000000000000000 => 'kuadriliun', 1000000000000 => 'triliun', 1000000000 => 'miliar', 1000000 => 'juta', 1000 => 'ribu', 100 => 'ratus'] as $dasar => $nama) {
            if ($angka >= $dasar) {
                $bagian = intdiv($angka, $dasar);
                $hasil = $bagian === 1 && $dasar === 1000 ? 'seribu'
                    : ($bagian === 1 && $dasar === 100 ? 'seratus' : $this->terbilangAngka($bagian) . ' ' . $nama);
                return $hasil . ($angka % $dasar ? ' ' . $this->terbilangAngka($angka % $dasar) : '');
            }
        }
        return '';
    }

    /* =========================================
       FORM BUAT KWITANSI
    ========================================= */

    private function konteksAlokasi($invoice): array
    {
        $audit = app(\App\Services\PembukuanPenyimpananAlokasiKwitansiService::class)->audit((int)$invoice->id);
        $rows = DB::table('invoice_rincian as r')->join('invoice_kelompok as g','g.id','=','r.invoice_kelompok_id')
            ->where('g.invoice_id',$invoice->id)->select('r.*')->orderBy('r.id')->get();
        $paid = DB::table('kwitansi_alokasi_rincian as d')->join('kwitansi_alokasi as a','a.id','=','d.alokasi_id')
            ->join('kwitansi as k','k.id','=','a.kwitansi_id')->where('a.invoice_id',$invoice->id)
            ->where('k.status','aktif')->whereNull('k.deleted_at')->groupBy('d.invoice_rincian_id')
            ->selectRaw('d.invoice_rincian_id, SUM(d.jumlah) as dibayar')->pluck('dibayar','invoice_rincian_id');
        $rincian = []; $total = '0.00'; $sisa = '0.00'; $error = null;
        foreach ($rows as $r) {
            $v = bcsub((string)$r->jumlah,(string)($paid[$r->id] ?? '0'),2);
            $rincian[] = ['id'=>(string)$r->id,'uraian'=>$r->uraian_biaya,'jenis'=>$r->jenis_rincian,'sisa'=>$v];
            $total = bcadd($total,(string)$r->jumlah,2); $sisa = bcadd($sisa,$v,2);
            if (bccomp($v,'0',2)<0) $error = 'Riwayat alokasi melebihi rincian.';
        }
        if ($audit['kwitansi_belum_alokasi'] > 0) $error = 'Pembayaran historis perlu rekonsiliasi sebelum membuat Kwitansi baru.';
        elseif (!$rincian || bccomp($total,(string)$invoice->total_tagihan,2)!==0 || bccomp($sisa,(string)$invoice->sisa_tagihan,2)!==0)
            $error = 'Rincian Invoice tidak konsisten.';
        return ['rincian'=>$rincian,'error'=>$error,'versi'=>hash('sha256',json_encode([$invoice->id,$invoice->total_dibayar,$invoice->sisa_tagihan,$rincian],JSON_THROW_ON_ERROR))];
    }

    public function create(
        Request $request,
        int $invoiceId
    )
    {

        // =========================================
        // 01. AMBIL DATA INVOICE AKTIF
        // =========================================

        $invoice = DB::table('invoice as inv')
            ->leftJoin(
                'order_pekerjaan as op',
                'op.id',
                '=',
                'inv.order_pekerjaan_id'
            )
            ->where('inv.id', $invoiceId)
            ->whereNull('inv.deleted_at')
            ->select(
                'inv.*',
                'op.nomor_order',
                'op.tanggal_order'
            )
            ->first();


        // =========================================
        // 02. VALIDASI KEBERADAAN INVOICE
        // =========================================

        abort_if(
            !$invoice,
            404,
            'Invoice tidak ditemukan atau sudah diarsipkan.'
        );


        // =========================================
        // 03. VALIDASI STATUS PEMBAYARAN
        // =========================================

        if (
            !in_array($invoice->status, [
                'belum_dibayar',
                'dibayar_sebagian',
            ], true)

            || $invoice->sisa_tagihan <= 0
        ) {

            return redirect()
                ->route('order.kwitansi', [
                    'tab' => 'invoice',
                ])
                ->with(
                    'error',
                    'Invoice tidak dapat menerima pembayaran baru.'
                );

        }


        // =========================================
        // 04. INFORMASI AWAL KWITANSI
        // =========================================

        $tanggalKwitansi = now()->format('Y-m-d');

        $dibuatOleh = $request->user()->name;

        $diterimaDari = $invoice->nama_klien;


        // =========================================
        // 05. METODE PEMBAYARAN
        // =========================================

        $metodePembayaran = [
            'tunai' => 'Tunai',
            'transfer' => 'Transfer Bank',
        ];

        // =========================================
        // 06. TAMPILKAN FORM BUAT KWITANSI
        // =========================================

        $alokasi = $this->konteksAlokasi($invoice);
        return view('order.kwitansi.create', compact(
            'alokasi',
            'invoice',
            'tanggalKwitansi',
            'dibuatOleh',
            'diterimaDari',
            'metodePembayaran'
        ));
    }
        /* =========================================
       FORM EDIT KWITANSI
    ========================================= */

    public function edit(
        Request $request,
        int $kwitansiId
    )
    {
        // =========================================
        // 01. AMBIL DATA KWITANSI AKTIF
        // =========================================

       $data = $this->dataPembayaranKwitansi($kwitansiId);
        $kwitansi = $data['kwitansi'];

// VALIDASI STATUS KWITANSI

abort_if(
    $kwitansi->status !== 'aktif',
    409,
    'Kwitansi yang sudah tidak aktif tidak dapat diedit.'
);

$terbilangPembayaran =
    $data['terbilangPembayaran'];


        // =========================================
        // 02. PERIODE TANGGAL KWITANSI
        // =========================================

        $tanggal = \Carbon\Carbon::parse(
            $kwitansi->tanggal_kwitansi
        );

        $tanggalMinimum = $tanggal->copy()
            ->startOfMonth()
            ->format('Y-m-d');

        $tanggalMaksimum = $tanggal->copy()
            ->endOfMonth()
            ->format('Y-m-d');


        // =========================================
        // 03. PILIHAN METODE PEMBAYARAN
        // =========================================

        $metodePembayaran = [
            'tunai' => 'Tunai',
            'transfer' => 'Transfer Bank',
        ];


        // =========================================
        // 04. VERSI DATA ADMINISTRATIF
        // =========================================

        $versiData = hash('sha256', serialize([
            'tanggal_kwitansi' =>
                (string) $kwitansi->tanggal_kwitansi,

            'diterima_dari' =>
                (string) $kwitansi->diterima_dari,

            'metode_pembayaran' =>
                (string) $kwitansi->metode_pembayaran,

            'keterangan' =>
                $kwitansi->keterangan,
        ]));


        // =========================================
        // 05. PERTAHANKAN KONTEKS DAFTAR
        // =========================================

        $parameterKembali = [
            'tab' => 'kwitansi',
        ];

        foreach ([
    'invoice_id',
    'bulan',
    'tahun',
    'metode',
    'cari',
    'page',
] as $filter) {

            $nilai = $request->query($filter);

            if (is_string($nilai)) {

                $parameterKembali[$filter] = $nilai;

            }

        }


        // =========================================
        // 06. TAMPILKAN FORM EDIT KWITANSI
        // =========================================

        return view('order.kwitansi.edit', compact(
            'kwitansi',
            'terbilangPembayaran',
            'tanggalMinimum',
            'tanggalMaksimum',
            'metodePembayaran',
            'versiData',
            'parameterKembali'
        ));
    }
        /* =========================================
       UPDATE KWITANSI
    ========================================= */

    public function update(
        Request $request,
        int $kwitansiId
    )
    {
        // =========================================
        // 01. VALIDASI DATA ADMINISTRATIF
        // =========================================

        $data = $request->validate([

            'tanggal_kwitansi' => [
                'required',
                'date_format:Y-m-d',
            ],

            'diterima_dari' => [
                'required',
                'string',
                'max:255',
            ],

            'metode_pembayaran' => [
                'required',
                'in:tunai,transfer',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'alasan' => [
                'required',
                'string',
                'max:10000',
            ],

            'versi_data' => [
                'required',
                'string',
                'regex:/^[a-f0-9]{64}$/D',
            ],

        ], [

            'tanggal_kwitansi.required' =>
                'Tanggal Kwitansi wajib diisi.',

            'tanggal_kwitansi.date_format' =>
                'Format tanggal Kwitansi tidak valid.',

            'diterima_dari.required' =>
                'Diterima Dari wajib diisi.',

            'diterima_dari.max' =>
                'Diterima Dari maksimal 255 karakter.',

            'metode_pembayaran.required' =>
                'Metode pembayaran wajib dipilih.',

            'metode_pembayaran.in' =>
                'Metode pembayaran tidak valid.',

            'keterangan.max' =>
                'Keterangan maksimal 10.000 karakter.',

            'alasan.required' =>
                'Alasan perubahan Kwitansi wajib diisi.',

            'alasan.max' =>
                'Alasan perubahan maksimal 10.000 karakter.',

            'versi_data.required' =>
                'Versi data Kwitansi wajib tersedia.',

            'versi_data.regex' =>
                'Versi data Kwitansi tidak valid.',

        ]);


        // =========================================
        // 02. IDENTITAS PENGGUNA
        // =========================================

        $user = $request->user();

        abort_if(
            !$user,
            401,
            'Pengguna belum terautentikasi.'
        );


        // =====================================
// 03. AMBIL REFERENSI INVOICE
// =====================================

$referensi = DB::table('kwitansi')
    ->where('id', $kwitansiId)
    ->whereNull('deleted_at')
    ->first([
        'id',
        'invoice_id',
    ]);

abort_if(
    !$referensi,
    404,
    'Kwitansi tidak ditemukan atau sudah diarsipkan.'
);


// =====================================
// 04. DATABASE TRANSACTION
// =====================================

$hasil = DB::transaction(function () use (
    $kwitansiId,
    $data,
    $user,
    $referensi
) {

            // =====================================
            // 05. KUNCI DATA INVOICE
            // =====================================

            $invoice = DB::table('invoice')
                ->where('id', $referensi->invoice_id)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first();

            abort_if(
                !$invoice,
                404,
                'Invoice tidak ditemukan atau sudah diarsipkan.'
            );


            $kwitansi = DB::table('kwitansi')
    ->where('id', $kwitansiId)
    ->where('invoice_id', $invoice->id)
    ->whereNull('deleted_at')
    ->lockForUpdate()
    ->first();

abort_if(
    !$kwitansi,
    404,
    'Kwitansi tidak ditemukan atau sudah diarsipkan.'
);

// VALIDASI STATUS KWITANSI SETELAH PENGUNCIAN

abort_if(
    $kwitansi->status !== 'aktif',
    409,
    'Kwitansi yang sudah tidak aktif tidak dapat diubah.'
);


            // =====================================
            // 07. DATA SEBELUM PERUBAHAN
            // =====================================

            $dataSebelum = [

                'tanggal_kwitansi' =>
                    (string) $kwitansi->tanggal_kwitansi,

                'diterima_dari' =>
                    (string) $kwitansi->diterima_dari,

                'metode_pembayaran' =>
                    (string) $kwitansi->metode_pembayaran,

                'keterangan' =>
                    $kwitansi->keterangan,

            ];


            // =====================================
            // 08. VALIDASI VERSI DATA
            // =====================================

            $versiDataSekarang = hash(
                'sha256',
                serialize($dataSebelum)
            );

            if (!hash_equals(
                $versiDataSekarang,
                $data['versi_data']
            )) {

                throw ValidationException::withMessages([

                    'versi_data' =>
                        'Data Kwitansi telah berubah. Silakan buka kembali halaman Edit Kwitansi.',

                ]);

            }


            // =====================================
            // 09. VALIDASI PERIODE PENOMORAN
            // =====================================

            $tanggalBaru = \Carbon\Carbon::parse(
                $data['tanggal_kwitansi']
            );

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

            $periodeNomor = sprintf(
                '/KWT/%s/%04d',
                $bulanRomawi[$tanggalBaru->month],
                $tanggalBaru->year
            );

            if (!str_ends_with(
                $kwitansi->nomor_kwitansi,
                $periodeNomor
            )) {

                throw ValidationException::withMessages([

                    'tanggal_kwitansi' =>
                        'Tanggal Kwitansi harus berada dalam bulan dan tahun yang sama dengan periode nomor Kwitansi.',

                ]);

            }


            // =====================================
            // 10. DATA SESUDAH PERUBAHAN
            // =====================================

            $dataSesudah = [

                'tanggal_kwitansi' =>
                    $data['tanggal_kwitansi'],

                'diterima_dari' =>
                    trim($data['diterima_dari']),

                'metode_pembayaran' =>
                    $data['metode_pembayaran'],

                'keterangan' =>
                    $data['keterangan'] ?? null,

            ];


            // =====================================
            // 11. PERIKSA PERUBAHAN DATA
            // =====================================

            if (($dataSebelum['tanggal_kwitansi'] !== $dataSesudah['tanggal_kwitansi'] || $dataSebelum['metode_pembayaran'] !== $dataSesudah['metode_pembayaran'])
                && DB::table('pembukuan_transaksi')->where('sumber_modul', 'kwitansi')->where('sumber_id', $kwitansiId)->lockForUpdate()->first(['id'])) {
                try {
                    app(\App\Services\PembukuanKoreksiKwitansiService::class)->simpan($kwitansiId, 'koreksi', $dataSesudah['tanggal_kwitansi'], $dataSesudah['metode_pembayaran'], trim($data['alasan']), $user);
                } catch (\InvalidArgumentException $e) {
                    throw ValidationException::withMessages(['kwitansi'=>$e->getMessage()]);
                }
            }

            if ($dataSebelum === $dataSesudah) {

                return [

                    'kwitansi_id' =>
                        $kwitansi->id,

                    'nomor_kwitansi' =>
                        $kwitansi->nomor_kwitansi,

                    'invoice_id' =>
                        $kwitansi->invoice_id,

                    'ada_perubahan' => false,

                ];

            }


            // =====================================
            // 12. SIMPAN RIWAYAT PERUBAHAN
            // =====================================

            \App\Models\KwitansiRiwayat::create([

                'kwitansi_id' =>
                    $kwitansi->id,

                'jenis_aktivitas' =>
                    'edit',

                'data_sebelum' =>
                    $dataSebelum,

                'data_sesudah' =>
                    $dataSesudah,

                'alasan' =>
                    trim($data['alasan']),

                'user_id' =>
                    $user->id,

                'nama_pengguna' =>
                    $user->name,

            ]);


            // =====================================
            // 13. UPDATE DATA ADMINISTRATIF
            // =====================================

            DB::table('kwitansi')
                ->where('id', $kwitansi->id)
                ->update(array_merge(

                    $dataSesudah,

                    [
                        'updated_at' => now(),
                    ]

                ));


            // =====================================
            // 14. HASIL PERUBAHAN
            // =====================================

            return [

                'kwitansi_id' =>
                    $kwitansi->id,

                'nomor_kwitansi' =>
                    $kwitansi->nomor_kwitansi,

                'invoice_id' =>
                    $kwitansi->invoice_id,

                'ada_perubahan' => true,

            ];

        }, 3);


        // =========================================
        // 15. PARAMETER KEMBALI
        // =========================================

        $parameterKembali = [
            'tab' => 'kwitansi',
        ];

        foreach ([
    'invoice_id',
    'bulan',
    'tahun',
    'metode',
    'cari',
    'page',
] as $filter) {

            $nilai = $request->query($filter);

            if (is_string($nilai)) {

                $parameterKembali[$filter] = $nilai;

            }

        }


        // =========================================
        // 16. RESPONSE UPDATE KWITANSI
        // =========================================

        return response()->json([

            'success' => true,

            'message' => $hasil['ada_perubahan']

                ? 'Perubahan Kwitansi berhasil disimpan.'

                : 'Tidak ada perubahan data Kwitansi.',

            'data' => $hasil,

            'redirect' => route(
                'order.kwitansi',
                $parameterKembali
            ),

        ], 200);

    }
    /* =========================================
   BATALKAN KWITANSI
========================================= */

public function batalkan(
    Request $request,
    int $kwitansiId
)
{
    // =====================================
    // 01. VALIDASI ALASAN PEMBATALAN
    // =====================================

    $data = $request->validate([

        'alasan_pembatalan' => [
            'required',
            'string',
            'max:10000',
        ],

    ], [

        'alasan_pembatalan.required' =>
            'Alasan pembatalan Kwitansi wajib diisi.',

        'alasan_pembatalan.string' =>
            'Alasan pembatalan tidak valid.',

        'alasan_pembatalan.max' =>
            'Alasan pembatalan maksimal 10.000 karakter.',

    ]);

    $alasanPembatalan = trim(
        $data['alasan_pembatalan']
    );

    if ($alasanPembatalan === '') {

        throw ValidationException::withMessages([

            'alasan_pembatalan' =>
                'Alasan pembatalan Kwitansi wajib diisi.',

        ]);

    }


    // =====================================
    // 02. IDENTITAS PENGGUNA
    // =====================================

    $user = $request->user();

    abort_if(
        !$user,
        401,
        'Pengguna belum terautentikasi.'
    );

    // Hak akses pembatalan wajib ditetapkan
    // sebelum route pembatalan diaktifkan.


    // =====================================
    // 03. DATABASE TRANSACTION
    // =====================================

    $referensi = DB::table('kwitansi')
        ->where('id', $kwitansiId)
        ->whereNull('deleted_at')
        ->first([
            'id',
            'invoice_id',
        ]);

    abort_if(
        !$referensi,
        404,
        'Kwitansi tidak ditemukan atau sudah diarsipkan.'
    );

    $hasil = DB::transaction(function () use (
        $kwitansiId,
        $alasanPembatalan,
        $user,
        $referensi
    ) {

        // =================================
        // 05. KUNCI DATA INVOICE
        // =================================

        $invoice = DB::table('invoice')
            ->where('id', $referensi->invoice_id)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first();

        abort_if(
            !$invoice,
            404,
            'Invoice tidak ditemukan atau sudah diarsipkan.'
        );


        // =================================
        // 06. KUNCI DATA KWITANSI
        // =================================

        $kwitansi = DB::table('kwitansi')
            ->where('id', $kwitansiId)
            ->where('invoice_id', $invoice->id)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first();

        abort_if(
            !$kwitansi,
            404,
            'Kwitansi tidak ditemukan.'
        );


        // =================================
        // 07. VALIDASI STATUS KWITANSI
        // =================================

        abort_if(
            $kwitansi->status !== 'aktif',
            409,
            'Kwitansi sudah tidak aktif dan tidak dapat dibatalkan kembali.'
        );
        // B05A: current reads under the Invoice lock, before reversal.
        if (DB::table('kwitansi_alokasi')->where('kwitansi_id', $kwitansiId)->lockForUpdate()->first(['id'])) {
            if (DB::table('kwitansi')->where('invoice_id', $invoice->id)->whereNull('deleted_at')->where('status', 'aktif')->where('id', '>', $kwitansiId)->lockForUpdate()->first(['id'])) {
                throw ValidationException::withMessages(['kwitansi'=>'Batalkan Kwitansi aktif terakhir terlebih dahulu agar snapshot alokasi tetap konsisten.']);
            }
            if (DB::table('pembukuan_titipan_mutasi')->where('invoice_id', $invoice->id)->lockForUpdate()->first(['id'])) {
                throw ValidationException::withMessages(['kwitansi'=>'Invoice memiliki mutasi titipan; perlu rekonsiliasi sebelum pembatalan.']);
            }
        }
        if (DB::table('pembukuan_transaksi')->where('sumber_modul', 'kwitansi')->where('sumber_id', $kwitansiId)->lockForUpdate()->first(['id'])) {
                try {
                    app(\App\Services\PembukuanKoreksiKwitansiService::class)->simpan($kwitansiId, 'batal', substr((string)$kwitansi->tanggal_kwitansi,0,10), $kwitansi->metode_pembayaran, $alasanPembatalan, $user);
                } catch (\InvalidArgumentException $e) {
                    throw ValidationException::withMessages(['kwitansi'=>$e->getMessage()]);
                }
        }

        // =================================
        // 08. AMBIL NOMINAL PEMBAYARAN
        // =================================

        $totalTagihan = $this->nominalKeSen(
            (string) $invoice->total_tagihan
        );

        $totalDibayarSebelumnya =
            $this->nominalKeSen(
                (string) $invoice->total_dibayar
            );

        $sisaTagihanSebelumnya =
            $this->nominalKeSen(
                (string) $invoice->sisa_tagihan
            );

        $jumlahPembayaran =
            $this->nominalKeSen(
                (string) $kwitansi->jumlah_pembayaran
            );


        // =================================
        // 09. VALIDASI KONSISTENSI INVOICE
        // =================================

        abort_if(

            $jumlahPembayaran <= 0

            || $jumlahPembayaran >
                $totalDibayarSebelumnya

            || $totalDibayarSebelumnya >
                $totalTagihan

            || $totalTagihan -
                $totalDibayarSebelumnya
                !== $sisaTagihanSebelumnya,

            409,

            'Data pembayaran Invoice tidak konsisten.'

        );

// =================================
// VALIDASI STATUS PEMBAYARAN INVOICE
// =================================

$statusInvoiceSebelumnya =
    $totalDibayarSebelumnya === 0
        ? 'belum_dibayar'
        : (
            $sisaTagihanSebelumnya === 0
                ? 'lunas'
                : 'dibayar_sebagian'
        );

abort_if(
    $invoice->status !== $statusInvoiceSebelumnya,
    409,
    'Status Invoice tidak sesuai dengan kondisi pembayaran.'
);
        // =================================
        // 10. VALIDASI RIWAYAT PEMBAYARAN
        // =================================

        $totalKwitansiAktif =
            $this->nominalKeSen(

                (string) DB::table('kwitansi')
                    ->where(
                        'invoice_id',
                        $invoice->id
                    )
                    ->whereNull('deleted_at')
                    ->where('status', 'aktif')
                    ->sum('jumlah_pembayaran')

            );

        abort_if(

            $totalKwitansiAktif
                !== $totalDibayarSebelumnya,

            409,

            'Total pembayaran Invoice tidak sesuai dengan riwayat Kwitansi aktif.'

        );


        // =================================
        // 11. DATA SEBELUM PEMBATALAN
        // =================================

        $dataSebelum = [

            'kwitansi' => [

                'nomor_kwitansi' =>
                    $kwitansi->nomor_kwitansi,

                'status' =>
                    $kwitansi->status,

                'jumlah_pembayaran' =>
                    $kwitansi->jumlah_pembayaran,

                'dibatalkan_at' =>
                    $kwitansi->dibatalkan_at,

                'dibatalkan_oleh' =>
                    $kwitansi->dibatalkan_oleh,

                'alasan_pembatalan' =>
                    $kwitansi->alasan_pembatalan,

            ],

            'invoice' => [

                'invoice_id' =>
                    $invoice->id,

                'nomor_invoice' =>
                    $invoice->nomor_invoice,

                'total_tagihan' =>
                    $invoice->total_tagihan,

                'total_dibayar' =>
                    $invoice->total_dibayar,

                'sisa_tagihan' =>
                    $invoice->sisa_tagihan,

                'status' =>
                    $invoice->status,

            ],

        ];


        // =================================
        // 12. UPDATE STATUS KWITANSI
        // =================================

        $waktuPembatalan = now();

        DB::table('kwitansi')
            ->where('id', $kwitansi->id)
            ->update([

                'status' =>
                    'dibatalkan',

                'dibatalkan_at' =>
                    $waktuPembatalan,

                'dibatalkan_oleh' =>
                    $user->id,

                'alasan_pembatalan' =>
                    $alasanPembatalan,

                'updated_at' =>
                    $waktuPembatalan,

            ]);


        // =================================
        // 13. HITUNG ULANG PEMBAYARAN AKTIF
        // =================================

        $totalDibayarBaru =
            $this->nominalKeSen(

                (string) DB::table('kwitansi')
                    ->where(
                        'invoice_id',
                        $invoice->id
                    )
                    ->whereNull('deleted_at')
                    ->where('status', 'aktif')
                    ->sum('jumlah_pembayaran')

            );

        abort_if(

            $totalDibayarBaru > $totalTagihan

            || $totalDibayarBaru !==
                $totalDibayarSebelumnya -
                $jumlahPembayaran,

            409,

            'Hasil koreksi pembayaran Invoice tidak konsisten.'

        );

        $sisaTagihanBaru =
            $totalTagihan - $totalDibayarBaru;


        // =================================
        // 14. TENTUKAN STATUS INVOICE
        // =================================

        if ($totalDibayarBaru === 0) {

            $statusInvoiceBaru =
                'belum_dibayar';

        } elseif ($sisaTagihanBaru === 0) {

            $statusInvoiceBaru =
                'lunas';

        } else {

            $statusInvoiceBaru =
                'dibayar_sebagian';

        }


        // =================================
        // 15. UPDATE PEMBAYARAN INVOICE
        // =================================

        DB::table('invoice')
            ->where('id', $invoice->id)
            ->update([

                'total_dibayar' =>
                    $this->senKeNominal(
                        $totalDibayarBaru
                    ),

                'sisa_tagihan' =>
                    $this->senKeNominal(
                        $sisaTagihanBaru
                    ),

                'status' =>
                    $statusInvoiceBaru,

                'updated_at' =>
                    $waktuPembatalan,

            ]);


        // =================================
        // 16. DATA SESUDAH PEMBATALAN
        // =================================

        $dataSesudah = [

            'kwitansi' => [

                'nomor_kwitansi' =>
                    $kwitansi->nomor_kwitansi,

                'status' =>
                    'dibatalkan',

                'jumlah_pembayaran' =>
                    $kwitansi->jumlah_pembayaran,

                'dibatalkan_at' =>
                    $waktuPembatalan
                        ->toDateTimeString(),

                'dibatalkan_oleh' =>
                    $user->id,

                'alasan_pembatalan' =>
                    $alasanPembatalan,

            ],

            'invoice' => [

                'invoice_id' =>
                    $invoice->id,

                'nomor_invoice' =>
                    $invoice->nomor_invoice,

                'total_tagihan' =>
                    $invoice->total_tagihan,

                'total_dibayar' =>
                    $this->senKeNominal(
                        $totalDibayarBaru
                    ),

                'sisa_tagihan' =>
                    $this->senKeNominal(
                        $sisaTagihanBaru
                    ),

                'status' =>
                    $statusInvoiceBaru,

            ],

        ];


        // =================================
        // 17. SIMPAN AUDIT TRAIL
        // =================================

        \App\Models\KwitansiRiwayat::create([

            'kwitansi_id' =>
                $kwitansi->id,

            'jenis_aktivitas' =>
                'pembatalan',

            'data_sebelum' =>
                $dataSebelum,

            'data_sesudah' =>
                $dataSesudah,

            'alasan' =>
                $alasanPembatalan,

            'user_id' =>
                $user->id,

            'nama_pengguna' =>
                $user->name,

        ]);


        // =================================
        // 18. HASIL PEMBATALAN
        // =================================

        return [

            'kwitansi_id' =>
                $kwitansi->id,

            'nomor_kwitansi' =>
                $kwitansi->nomor_kwitansi,

            'invoice_id' =>
                $invoice->id,

            'status_kwitansi' =>
                'dibatalkan',

            'jumlah_pembayaran_dibatalkan' =>
                $this->senKeNominal(
                    $jumlahPembayaran
                ),

            'total_dibayar' =>
                $this->senKeNominal(
                    $totalDibayarBaru
                ),

            'sisa_tagihan' =>
                $this->senKeNominal(
                    $sisaTagihanBaru
                ),

            'status_invoice' =>
                $statusInvoiceBaru,

        ];

    }, 3);


    // =====================================
    // 19. PERTAHANKAN KONTEKS DAFTAR
    // =====================================

    $parameterKembali = [

        'tab' => 'kwitansi',

    ];

    foreach ([
        'bulan',
        'tahun',
        'metode',
        'cari',
        'page',
    ] as $filter) {

        $nilai = $request->query($filter);

        if (is_string($nilai)) {

            $parameterKembali[$filter] =
                $nilai;

        }

    }

    if (
        $request->query('invoice_id')
        === (string) $hasil['invoice_id']
    ) {

        $parameterKembali['invoice_id'] =
            $hasil['invoice_id'];

    }


    // =====================================
    // 20. RESPONSE PEMBATALAN
    // =====================================

    return response()->json([

        'success' => true,

        'message' =>
            'Kwitansi berhasil dibatalkan.',

        'data' =>
            $hasil,

        'redirect' =>
            route(
                'order.kwitansi',
                $parameterKembali
            ),

    ], 200);

}
    /* =========================================
   SIMPAN KWITANSI
========================================= */

public function store(
    Request $request,
    int $invoiceId
)
{
    // =========================================
    // 01. VALIDASI DATA PEMBAYARAN
    // =========================================

    $data = $request->validate([

    'alokasi_payload' => ['required','string','json','max:100000'],
    'request_id' => [
        'required',
        'uuid',
    ],

    'tanggal_kwitansi' => [

            'required',
            'date_format:Y-m-d',
        ],

        'diterima_dari' => [
            'required',
            'string',
            'max:255',
        ],

        'jumlah_pembayaran' => [
            'required',
            'regex:/^[0-9]{1,16}(?:\.[0-9]{1,2})?$/D',
        ],

        'metode_pembayaran' => [
            'required',
            'in:tunai,transfer',
        ],

        'keterangan' => [
            'nullable',
            'string',
            'max:10000',
        ],

    ], [

    'request_id.required' =>
        'Identitas permintaan penyimpanan wajib tersedia.',

    'request_id.uuid' =>
        'Identitas permintaan penyimpanan tidak valid.',

    'tanggal_kwitansi.required' =>
        'Tanggal Kwitansi wajib diisi.',

        'tanggal_kwitansi.date_format' =>
            'Format tanggal Kwitansi tidak valid.',

        'diterima_dari.required' =>
            'Diterima Dari wajib diisi.',

        'diterima_dari.max' =>
            'Diterima Dari maksimal 255 karakter.',

        'jumlah_pembayaran.required' =>
            'Jumlah pembayaran wajib diisi.',

        'jumlah_pembayaran.regex' =>
            'Format jumlah pembayaran tidak valid.',

        'metode_pembayaran.required' =>
            'Metode pembayaran wajib dipilih.',

        'metode_pembayaran.in' =>
            'Metode pembayaran tidak valid.',

        'keterangan.max' =>
            'Keterangan maksimal 10.000 karakter.',

    ]);
$data['request_id'] = strtolower($data['request_id']);
$data['alokasi_hash'] = hash('sha256', $data['alokasi_payload']);

    // =========================================
    // 02. KONVERSI NOMINAL KE SATUAN SEN
    // =========================================

    $jumlahPembayaran = $this->nominalKeSen(
        (string) $data['jumlah_pembayaran']
    );

    if ($jumlahPembayaran <= 0) {

        throw ValidationException::withMessages([

            'jumlah_pembayaran' =>
                'Jumlah pembayaran harus lebih dari nol.',

        ]);

    }


    // =========================================
    // 03. DATABASE TRANSACTION
    // =========================================

    $hasil = DB::transaction(function () use (
        $request,
        $invoiceId,
        $data,
        $jumlahPembayaran
    ) {

        // =====================================
        // 04. AMBIL DAN KUNCI DATA INVOICE
        // =====================================

        $invoice = DB::table('invoice')
            ->where('id', $invoiceId)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first();


        abort_if(
            !$invoice,
            404,
            'Invoice tidak ditemukan atau sudah diarsipkan.'
        );


// =====================================
// 04A. PENGAMANAN PENYIMPANAN GANDA
// =====================================

$kwitansiExisting = DB::table('kwitansi')
    ->where('request_id', $data['request_id'])
    ->first();

if ($kwitansiExisting) {

        // =====================================
    // AMBIL DATA ADMINISTRATIF AWAL KWITANSI
    // =====================================

    $dataAwalKwitansi = [

        'tanggal_kwitansi' =>
            (string) $kwitansiExisting->tanggal_kwitansi,

        'diterima_dari' =>
            (string) $kwitansiExisting->diterima_dari,

        'metode_pembayaran' =>
            (string) $kwitansiExisting->metode_pembayaran,

        'keterangan' =>
            $kwitansiExisting->keterangan,

    ];


    // =====================================
    // PERIKSA RIWAYAT EDIT PERTAMA
    // =====================================

    $riwayatEditPertama =
        \App\Models\KwitansiRiwayat::query()

            ->where(
                'kwitansi_id',
                $kwitansiExisting->id
            )

            ->where(
                'jenis_aktivitas',
                'edit'
            )

            ->orderBy('id')

            ->first();


    // =====================================
    // GUNAKAN DATA SEBELUM EDIT PERTAMA
    // =====================================

    if ($riwayatEditPertama) {

        $dataSebelumEdit =
            $riwayatEditPertama->data_sebelum;

        abort_if(

            !is_array($dataSebelumEdit)

            || !array_key_exists(
                'tanggal_kwitansi',
                $dataSebelumEdit
            )

            || !array_key_exists(
                'diterima_dari',
                $dataSebelumEdit
            )

            || !array_key_exists(
                'metode_pembayaran',
                $dataSebelumEdit
            )

            || !array_key_exists(
                'keterangan',
                $dataSebelumEdit
            ),

            409,

            'Riwayat data awal Kwitansi tidak lengkap.'

        );

        $dataAwalKwitansi = $dataSebelumEdit;

    }


    // =====================================
    // PERIKSA KESESUAIAN PERMINTAAN AWAL
    // =====================================

    $dataSama =

        (int) $kwitansiExisting->invoice_id
            === (int) $invoice->id

        && (string) $dataAwalKwitansi['tanggal_kwitansi']
            === $data['tanggal_kwitansi']

        && (string) $dataAwalKwitansi['diterima_dari']
            === trim($data['diterima_dari'])

        && $this->nominalKeSen(
            (string) $kwitansiExisting->jumlah_pembayaran
        ) === $jumlahPembayaran

        && (string) $dataAwalKwitansi['metode_pembayaran']
            === $data['metode_pembayaran']

        && $dataAwalKwitansi['keterangan']
            === ($data['keterangan'] ?? null);


    // TOLAK UUID SAMA DENGAN DATA BERBEDA

    $riwayatAlokasi = DB::table('kwitansi_riwayat')->where('kwitansi_id',$kwitansiExisting->id)->where('jenis_aktivitas','alokasi')->first();
    $snapshotAlokasi = $riwayatAlokasi ? json_decode($riwayatAlokasi->data_sesudah,true) : [];
    $dataSama = $dataSama && ($snapshotAlokasi['request_hash'] ?? null) === $data['alokasi_hash'];
    if (!$dataSama) {

        throw ValidationException::withMessages([

            'request_id' =>
                'Identitas permintaan sudah digunakan untuk data pembayaran yang berbeda.',

        ]);

    }


    // TOLAK KWITANSI YANG SUDAH DIARSIPKAN

    if ($kwitansiExisting->deleted_at !== null) {

        throw ValidationException::withMessages([

            'request_id' =>
                'Kwitansi dari permintaan ini sudah diarsipkan.',

        ]);

    }

// =====================================
// TOLAK PENGIRIMAN ULANG KWITANSI BATAL
// =====================================

if ($kwitansiExisting->status !== 'aktif') {

    throw ValidationException::withMessages([

        'request_id' =>
            'Kwitansi dari permintaan ini sudah tidak aktif. Gunakan permintaan pembayaran baru.',

    ]);

}
    // KEMBALIKAN KWITANSI YANG SUDAH TERSIMPAN
    // TANPA MENCATAT PEMBAYARAN BARU

    return [

        'kwitansi_id' =>
            $kwitansiExisting->id,

        'nomor_kwitansi' =>
            $kwitansiExisting->nomor_kwitansi,

        'invoice_id' =>
            $invoice->id,

        'total_dibayar' =>
            $this->senKeNominal(
                $this->nominalKeSen(
                    (string) $invoice->total_dibayar
                )
            ),

        'sisa_tagihan' =>
            $this->senKeNominal(
                $this->nominalKeSen(
                    (string) $invoice->sisa_tagihan
                )
            ),

        'status_invoice' =>
            $invoice->status,

        'pengiriman_ulang' => true,

    ];

}

        // =====================================
        // 05. VALIDASI STATUS INVOICE
        // =====================================

        if (!in_array($invoice->status, [

            'belum_dibayar',
            'dibayar_sebagian',

        ], true)) {

            throw ValidationException::withMessages([

                'invoice' =>
                    'Invoice tidak dapat menerima pembayaran baru.',

            ]);

        }


        // =====================================
        // 06. AMBIL NOMINAL INVOICE
        // =====================================

        $totalTagihan = $this->nominalKeSen(
            (string) $invoice->total_tagihan
        );

        $totalDibayarSebelumnya = $this->nominalKeSen(
            (string) $invoice->total_dibayar
        );

        $sisaTagihanSebelumnya = $this->nominalKeSen(
            (string) $invoice->sisa_tagihan
        );


        // =====================================
        // 07. VALIDASI KONSISTENSI TAGIHAN
        // =====================================

        if (
            $totalDibayarSebelumnya > $totalTagihan ||

            $totalTagihan - $totalDibayarSebelumnya
                !== $sisaTagihanSebelumnya
        ) {

            throw ValidationException::withMessages([

                'invoice' =>
                    'Data pembayaran Invoice tidak konsisten.',

            ]);

        }


        // =====================================
        // 08. PERIKSA RIWAYAT KWITANSI
        // =====================================

        $totalKwitansiSebelumnya = $this->nominalKeSen(

    (string) DB::table('kwitansi')
        ->where('invoice_id', $invoiceId)
        ->whereNull('deleted_at')
        ->where('status', 'aktif')
        ->sum('jumlah_pembayaran')

);


        if (
            $totalKwitansiSebelumnya
                !== $totalDibayarSebelumnya
        ) {

            throw ValidationException::withMessages([

                'invoice' =>
                    'Total pembayaran Invoice tidak sesuai dengan riwayat Kwitansi.',

            ]);

        }


        // =====================================
        // 09. VALIDASI JUMLAH PEMBAYARAN
        // =====================================

        if (
            $sisaTagihanSebelumnya <= 0 ||

            $jumlahPembayaran > $sisaTagihanSebelumnya
        ) {

            throw ValidationException::withMessages([

                'jumlah_pembayaran' =>
                    'Jumlah pembayaran tidak boleh melebihi sisa tagihan Invoice.',

            ]);

        }


        // =====================================
        // 10. HITUNG PEMBAYARAN TERBARU
        // =====================================

        $totalDibayarBaru =
            $totalDibayarSebelumnya
            + $jumlahPembayaran;


        $sisaTagihanBaru =
            $totalTagihan
            - $totalDibayarBaru;


        $statusInvoice = $sisaTagihanBaru === 0

            ? 'lunas'

            : 'dibayar_sebagian';


        // =====================================
        // 11. TERBITKAN NOMOR KWITANSI
        // =====================================

        $nomorKwitansi = $this->buatNomorKwitansi(

            $data['tanggal_kwitansi']

        );


        // =====================================
        // 12. SIMPAN DATA KWITANSI
        // =====================================

        $konteksSebelum = $this->konteksAlokasi($invoice);
        if ($konteksSebelum['error']) throw ValidationException::withMessages(['alokasi_payload'=>$konteksSebelum['error']]);
        $kwitansiBaru = \App\Models\Kwitansi::create([

        'invoice_id' => $invoice->id,

        'request_id' => $data['request_id'],

        'nomor_kwitansi' => $nomorKwitansi,
                'tanggal_kwitansi' =>
                    $data['tanggal_kwitansi'],

                'dibuat_oleh' =>
                    $request->user()->name,

                'nama_klien' =>
                    $invoice->nama_klien,

                'diterima_dari' =>
                    trim($data['diterima_dari']),

                'jumlah_pembayaran' =>
    $this->senKeNominal($jumlahPembayaran),

// SNAPSHOT PEMBAYARAN KWITANSI

'tagihan_sebelum_pembayaran' =>
    $this->senKeNominal($sisaTagihanSebelumnya),

'sisa_tagihan_saat_kwitansi' =>
    $this->senKeNominal($sisaTagihanBaru),

'status_invoice_saat_kwitansi' =>
    $statusInvoice,

'metode_pembayaran' =>
    $data['metode_pembayaran'],

                'keterangan' =>
                    $data['keterangan'] ?? null,

            ]);
        $kwitansiId = $kwitansiBaru->id;
        try {
            $p = json_decode($data['alokasi_payload'],true,512,JSON_THROW_ON_ERROR);
            if (!is_array($p) || ($p['versi'] ?? null) !== $konteksSebelum['versi'] || $konteksSebelum['error'])
                throw new \InvalidArgumentException($konteksSebelum['error'] ?? 'Data Invoice berubah. Muat ulang formulir.');
            $flags = []; $khusus = [];
            $pilihan = $p['klasifikasi'] ?? null;
            if (!is_array($pilihan) || count($pilihan)!==count($konteksSebelum['rincian'])) throw new \InvalidArgumentException('Konfirmasi klasifikasi setiap rincian.');
            foreach ($konteksSebelum['rincian'] as $r) {
                $v = $pilihan[$r['id']] ?? null;
                if (!in_array($v,['titipan','bukan_titipan'],true)) throw new \InvalidArgumentException('Konfirmasi klasifikasi setiap rincian.');
                $flags[(int)$r['id']] = $v === 'titipan';
            }
            $metode = $jumlahPembayaran === $sisaTagihanSebelumnya ? 'pelunasan' : ($p['metode'] ?? '');
            if (!is_string($metode) || !in_array($metode,['pelunasan','prioritas_titipan','proporsional','khusus'],true)) throw new \InvalidArgumentException('Metode alokasi tidak valid.');
            if ($metode === 'khusus') {
                if (!is_array($p['khusus'] ?? null)) throw new \InvalidArgumentException('Alokasi khusus tidak valid.');
                foreach ($p['khusus'] as $id=>$v) {
                    if (!isset($flags[$id]) || !is_string($v)) throw new \InvalidArgumentException('Rincian khusus tidak valid.');
                    $khusus[]=['invoice_rincian_id'=>(int)$id,'jumlah'=>$v];
                }
            }
            $hasilAlokasi = app(\App\Services\PembukuanPenyimpananAlokasiKwitansiService::class)->simpanBaru($kwitansiBaru,$request->user(),$metode,$flags,$khusus);
            app(\App\Services\PembukuanPenerimaanKwitansiService::class)->simpanBaru($kwitansiBaru, $request->user());
            $riwayat = DB::table('kwitansi_riwayat')->where('kwitansi_id',$kwitansiId)->where('jenis_aktivitas','alokasi');
            $riwayat->update(['data_sesudah'=>json_encode($hasilAlokasi+['request_hash'=>$data['alokasi_hash']],JSON_THROW_ON_ERROR)]);
        } catch (\InvalidArgumentException $e) {
            throw ValidationException::withMessages(['alokasi_payload'=>$e->getMessage()]);
        }

        // =====================================
        // 13. PERBARUI PEMBAYARAN INVOICE
        // =====================================

        DB::table('invoice')
            ->where('id', $invoice->id)
            ->update([

                'total_dibayar' =>
                    $this->senKeNominal($totalDibayarBaru),

                'sisa_tagihan' =>
                    $this->senKeNominal($sisaTagihanBaru),

                'status' =>
                    $statusInvoice,

                'updated_at' =>
                    now(),

            ]);


        // =====================================
        // 14. HASIL PENYIMPANAN
        // =====================================

        return [

            'kwitansi_id' =>
                $kwitansiId,

            'nomor_kwitansi' =>
                $nomorKwitansi,

            'invoice_id' =>
                $invoice->id,

            'total_dibayar' =>
                $this->senKeNominal($totalDibayarBaru),

            'sisa_tagihan' =>
                $this->senKeNominal($sisaTagihanBaru),

           'status_invoice' =>
    $statusInvoice,

'pengiriman_ulang' => false,

];

    }, 3);


    
// =========================================
// 15. RESPONSE PENYIMPANAN
// =========================================

return response()->json([

    'success' => true,

    'message' => $hasil['pengiriman_ulang']

        ? 'Kwitansi sudah tersimpan sebelumnya. Tidak ada pembayaran tambahan yang dicatat.'

        : 'Kwitansi berhasil disimpan.',

    'data' => $hasil,

    'redirect' =>
        route('order.kwitansi', [
            'tab' => 'invoice',
        ]),

], $hasil['pengiriman_ulang'] ? 200 : 201);


}


/* =========================================
   KONVERSI NOMINAL KE SEN
========================================= */

private function nominalKeSen(
    string $nominal
): int
{
    if (!preg_match(
        '/^([0-9]{1,16})(?:\.([0-9]{1,2}))?$/D',
        $nominal,
        $bagian
    )) {

        throw ValidationException::withMessages([

            'jumlah_pembayaran' =>
                'Nominal pembayaran atau tagihan tidak valid.',

        ]);

    }


    $rupiah = (int) $bagian[1];

    $sen = (int) str_pad(
        $bagian[2] ?? '0',
        2,
        '0',
        STR_PAD_RIGHT
    );


    return ($rupiah * 100) + $sen;

}


/* =========================================
   KONVERSI SEN KE NOMINAL DATABASE
========================================= */

private function senKeNominal(
    int $sen
): string
{
    return sprintf(

        '%d.%02d',

        intdiv($sen, 100),

        $sen % 100

    );

}
    /* =========================================
       PENOMORAN OTOMATIS KWITANSI
    ========================================= */

    private function buatNomorKwitansi(
        string $tanggalKwitansi
    ): string
    {
        // =========================================
        // 01. PASTIKAN DALAM DATABASE TRANSACTION
        // =========================================

        if (DB::transactionLevel() < 1) {

            throw new \LogicException(
                'Penomoran Kwitansi harus dilakukan dalam database transaction.'
            );

        }


        // =========================================
        // 02. PERIODE PENOMORAN
        // =========================================

        $tanggal = \Carbon\Carbon::parse(
            $tanggalKwitansi
        );

        $tahun = (int) $tanggal->year;

        $bulan = (int) $tanggal->month;


        // =========================================
        // 03. KONVERSI BULAN ROMAWI
        // =========================================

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


        // =========================================
        // 04. SIAPKAN NOMOR URUT PERIODE
        // =========================================

        DB::table('nomor_urut_kwitansi')
            ->insertOrIgnore([
                'tahun' => $tahun,
                'bulan' => $bulan,
                'nomor_terakhir' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);


        // =========================================
        // 05. KUNCI BARIS NOMOR URUT
        // =========================================

        $nomorUrut = DB::table('nomor_urut_kwitansi')
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->lockForUpdate()
            ->first();


        // =========================================
        // 06. TAMBAHKAN NOMOR URUT
        // =========================================

        $nomorBerikutnya =
            (int) $nomorUrut->nomor_terakhir + 1;


        // =========================================
        // 07. SIMPAN NOMOR URUT TERAKHIR
        // =========================================

        DB::table('nomor_urut_kwitansi')
            ->where('id', $nomorUrut->id)
            ->update([
                'nomor_terakhir' => $nomorBerikutnya,
                'updated_at' => now(),
            ]);


        // =========================================
        // 08. FORMAT NOMOR KWITANSI
        // =========================================

        return sprintf(
            '%03d/KWT/%s/%04d',
            $nomorBerikutnya,
            $bulanRomawi[$bulan],
            $tahun
        );
    }


}
