<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class KbliController extends Controller
{
    private const CATEGORIES = [
        'A' => 'Pertanian, Kehutanan, dan Perikanan',
        'B' => 'Pertambangan dan Penggalian',
        'C' => 'Industri',
        'D' => 'Penyediaan Listrik, Gas, Uap/Air Panas, dan Udara Dingin',
        'E' => 'Penyediaan Air; Pengelolaan Air Limbah, Penanganan Limbah, dan Remediasi',
        'F' => 'Konstruksi',
        'G' => 'Perdagangan Besar dan Eceran; Reparasi dan Perawatan Mobil dan Sepeda Motor',
        'H' => 'Transportasi dan Pergudangan',
        'I' => 'Aktivitas Penyediaan Akomodasi dan Makan Minum',
        'J' => 'Aktivitas Penerbitan, Penyiaran, serta Produksi dan Distribusi Konten',
        'K' => 'Aktivitas Telekomunikasi, Pemrograman Komputer, Konsultansi, Infrastruktur Komputasi, dan Jasa Informasi Lainnya',
        'L' => 'Aktivitas Keuangan dan Asuransi',
        'M' => 'Aktivitas Real Estat',
        'N' => 'Aktivitas Profesional, Ilmiah, dan Teknis',
        'O' => 'Aktivitas Administratif dan Penunjang Usaha',
        'P' => 'Administrasi Pemerintahan dan Pertahanan, serta Jaminan Sosial Wajib',
        'Q' => 'Pendidikan',
        'R' => 'Aktivitas Kesehatan Manusia dan Aktivitas Sosial',
        'S' => 'Kesenian, Olahraga, dan Rekreasi',
        'T' => 'Aktivitas Jasa Lainnya',
        'U' => 'Aktivitas Rumah Tangga sebagai Pemberi Kerja; Aktivitas Produksi Barang dan Jasa oleh Rumah Tangga untuk Keperluan Sendiri',
        'V' => 'Aktivitas Badan Internasional dan Badan Ekstra Internasional Lainnya',
    ];

    public function index(Request $request)
    {
        $decoded = File::exists(public_path('data/kbli-2025.json'))
            ? json_decode(File::get(public_path('data/kbli-2025.json')), true)
            : [];
        $records = collect(is_array($decoded) ? $decoded : [])
            ->filter(fn ($record) => is_array($record))
            ->sortBy(fn ($record) => (string) ($record['code'] ?? ''))
            ->values();
        $categorySequences = [];
        $records = $records
            ->map(function ($record) use (&$categorySequences) {
                $categoryKey = strtoupper((string) ($record['category'] ?? ''));
                $categorySequences[$categoryKey] = ($categorySequences[$categoryKey] ?? 0) + 1;
                $record['sequence'] = $categorySequences[$categoryKey];

                return $record;
            })
            ->values();

        $category = strtoupper(mb_substr(trim((string) $request->query('kategori')), 0, 1));
        if (! array_key_exists($category, self::CATEGORIES)) {
            $category = '';
        }

        $code = preg_replace('/\D+/', '', (string) $request->query('kode', ''));
        $query = trim((string) $request->query('q', ''));
        $selected = $code === '' ? null : $records->first(
            fn ($record) => (string) ($record['code'] ?? '') === $code
        );

        $categoryRecords = $records
            ->filter(fn ($record) => $category === '' || strtoupper((string) ($record['category'] ?? '')) === $category)
            ->sortBy(fn ($record) => (string) ($record['code'] ?? ''))
            ->values();

        $filtered = $categoryRecords
            ->filter(function ($record) use ($query) {
                if ($query === '') {
                    return true;
                }

                $searchable = implode(' ', array_map(
                    'strval',
                    array_intersect_key($record, array_flip(['sequence', 'code', 'title', 'description', 'scope', 'exclusions']))
                ));

                return mb_stripos($searchable, $query) !== false;
            })
            ->values();

        $categoryCounts = array_fill_keys(array_keys(self::CATEGORIES), 0);
        foreach ($records as $record) {
            $letter = strtoupper((string) ($record['category'] ?? ''));
            if (isset($categoryCounts[$letter])) {
                $categoryCounts[$letter]++;
            }
        }

        return view('pages.kbli.index', [
            'categories' => self::CATEGORIES,
            'category' => $category,
            'categoryCounts' => $categoryCounts,
            'categoryRecords' => $categoryRecords,
            'filtered' => $filtered,
            'query' => $query,
            'recordCount' => $records->count(),
            'selected' => $selected,
        ]);
    }
}
