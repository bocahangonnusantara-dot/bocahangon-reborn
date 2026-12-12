<?php
namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;
use InvalidArgumentException;
use LogicException;

final class LaporanBulananPdfService
{
    public function __construct(private readonly array $reports) {}

    public function definition(string $key): array
    {
        if (!isset($this->reports[$key])) {
            throw new InvalidArgumentException('Unknown report');
        }
        return $this->reports[$key];
    }

    public function period(?string $bulan, ?string $tahun): array
    {
        if ($bulan !== null && $bulan !== '' && !preg_match('/\A(?:[1-9]|1[0-2])\z/', $bulan)) {
            throw new InvalidArgumentException('Invalid month');
        }
        if ($tahun !== null && $tahun !== '' && (!preg_match('/\A[0-9]{4}\z/', $tahun) || (int)$tahun < 2000 || (int)$tahun > (int)date('Y'))) {
            throw new InvalidArgumentException('Invalid year');
        }
        return ['bulan' => $bulan === null || $bulan === '' ? null : (int)$bulan,
                'tahun' => $tahun === null || $tahun === '' ? null : (int)$tahun];
    }

    public function renderReport(string $key, ?string $bulan, ?string $tahun): string
    {
        $this->definition($key);
        $this->period($bulan, $tahun);
        throw new LogicException('Report issuance disabled until data and tenant integration');
    }

    public function diagnostic(string $orientation): string
    {
        if (!in_array($orientation, ['portrait', 'landscape'], true)) {
            throw new InvalidArgumentException('Invalid orientation');
        }
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isPhpEnabled', false);
        $options->set('isJavascriptEnabled', false);
        $pdf = new Dompdf($options);
        $pdf->loadHtml('<html><body><h1>eNotarius - DIAGNOSTIC ONLY</h1><table border="1"><tr><th>Test</th></tr><tr><td>PDF runtime</td></tr></table></body></html>');
        $pdf->setPaper('a4', $orientation);
        $pdf->render();
        return $pdf->output();
    }
}