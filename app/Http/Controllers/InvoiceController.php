<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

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

        $hasil = $this->susunKelompokTagihan($daftarObjek, $daftarRincian, $daftarPajak);
        $kelompokTagihan = $hasil['kelompokTagihan'];
        $totalTagihan = $hasil['totalTagihan'];
        $terbilangTagihan = ucfirst($this->terbilang((int) round($totalTagihan)) . ' rupiah');
        $selisihTagihan = round((float) $order->total_biaya - $totalTagihan, 2);

        return view('order.invoice.create', compact(
            'order', 'daftarLayanan', 'daftarObjek', 'daftarRincian', 'daftarPajak',
            'kelompokTagihan', 'totalTagihan', 'terbilangTagihan', 'selisihTagihan'
        ));
    }

    /* =========================================
       DETAIL INVOICE
    ========================================= */
    public function show(int $id)
    {
        $invoice = DB::table('invoice')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();

        abort_if(!$invoice, 404, 'Invoice tidak ditemukan.');

        // Referensi Order tetap tersedia meskipun Order diarsipkan.
        $order = DB::table('order_pekerjaan')
            ->where('id', $invoice->order_pekerjaan_id)
            ->select('id', 'nomor_order', 'tanggal_order')
            ->first();

        $daftarObjek = DB::table('invoice_objek')
            ->where('invoice_id', $id)
            ->orderBy('urutan')->orderBy('id')->get();

        $kelompokTagihan = DB::table('invoice_kelompok')
            ->where('invoice_id', $id)
            ->orderBy('urutan')->orderBy('id')->get();

        $daftarRincian = DB::table('invoice_rincian as r')
            ->join('invoice_kelompok as k', 'k.id', '=', 'r.invoice_kelompok_id')
            ->where('k.invoice_id', $id)
            ->select('r.*')
            ->orderBy('k.urutan')->orderBy('k.id')
            ->orderBy('r.urutan')->orderBy('r.id')->get();

        $rincianPerKelompok = $daftarRincian->groupBy('invoice_kelompok_id');
        foreach ($kelompokTagihan as $kelompok) {
            $kelompok->rincian = $rincianPerKelompok->get($kelompok->id, collect());
        }

        $daftarRekening = DB::table('invoice_rekening')
            ->where('invoice_id', $id)
            ->orderBy('urutan')->orderBy('id')->get();

        return view('order.invoice.show', compact(
            'invoice', 'order', 'daftarObjek', 'kelompokTagihan',
            'daftarRincian', 'daftarRekening'
        ));
    }
/* =========================================
   EDIT INVOICE
========================================= */

public function edit(int $id)
{
    // 01. Ambil Invoice yang masih aktif

    $invoice = DB::table('invoice')
        ->where('id', $id)
        ->whereNull('deleted_at')
        ->first();

    abort_if(
        !$invoice,
        404,
        'Invoice tidak ditemukan.'
    );

    // 02. Cegah perubahan Invoice yang sudah dibayar

    if (
        $invoice->status !== 'belum_dibayar' ||
        (float) $invoice->total_dibayar > 0
    ) {
        return redirect()
            ->route('order.invoice.show', $id)
            ->with(
                'error',
                'Invoice yang sudah menerima pembayaran tidak dapat diedit.'
            );
    }

    // 03. Ambil referensi Order Pekerjaan

    $order = DB::table('order_pekerjaan')
        ->where('id', $invoice->order_pekerjaan_id)
        ->first();

    abort_if(
        !$order,
        404,
        'Referensi Order Pekerjaan tidak ditemukan.'
    );

    // 04. Gunakan identitas dan nominal Invoice tersimpan

    $order->nama_klien = $invoice->nama_klien;
    $order->kontak_klien = $invoice->kontak_klien;
    $order->email_klien = $invoice->email_klien;
    $order->alamat_klien = $invoice->alamat_klien;

    $order->subtotal_layanan = $invoice->subtotal_layanan;
    $order->subtotal_pph = $invoice->subtotal_pph;
    $order->subtotal_bphtb = $invoice->subtotal_bphtb;
    $order->total_biaya = $invoice->total_tagihan;

    // 05. Ambil data objek Invoice

    $daftarObjek = DB::table('invoice_objek')
        ->where('invoice_id', $id)
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    // 06. Ambil kelompok tagihan Invoice

    $kelompokTagihan = DB::table('invoice_kelompok')
        ->where('invoice_id', $id)
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    // 07. Ambil rincian tagihan Invoice

    $daftarRincian = DB::table('invoice_rincian as r')
        ->join(
            'invoice_kelompok as k',
            'k.id',
            '=',
            'r.invoice_kelompok_id'
        )
        ->where('k.invoice_id', $id)
        ->select('r.*')
        ->orderBy('k.urutan')
        ->orderBy('k.id')
        ->orderBy('r.urutan')
        ->orderBy('r.id')
        ->get();

    $rincianPerKelompok = $daftarRincian
        ->groupBy('invoice_kelompok_id');

    foreach ($kelompokTagihan as $kelompok) {

        $kelompok->rincian = $rincianPerKelompok
            ->get($kelompok->id, collect());

    }

    // 08. Ambil rekening pembayaran Invoice

    $daftarRekening = DB::table('invoice_rekening')
        ->where('invoice_id', $id)
        ->orderBy('urutan')
        ->orderBy('id')
        ->get();

    // 09. Total dan terbilang Invoice

    $totalTagihan = $invoice->total_tagihan;

    [$rupiah, $sen] = array_pad(
        explode('.', (string) $totalTagihan, 2),
        2,
        '0'
    );

    $sen = (int) str_pad(
        $sen,
        2,
        '0',
        STR_PAD_RIGHT
    );

    $terbilangTagihan = ucfirst(
        $this->terbilang((int) $rupiah)
        . ' rupiah'
        . ($sen
            ? ' ' . $this->terbilang($sen) . ' sen'
            : '')
    );

    $selisihTagihan = 0;

    $modeEdit = true;

    // 10. Tampilkan formulir Invoice

    return view('order.invoice.create', compact(
        'invoice',
        'order',
        'daftarObjek',
        'kelompokTagihan',
        'daftarRincian',
        'daftarRekening',
        'totalTagihan',
        'terbilangTagihan',
        'selisihTagihan',
        'modeEdit'
    ));
}
/* =========================================
   UPDATE INVOICE
========================================= */

public function update(Request $request, int $id)
{
    // 01. Validasi data perubahan

    $data = $this->validasiInputInvoice($request);

    // 02. Simpan perubahan dalam transaksi database

    $hasil = DB::transaction(function () use ($data, $id) {

        // Ambil dan kunci Invoice

        $invoice = DB::table('invoice')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first();

        abort_if(
            !$invoice,
            404,
            'Invoice tidak ditemukan.'
        );

        // 03. Periksa status pembayaran

        if (
            $invoice->status !== 'belum_dibayar' ||
            (float) $invoice->total_dibayar !== 0.0
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'invoice' => 'Invoice yang sudah menerima pembayaran tidak dapat diedit.'
            ]);
        }

        // 04. Pastikan referensi Order tidak berubah

        if (
            (int) $data['order_pekerjaan_id'] !==
            (int) $invoice->order_pekerjaan_id
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'order_pekerjaan_id' => 'Referensi Order Pekerjaan tidak dapat diubah.'
            ]);
        }

        // 05. Periksa periode tanggal Invoice

        $periodeLama = \Carbon\Carbon::parse(
            $invoice->tanggal_invoice
        )->format('Y-m');

        $periodeBaru = \Carbon\Carbon::parse(
            $data['tanggal_invoice']
        )->format('Y-m');

        if ($periodeLama !== $periodeBaru) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'tanggal_invoice' => 'Tanggal Invoice harus berada dalam bulan dan tahun yang sama dengan Invoice awal.'
            ]);
        }

        $waktu = now();

        // 06. Update informasi Invoice

        DB::table('invoice')
            ->where('id', $id)
            ->update([
                'tanggal_invoice' => $data['tanggal_invoice'],
                'keterangan' => $data['keterangan'] ?? null,
                'updated_at' => $waktu,
            ]);

        // 07. Ganti daftar rekening pembayaran

        DB::table('invoice_rekening')
            ->where('invoice_id', $id)
            ->delete();

        foreach ($data['rekening'] as $rekening) {

            DB::table('invoice_rekening')->insert([
                'invoice_id' => $id,
                'nama_bank' => $rekening['nama_bank'],
                'nomor_rekening' => $rekening['nomor_rekening'],
                'atas_nama' => $rekening['atas_nama'],
                'urutan' => $rekening['urutan'],
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ]);

        }

        // 08. Hasil penyimpanan

        return [
            'id' => $id,
            'nomor_invoice' => $invoice->nomor_invoice,
        ];

    }, 3);

    // 09. Kirim respons penyimpanan

    return response()->json([
        'success' => true,
        'message' => 'Perubahan Invoice berhasil disimpan.',
        'id' => $hasil['id'],
        'nomor_invoice' => $hasil['nomor_invoice'],
        'redirect' => route(
            'order.invoice.show',
            $hasil['id']
        ),
    ]);
}
/* =========================================
   HAPUS INVOICE / SOFT DELETE
========================================= */

public function destroy(int $id)
{
    $hasil = DB::transaction(function () use ($id) {

        // 01. Ambil dan kunci Invoice

        $invoice = DB::table('invoice')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first();

        abort_if(
            !$invoice,
            404,
            'Invoice tidak ditemukan.'
        );

        // 02. Periksa status pembayaran

        if (
            $invoice->status !== 'belum_dibayar' ||
            (float) $invoice->total_dibayar !== 0.0
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'invoice' => 'Invoice yang sudah menerima pembayaran tidak dapat dihapus.'
            ]);
        }

        // 03. Soft Delete Invoice

        $waktu = now();

        DB::table('invoice')
            ->where('id', $id)
            ->update([
                'deleted_at' => $waktu,
                'updated_at' => $waktu,
            ]);

        // 04. Hasil penghapusan

        return [
            'id' => $invoice->id,
            'nomor_invoice' => $invoice->nomor_invoice,
        ];

    }, 3);

    // 05. Respons penghapusan

    return response()->json([
        'success' => true,
        'message' => 'Invoice berhasil dihapus dan dipindahkan ke arsip.',
        'id' => $hasil['id'],
        'nomor_invoice' => $hasil['nomor_invoice'],
        'redirect_url' => route('order.invoice', [
            'tab' => 'invoice',
        ]),
    ]);
}
/* =========================================
   ARSIP INVOICE
========================================= */

public function arsip(Request $request)
{
    // 01. Pencarian

    $pencarian = trim(
        (string) $request->input('cari', '')
    );


    // 02. Total seluruh Invoice yang diarsipkan

    $totalArsip = DB::table('invoice')
        ->whereNotNull('deleted_at')
        ->count();


    // 03. Query daftar Arsip Invoice

    $queryArsip = DB::table('invoice as inv')

        ->leftJoin(
            'order_pekerjaan as op',
            'op.id',
            '=',
            'inv.order_pekerjaan_id'
        )

        ->whereNotNull('inv.deleted_at')

        ->select(
            'inv.id',
            'inv.order_pekerjaan_id',
            'inv.nomor_invoice',
            'inv.tanggal_invoice',
            'inv.nama_klien',
            'inv.total_tagihan',
            'inv.total_dibayar',
            'inv.status',
            'inv.deleted_at',
            'op.nomor_order'
        );


    // 04. Filter pencarian

    if ($pencarian !== '') {

        $queryArsip->where(
            function ($query) use ($pencarian) {

                $query
                    ->where(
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

            }
            
        );

    }


    // 05. Urutan dan pagination

    $daftarArsip = $queryArsip

        ->orderByDesc('inv.deleted_at')

        ->orderByDesc('inv.id')

        ->paginate(10)

        ->withQueryString();


    // 06. Tampilkan halaman Arsip Invoice

    return view(
        'order.invoice.arsip',
        compact(
            'totalArsip',
            'daftarArsip',
            'pencarian'
        )
    );
}
/* =========================================
   PULIHKAN INVOICE DARI ARSIP
========================================= */

public function restore(int $id)
{
    return DB::transaction(function () use ($id) {

        // 01. Ambil Invoice yang diarsipkan

        $invoice = DB::table('invoice')
            ->where('id', $id)
            ->whereNotNull('deleted_at')
            ->lockForUpdate()
            ->first();


        // 02. Validasi keberadaan Invoice

        if (!$invoice) {

            return response()->json([
                'success' => false,
                'message' => 'Invoice tidak ditemukan dalam arsip.'
            ], 404);

        }


        // 03. Pastikan belum ada pembayaran

        if (
            $invoice->status !== 'belum_dibayar' ||
            (float) $invoice->total_dibayar !== 0.0
        ) {

            return response()->json([
                'success' => false,
                'message' => 'Invoice yang memiliki pembayaran tidak dapat dipulihkan melalui fitur ini.'
            ], 422);

        }


        // 04. Pastikan Order Pekerjaan masih aktif

        $order = DB::table('order_pekerjaan')
            ->where('id', $invoice->order_pekerjaan_id)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first();

        if (!$order) {

            return response()->json([
                'success' => false,
                'message' => 'Order Pekerjaan tidak aktif. Pulihkan Order Pekerjaan terlebih dahulu.'
            ], 422);

        }


        // 05. Pulihkan Invoice

        DB::table('invoice')
            ->where('id', $id)
            ->whereNotNull('deleted_at')
            ->update([
                'deleted_at' => null,
                'updated_at' => now()
            ]);


        // 06. Respons berhasil

        return response()->json([
            'success' => true,
            'message' => 'Invoice berhasil dipulihkan.',
            'nomor_invoice' => $invoice->nomor_invoice
        ]);

    }, 3);
}
    /* =========================================
       PREVIEW INVOICE
    ========================================= */
    public function preview(int $id)
    {
        return view('order.invoice.preview', $this->dataDokumenInvoice($id));
    }
    /*
|--------------------------------------------------------------------------
| UNDUH PDF INVOICE
|--------------------------------------------------------------------------
*/

public function downloadPdf(int $id)
{
    $data = $this->dataDokumenInvoice($id);

    $nomorInvoice = str_replace(
        ['/', '\\'],
        '-',
        $data['invoice']->nomor_invoice
    );

    $namaFile = 'Invoice-' . $nomorInvoice . '.pdf';

    $pdf = Pdf::loadView(
        'order.invoice.pdf',
        $data
    )->setPaper('a4', 'portrait');

    // Render dokumen PDF
    $pdf->render();

    // Nomor halaman otomatis
    $dompdf = $pdf->getDomPDF();
    $canvas = $dompdf->getCanvas();

    $canvas->page_script(function (
        $pageNumber,
        $pageCount,
        $canvas,
        $fontMetrics
    ) {
        $font = $fontMetrics->getFont('Helvetica', 'normal');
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

    private function dataDokumenInvoice(int $id): array
    {
        $invoice = DB::table('invoice')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();

        abort_if(!$invoice, 404, 'Invoice tidak ditemukan.');

        $daftarObjek = DB::table('invoice_objek')
            ->where('invoice_id', $id)
            ->orderBy('urutan')->orderBy('id')->get();

        $kelompokTagihan = DB::table('invoice_kelompok')
            ->where('invoice_id', $id)
            ->orderBy('urutan')->orderBy('id')->get();

        $daftarRincian = DB::table('invoice_rincian as r')
            ->join('invoice_kelompok as k', 'k.id', '=', 'r.invoice_kelompok_id')
            ->where('k.invoice_id', $id)
            ->select('r.*')
            ->orderBy('k.urutan')->orderBy('k.id')
            ->orderBy('r.urutan')->orderBy('r.id')->get();

        $rincianPerKelompok = $daftarRincian->groupBy('invoice_kelompok_id');
        foreach ($kelompokTagihan as $kelompok) {
            $kelompok->rincian = $rincianPerKelompok->get($kelompok->id, collect());
        }

        $daftarRekening = DB::table('invoice_rekening')
            ->where('invoice_id', $id)
            ->orderBy('urutan')->orderBy('id')->get();

        // Profil penerbit kantor, bukan pengguna yang sedang login.
        $profile = DB::table('notary_ppat_profiles')
            ->where('id', 1)
            ->select('id', 'nama_lengkap', 'gelar_depan', 'gelar_belakang',
                'alamat_kantor', 'kantor_rt', 'kantor_rw', 'kantor_kode_pos',
                'telepon_kantor', 'email_kantor', 'kantor_regency_id',
                'notaris_regency_id', 'ppat_regency_id')
            ->first();

        abort_if(!$profile || blank($profile->nama_lengkap) || blank($profile->alamat_kantor),
            422, 'Profil penerbit Invoice belum lengkap.');

        $namaNotaris = trim(implode(' ', array_filter([
            $profile->gelar_depan, $profile->nama_lengkap, $profile->gelar_belakang,
        ])));
        $wilayahKantor = DB::table('regencies')->where('id', $profile->kantor_regency_id)->value('name');
        $wilayahNotaris = DB::table('regencies')->where('id', $profile->notaris_regency_id)->value('name');
        $wilayahPpat = DB::table('regencies')->where('id', $profile->ppat_regency_id)->value('name');

        [$rupiah, $sen] = array_pad(explode('.', (string) $invoice->total_tagihan, 2), 2, '0');
        $sen = (int) str_pad($sen, 2, '0', STR_PAD_RIGHT);
        $terbilangTagihan = ucfirst($this->terbilang((int) $rupiah) . ' rupiah' .
            ($sen ? ' ' . $this->terbilang($sen) . ' sen' : ''));

        return compact('invoice', 'daftarObjek', 'kelompokTagihan', 'daftarRincian',
            'daftarRekening', 'profile', 'namaNotaris', 'wilayahKantor',
            'wilayahNotaris', 'wilayahPpat', 'terbilangTagihan');
    }

    /* =========================================
       SIMPAN INVOICE
    ========================================= */
    public function store(Request $request)
    {
        $data = $this->validasiInputInvoice($request);
        $user = $request->user();
        abort_unless($user, 403);

        $hasil = DB::transaction(function () use ($data, $user) {
            $id = $data['order_pekerjaan_id'];
            $gagal = static function (string $pesan) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'order_pekerjaan_id' => $pesan,
                ]);
            };
            $order = DB::table('order_pekerjaan')->where('id', $id)
                ->whereNull('deleted_at')->lockForUpdate()->first();
            if (!$order) $gagal('Order Pekerjaan tidak ditemukan atau diarsipkan.');
            if (DB::table('invoice')->where('order_pekerjaan_id', $id)->exists()) {
                $gagal('Order Pekerjaan ini sudah memiliki Invoice.');
            }
            if (trim((string) $order->nama_klien) === '') {
                $gagal('Identitas klien pada Order belum lengkap.');
            }
            $objek = DB::table('order_pekerjaan_objek')->where('order_pekerjaan_id', $id)
                ->orderBy('urutan')->lockForUpdate()->get();
            $rincian = DB::table('order_pekerjaan_rincian')->where('order_pekerjaan_id', $id)
                ->orderBy('urutan')->lockForUpdate()->get();
            $pajak = DB::table('order_pekerjaan_pajak')->where('order_pekerjaan_id', $id)
                ->orderBy('id')->lockForUpdate()->get();
            $kelompok = $this->susunKelompokTagihan($objek, $rincian, $pajak)['kelompokTagihan'];
            if (!$kelompok) $gagal('Rincian tagihan kosong.');

            // Hitung dengan integer sen, bukan floating point.
            $sen = static function ($nilai) use ($gagal): int {
                $nilai = (string) $nilai;
                if (!preg_match('/^([0-9]{1,16})(?:\.([0-9]{1,2}))?$/D', $nilai, $m)) {
                    $gagal('Nominal biaya tidak valid.');
                }
                return (int) $m[1] * 100 + (int) str_pad($m[2] ?? '', 2, '0');
            };
            $rupiah = static fn (int $n): string => intdiv($n, 100) . '.' . str_pad((string) ($n % 100), 2, '0', STR_PAD_LEFT);
            $tambah = static function (int $a, int $b) use ($gagal): int {
                if ($b > 999999999999999999 - $a) $gagal('Total biaya melebihi kapasitas database.');
                return $a + $b;
            };
            $subtotal = ['layanan' => 0, 'pph' => 0, 'bphtb' => 0];
            $seen = [];
            foreach ($kelompok as &$grup) {
                $jumlah = 0;
                foreach ($grup['rincian'] as $row) {
                    $key = $row['sumber_tabel'] . ':' . $row['sumber_id'];
                    if (isset($seen[$key])) $gagal('Rincian tagihan ganda.');
                    $seen[$key] = true;
                    $jenis = $row['jenis_rincian'] === 'layanan' ? 'layanan' : strtolower(trim($row['uraian_biaya']));
                    if (!array_key_exists($jenis, $subtotal)) $gagal('Jenis pajak tidak dikenali.');
                    $nilai = $sen($row['jumlah']);
                    $subtotal[$jenis] = $tambah($subtotal[$jenis], $nilai);
                    $jumlah = $tambah($jumlah, $nilai);
                }
                $grup['subtotal'] = $rupiah($jumlah);
            }
            unset($grup);
            $total = $tambah($tambah($subtotal['layanan'], $subtotal['pph']), $subtotal['bphtb']);
            if (count($seen) !== $rincian->count() + $pajak->count() ||
                $subtotal['layanan'] !== $sen($order->subtotal_layanan) ||
                $subtotal['pph'] !== $sen($order->subtotal_pph) ||
                $subtotal['bphtb'] !== $sen($order->subtotal_bphtb) ||
                $total !== $sen($order->total_biaya)) {
                $gagal('Rincian tagihan tidak sesuai dengan total biaya Order.');
            }
            $nomor = $this->buatNomorInvoice($data['tanggal_invoice']);
            $waktu = now();
            $stamp = ['created_at' => $waktu, 'updated_at' => $waktu];
            $invoiceId = DB::table('invoice')->insertGetId([
                'order_pekerjaan_id' => $id,
                'nomor_invoice' => $nomor,
                'tanggal_invoice' => $data['tanggal_invoice'],
                'dibuat_oleh' => $user->name ?? $user->email ?? null,
                'nama_klien' => $order->nama_klien,
                'kontak_klien' => $order->kontak_klien,
                'email_klien' => $order->email_klien,
                'alamat_klien' => $order->alamat_klien,
                'keterangan' => $data['keterangan'] ?? null,
                'subtotal_layanan' => $rupiah($subtotal['layanan']),
                'subtotal_pph' => $rupiah($subtotal['pph']),
                'subtotal_bphtb' => $rupiah($subtotal['bphtb']),
                'total_tagihan' => $rupiah($total),
                'total_dibayar' => '0.00',
                'sisa_tagihan' => $rupiah($total),
                'status' => 'belum_dibayar',
            ] + $stamp);
            $kolom = ['objek_uuid','alas_hak','nomor','pemegang_hak','luas_tanah','luas_bangunan',
                'njop','nilai_transaksi','lokasi','provinsi_id','provinsi_nama','kabupaten_id',
                'kabupaten_nama','kecamatan_id','kecamatan_nama','kelurahan_id','kelurahan_nama','urutan'];
            foreach ($objek as $row) {
                DB::table('invoice_objek')->insert(['invoice_id' => $invoiceId] +
                    array_intersect_key((array) $row, array_flip($kolom)) + $stamp);
            }
            foreach ($kelompok as $i => $grup) {
                $grupId = DB::table('invoice_kelompok')->insertGetId([
                    'invoice_id' => $invoiceId, 'objek_uuid' => $grup['objek_uuid'],
                    'nama_kelompok' => $grup['nama_kelompok'], 'subtotal' => $grup['subtotal'],
                    'urutan' => $i + 1,
                ] + $stamp);
                foreach ($grup['rincian'] as $j => $row) {
                    DB::table('invoice_rincian')->insert([
                        'invoice_kelompok_id' => $grupId, 'urutan' => $j + 1,
                    ] + $row + $stamp);
                }
            }
            foreach ($data['rekening'] as $row) {
                DB::table('invoice_rekening')->insert(['invoice_id' => $invoiceId] + $row + $stamp);
            }
            return ['invoice_id' => $invoiceId, 'nomor_invoice' => $nomor];
        }, 3);

        return response()->json($hasil + [
            'success' => true,
            'message' => 'Invoice berhasil disimpan.',
            'redirect_url' => route('order.invoice', ['tab' => 'invoice']),
        ], 201);
    }

    private function susunKelompokTagihan($daftarObjek, $daftarRincian, $daftarPajak): array
    {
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
        return compact('kelompokTagihan', 'totalTagihan');
    }

    private function validasiInputInvoice(Request $request): array
    {
        $data = $request->validate([
            'order_pekerjaan_id' => ['required', 'integer', 'min:1'],
            'tanggal_invoice' => ['required', 'date_format:Y-m-d'],
            'keterangan' => ['nullable', 'string', 'max:10000'],
            'rekening' => ['required', 'string', 'json'],
        ]);

        $rekening = json_decode($data['rekening']);
        if (!is_array($rekening)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'rekening' => 'Data rekening harus berupa daftar rekening.'
            ]);
        }
        $rekening = json_decode($data['rekening'], true);
        $hasil = \Illuminate\Support\Facades\Validator::make(['rekening' => $rekening], [
            'rekening' => ['present', 'array'],
            'rekening.*' => ['required', 'array'],
            'rekening.*.nama_bank' => ['required', 'string', 'max:100'],
            'rekening.*.nomor_rekening' => ['required', 'string', 'regex:/^[0-9]+$/D', 'max:50'],
            'rekening.*.atas_nama' => ['required', 'string', 'max:255'],
        ])->validate();
        $unik = [];
        $data['rekening'] = [];
        foreach ($hasil['rekening'] as $i => $row) {
            $bank = trim($row['nama_bank']);
            $nama = trim($row['atas_nama']);
            $nomor = $row['nomor_rekening'];
            $key = mb_strtolower($bank) . '|' . $nomor;
            if ($bank === '' || $nama === '' || isset($unik[$key])) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'rekening' => 'Nama bank dan pemilik wajib diisi; rekening tidak boleh ganda.'
                ]);
            }
            $unik[$key] = true;
            $data['rekening'][] = ['nama_bank' => $bank, 'nomor_rekening' => $nomor,
                'atas_nama' => $nama, 'urutan' => $i + 1];
        }
        return $data;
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
        /* =========================================
       FUNGSI PENOMORAN INVOICE OTOMATIS
    ========================================= */

    private function buatNomorInvoice(
        string $tanggalInvoice
    ): string
    {
        // PASTIKAN BERADA DALAM TRANSAKSI DATABASE

        if (DB::transactionLevel() < 1) {

            throw new \LogicException(
                'Penomoran Invoice harus dilakukan dalam transaksi database.'
            );
        }


        // PERIODE BERDASARKAN TANGGAL INVOICE

        $tanggal = \Carbon\Carbon::parse(
            $tanggalInvoice
        );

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


        // SIAPKAN NOMOR URUT PERIODE INVOICE

        DB::table('nomor_urut_invoice')->insertOrIgnore([

            'tahun' => $tahun,

            'bulan' => $bulan,

            'nomor_terakhir' => 0,

            'created_at' => now(),

            'updated_at' => now(),

        ]);


        // KUNCI NOMOR URUT DALAM TRANSAKSI

        $nomorUrut = DB::table('nomor_urut_invoice')

            ->where('tahun', $tahun)

            ->where('bulan', $bulan)

            ->lockForUpdate()

            ->first();


        // NOMOR INVOICE BERIKUTNYA

        $nomorBerikutnya =
            (int) $nomorUrut->nomor_terakhir + 1;


        // PERBARUI NOMOR URUT INVOICE

        DB::table('nomor_urut_invoice')

            ->where('tahun', $tahun)

            ->where('bulan', $bulan)

            ->update([

                'nomor_terakhir' => $nomorBerikutnya,

                'updated_at' => now(),

            ]);


        // FORMAT NOMOR INVOICE

        return sprintf(

            '%03d/INV/%s/%04d',

            $nomorBerikutnya,

            $bulanRomawi[$bulan],

            $tahun

        );
    }
}
