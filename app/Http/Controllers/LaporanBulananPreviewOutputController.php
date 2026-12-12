<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Services\LaporanBulananPdfService;
use Dompdf\Dompdf;
use Dompdf\Options;
final class LaporanBulananPreviewOutputController extends Controller
{
    public function __invoke(Request $request, string $book, string $mode)
    {
        abort_unless(in_array($book, ['buku-daftar-akta','buku-daftar-cv','buku-daftar-pt','buku-daftar-yayasan','buku-daftar-legalisasi','buku-daftar-warmeking','buku-daftar-protes','copi-collantionne','klapper-buku-daftar-akta-notaris','klapper-legalisasi','akta-notaris','wasiat','buku-daftar-keterangan-waris','buku-daftar-akta-ppat','akta-ppat'], true) && in_array($mode, ['pdf','cetak'], true), 404);
        $service = new LaporanBulananPdfService(config('laporan-bulanan.reports'));
        $definition = $service->definition(match ($book) { 'buku-daftar-akta-ppat' => 'ppat.buku-daftar-akta', 'akta-ppat' => 'ppat.akta-ppat', default => 'notaris.'.$book });
        $month = $request->query('bulan'); $year = $request->query('tahun');
        abort_if(($month !== null && !is_string($month)) || ($year !== null && !is_string($year)), 422);
        try { $period = $service->period($month, $year); } catch (\InvalidArgumentException $e) { abort(422, 'Periode tidak valid'); }
        $months = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        $yearLabel = $period['tahun'] ?? 'Semua tahun';
        $periodLabel = ($months[$period['bulan']] ?? 'Semua bulan').' / '.$yearLabel;
        $orientation = in_array($book, ['buku-daftar-akta-ppat','akta-ppat'], true) ? 'landscape' : ($definition['orientation'] ?? 'landscape');
        $paper = in_array($book, ['wasiat','buku-daftar-akta-ppat','akta-ppat'], true) ? 'a3' : $definition['paper'];
        $monthLabel = $months[$period['bulan']] ?? 'Semua bulan';
        $m1204Identity = in_array($book, ['buku-daftar-cv','buku-daftar-pt','buku-daftar-yayasan','buku-daftar-legalisasi','buku-daftar-warmeking','buku-daftar-protes','akta-notaris','buku-daftar-akta-ppat','akta-ppat'], true)
            ? app(\App\Services\LaporanBulananIdentityService::class)->resolve() : [];
        $html = view('pages.laporan-bulanan.preview-output', compact('book','mode','periodLabel','yearLabel','orientation','paper','monthLabel','m1204Identity'))->render();
        $headers = ['Cache-Control'=>'private, no-store','X-Content-Type-Options'=>'nosniff'];
        if ($mode === 'cetak') return response($html, 200, $headers);
        $options = new Options();
        $options->set('isRemoteEnabled', false); $options->set('isPhpEnabled', false); $options->set('isJavascriptEnabled', false);
        $pdf = new Dompdf($options); $pdf->loadHtml($html, 'UTF-8');
        $pdf->setPaper($paper, $orientation); $pdf->render();
        return response($pdf->output(), 200, $headers + ['Content-Type'=>'application/pdf','Content-Disposition'=>'inline; filename="pratinjau-'.$book.'.pdf"']);
    }
}
