<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\SerahTerima;
use App\Models\SerahTerimaDokumen;

use App\Models\TandaTerima;
use App\Models\TandaTerimaDokumen;
use App\Models\MasterDokumen;
use App\Models\OrderPekerjaan;
use App\Models\SerahTerimaRiwayat;
use App\Models\NomorUrutSerahTerima;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class SerahTerimaController extends Controller
{
    public function index(Request $request)
{
    /* =========================================
       FILTER DASHBOARD
    ========================================= */

    $bulanSekarang = now()->month;
    $tahunSekarang = now()->year;

    $daftarBulan = [
        'semua' => 'Semua Bulan',
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $bulan = $request->query(
        'bulan',
        (string) $bulanSekarang
    );

    $tahun = $request->query(
        'tahun',
        (string) $tahunSekarang
    );

    $pencarian = $request->query('cari', '');

    /* =========================================
       VALIDASI FILTER
    ========================================= */

    if (
        !is_string($bulan) ||
        !array_key_exists($bulan, $daftarBulan)
    ) {
        $bulan = (string) $bulanSekarang;
    }

    if (
        !is_string($tahun) ||
        (
            $tahun !== 'semua' &&
            !preg_match('/^[0-9]{4}$/D', $tahun)
        )
    ) {
        $tahun = (string) $tahunSekarang;
    }

    $pencarian = is_string($pencarian)
        ? mb_substr(trim($pencarian), 0, 150)
        : '';

    /* =========================================
       DAFTAR TAHUN
    ========================================= */

    $daftarTahun = SerahTerima::query()
        ->selectRaw(
            'YEAR(tanggal_serah_terima) as tahun'
        )
        ->distinct()
        ->pluck('tahun')
        ->push($tahunSekarang)
        ->unique()
        ->sortDesc()
        ->values();

    $daftarTahun->prepend('semua');

    if (!$daftarTahun->contains($tahun)) {
        $tahun = (string) $tahunSekarang;
    }

    /* =========================================
       STATISTIK DASHBOARD
    ========================================= */

    $totalSerahTerima = SerahTerima::query()->count();

    $dokumenAktif = SerahTerimaDokumen::query()
        ->whereHas('serahTerima', function ($query) {
            $query->whereNull('serah_terima.deleted_at');
        });

    $totalDokumenDiserahkan = (clone $dokumenAktif)->count();
    $totalDokumenDikembalikan = (clone $dokumenAktif)
        ->where('sumber_dokumen', 'tanda_terima')->count();
    $totalDokumenHasilPekerjaan = (clone $dokumenAktif)
        ->where('sumber_dokumen', 'hasil_pekerjaan')->count();

    /* =========================================
   QUERY DAFTAR SERAH TERIMA
========================================= */

$querySerahTerima = SerahTerima::query()
    ->with([
        'orderPekerjaan:id,nomor_order',
        'dokumen'
    ])
    ->withCount('dokumen');

    /* =========================================
       FILTER BULAN
    ========================================= */

    if ($bulan !== 'semua') {
        $querySerahTerima->whereMonth(
            'tanggal_serah_terima',
            (int) $bulan
        );
    }

    /* =========================================
       FILTER TAHUN
    ========================================= */

    if ($tahun !== 'semua') {
        $querySerahTerima->whereYear(
            'tanggal_serah_terima',
            (int) $tahun
        );
    }

    /* =========================================
       PENCARIAN
    ========================================= */

    if ($pencarian !== '') {

        $kataKunci = '%' . $pencarian . '%';

        $querySerahTerima->where(
            function ($query) use ($kataKunci) {

                $query->where(
                    'nomor_serah_terima',
                    'like',
                    $kataKunci
                )

                ->orWhere(
                    'nama_klien',
                    'like',
                    $kataKunci
                )

                ->orWhereHas(
                    'orderPekerjaan',
                    function ($queryOrder) use ($kataKunci) {

                        $queryOrder->where(
                            'nomor_order',
                            'like',
                            $kataKunci
                        );
                    }
                );
            }
        );
    }

    /* =========================================
       URUTAN DAN PAGINATION
    ========================================= */

    $daftarSerahTerima = $querySerahTerima
        ->orderByDesc('tanggal_serah_terima')
        ->orderByDesc('id')
        ->paginate(15)
        ->appends([
            'bulan' => $bulan,
            'tahun' => $tahun,
            'cari' => $pencarian,
        ]);
/* =========================================
   VERSI DATA SERAH TERIMA
========================================= */

$versiDataSerahTerima = [];

foreach ($daftarSerahTerima as $serahTerima) {

    /*
     * Ambil atribut asli Serah Terima.
     */

    $atributSerahTerima =
        $serahTerima->getAttributes();


    /*
     * Keluarkan atribut tambahan
     * yang berasal dari withCount().
     */

    unset(
        $atributSerahTerima['dokumen_count']
    );


    /*
     * Bentuk snapshot rincian dokumen aktif.
     */

    $atributDokumen = $serahTerima->dokumen
        ->map(function ($dokumen) {

            return $dokumen->getAttributes();

        })
        ->values()
        ->all();


    /*
     * Bentuk versi data SHA-256
     * dengan struktur yang sama
     * untuk digunakan saat method destroy() diimplementasikan.
     */

    $versiDataSerahTerima[$serahTerima->id] = hash(

        'sha256',

        json_encode(

            [
                'serah_terima' => $atributSerahTerima,

                'dokumen' => $atributDokumen,
            ],

            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_THROW_ON_ERROR

        )

    );

}
    /* =========================================
   TAMPILKAN DASHBOARD
========================================= */

return view('order.serah-terima.index', compact(
    'totalSerahTerima',
    'totalDokumenDiserahkan',
    'totalDokumenDikembalikan',
    'totalDokumenHasilPekerjaan',
    'daftarSerahTerima',
    'daftarBulan',
    'daftarTahun',
    'bulan',
    'tahun',
    'pencarian',
    'versiDataSerahTerima'
));
}



    public function create(Request $request)
    {
        abort_unless($request->user(), 403);
        $tanggalSerahTerima = now()->toDateString();
        $requestId = (string) Str::uuid();
        $diserahkanOleh = $request->user()->name;
        $daftarOrder = OrderPekerjaan::query()->orderByDesc('tanggal_order')->orderByDesc('id')->get();
        $daftarJenisKlien = ['perorangan'=>'Perorangan','badan_hukum'=>'Badan Hukum'];
        $daftarJenisDokumen = ['asli'=>'Asli','fotokopi'=>'Fotokopi','legalisir'=>'Legalisir','salinan'=>'Salinan','lainnya'=>'Lainnya'];
        $daftarSatuanDokumen = ['lembar'=>'Lembar','berkas'=>'Berkas','buah'=>'Buah'];
        $daftarDokumenTandaTerima = DB::table('tanda_terima_dokumen as d')
            ->join('tanda_terima as t','t.id','=','d.tanda_terima_id')
            ->whereNull('d.deleted_at')->whereNull('t.deleted_at')
            ->select('d.id','d.master_dokumen_id','d.nama_dokumen','d.nomor_dokumen','d.atas_nama','d.jenis_dokumen','d.jumlah','d.satuan','t.nomor_tanda_terima','t.tanggal_tanda_terima','t.order_pekerjaan_id','t.jenis_klien','t.klien_id','t.nama_klien','t.kontak_klien','t.alamat_klien')
            ->selectSub(DB::table('serah_terima_dokumen as s')->join('serah_terima as h','h.id','=','s.serah_terima_id')->whereNull('s.deleted_at')->whereNull('h.deleted_at')->whereColumn('s.tanda_terima_dokumen_id','d.id')->selectRaw('COALESCE(SUM(s.jumlah),0)'), 'jumlah_diserahkan')
            ->orderByDesc('t.id')->orderBy('d.id')->get()->map(function ($d) {
                $d->sisa = max(0, (int)$d->jumlah - (int)$d->jumlah_diserahkan);
                return $d;
            })->filter(fn($d) => $d->sisa > 0)->values();
        return view('order.serah-terima.create', compact('tanggalSerahTerima','requestId','diserahkanOleh','daftarOrder','daftarJenisKlien','daftarJenisDokumen','daftarSatuanDokumen','daftarDokumenTandaTerima'));
    }

    public function store(Request $request)
    {
        $user = $request->user();
        abort_unless($user, 403);
        if (is_string($request->input('dokumen'))) {
            $request->merge(['dokumen'=>json_decode($request->input('dokumen'), true)]);
        }
        $data = $request->validate([
            'request_id'=>'required|uuid',
            'tanggal_serah_terima'=>'required|date_format:Y-m-d|before_or_equal:today',
            'sumber_penyerahan'=>'required|in:dengan_order,tanpa_order',
            'sumber_klien'=>'required|in:order,terdaftar,manual',
            'order_pekerjaan_id'=>'nullable|required_if:sumber_klien,order|integer|min:1',
            'jenis_klien'=>'nullable|required_if:sumber_klien,terdaftar,manual|in:perorangan,badan_hukum',
            'klien_id'=>'nullable|required_if:sumber_klien,terdaftar|integer|min:1',
            'nama_klien'=>'nullable|required_if:sumber_klien,manual|string|max:255',
            'kontak_klien'=>'nullable|string|max:255',
            'alamat_klien'=>'nullable|string|max:5000',
            'diserahkan_oleh'=>'required|string|max:255',
            'diterima_oleh'=>'required|string|max:255',
            'keterangan'=>'nullable|string|max:10000',
            'dokumen'=>'required|array|min:1|max:500',
            'dokumen.*'=>'required|array',
            'dokumen.*.sumber_dokumen'=>'required|in:tanda_terima,hasil_pekerjaan',
            'dokumen.*.tanda_terima_dokumen_id'=>'nullable|integer|min:1',
            'dokumen.*.master_dokumen_id'=>'nullable|integer|min:1',
            'dokumen.*.nomor_dokumen'=>'nullable|string|max:255',
            'dokumen.*.atas_nama'=>'nullable|string|max:255',
            'dokumen.*.jenis_dokumen'=>'nullable|in:asli,fotokopi,legalisir,salinan,lainnya',
            'dokumen.*.jumlah'=>'required|integer|min:1|max:999999',
            'dokumen.*.satuan'=>'nullable|in:lembar,berkas,buah',
            'dokumen.*.keterangan'=>'nullable|string|max:5000',
        ]);
        $gagal = static function ($field, $message) { throw ValidationException::withMessages([$field=>$message]); };
        $order = $data['sumber_klien'] === 'order';
        if ($order !== ($data['sumber_penyerahan'] === 'dengan_order') || (!$order && !empty($data['order_pekerjaan_id'])) || ($data['sumber_klien'] !== 'terdaftar' && !empty($data['klien_id']))) {
            $gagal('sumber_klien','Sumber klien dan Order tidak sesuai.');
        }
        $rows = [];
        foreach (array_values($data['dokumen']) as $i=>$d) {
            $asal = $d['sumber_dokumen'] === 'tanda_terima';
            if ($asal && empty($d['tanda_terima_dokumen_id'])) $gagal("dokumen.$i",'Pilih dokumen Tanda Terima.');
            if (!$asal && (!empty($d['tanda_terima_dokumen_id']) || empty($d['master_dokumen_id']) || empty($d['jenis_dokumen']) || empty($d['satuan']))) $gagal("dokumen.$i",'Rincian hasil pekerjaan tidak lengkap atau sumber tidak sesuai.');
            $rows[] = [
                'sumber_dokumen'=>$d['sumber_dokumen'],
                'tanda_terima_dokumen_id'=>$asal ? (int)$d['tanda_terima_dokumen_id'] : null,
                'master_dokumen_id'=>$asal ? null : (int)$d['master_dokumen_id'],
                'nomor_dokumen'=>$this->normalisasiTeksSerahTerima($d['nomor_dokumen'] ?? null),
                'atas_nama'=>$this->normalisasiTeksSerahTerima($d['atas_nama'] ?? null),
                'jenis_dokumen'=>$asal ? null : $d['jenis_dokumen'],
                'jumlah'=>(int)$d['jumlah'], 'satuan'=>$asal ? null : $d['satuan'],
                'keterangan'=>$this->normalisasiTeksSerahTerima($d['keterangan'] ?? null), 'urutan'=>$i+1,
            ];
        }
        $fingerprint = $this->buatFingerprintSerahTerima($data,$rows);
        $requestId = strtolower($data['request_id']);
        $hasil = DB::transaction(function () use ($user,$data,$rows,$fingerprint,$requestId,$gagal) {
            $pengguna = DB::table('users')->where('id',$user->id)->lockForUpdate()->first();
            abort_unless($pengguna,403);
            $lama = SerahTerima::withTrashed()->where('request_id',$requestId)->lockForUpdate()->first();
            if ($lama) {
                $audit = SerahTerimaRiwayat::where('serah_terima_id',$lama->id)->where('jenis_aktivitas','buat')->orderBy('id')->first();
                $awal = $audit?->data_sesudah['request_fingerprint'] ?? null;
                if ($lama->trashed() || (int)$lama->user_id !== (int)$user->id || !is_string($awal) || !hash_equals($awal,$fingerprint)) $gagal('request_id','Permintaan sudah digunakan atau tidak dapat diverifikasi.');
                return [$lama,true];
            }
            // Kunci header TT sebelum rincian, sama seperti update/destroy TT.
            $ids = collect($rows)->pluck('tanda_terima_dokumen_id')->filter()->unique()->sort()->values();
            $headerIds = TandaTerimaDokumen::whereIn('id',$ids)->pluck('tanda_terima_id')->unique()->sort()->values();
            $headers = TandaTerima::whereIn('id',$headerIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $docs = TandaTerimaDokumen::whereIn('id',$ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $identitas = $this->ambilIdentitasKlienSerahTerima($data);
            $master = MasterDokumen::whereIn('id',collect($rows)->pluck('master_dokumen_id')->filter()->unique())->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $terpakai = [];
            $snapshot = [];
            foreach ($rows as $i=>$row) {
                if ($row['sumber_dokumen'] === 'tanda_terima') {
                    $d = $docs->get($row['tanda_terima_dokumen_id']);
                    $t = $d ? $headers->get($d->tanda_terima_id) : null;
                    if (!$t || !$d) $gagal("dokumen.$i",'Dokumen penerimaan tidak aktif.');
                    if ($t->tanggal_tanda_terima->toDateString() > $data['tanggal_serah_terima']) $gagal("dokumen.$i",'Tanggal penyerahan mendahului penerimaan.');
                    if ($t->order_pekerjaan_id && (int)$t->order_pekerjaan_id !== (int)$identitas['order_pekerjaan_id']) $gagal("dokumen.$i",'Order dokumen tidak sesuai.');
                    if ($t->klien_id || $identitas['klien_id']) {
                        $cocok = $t->klien_id && $identitas['klien_id'] && (int)$t->klien_id === (int)$identitas['klien_id'] && $t->jenis_klien === $identitas['jenis_klien'];
                    } else {
                        $cocok = $t->jenis_klien === $identitas['jenis_klien'] && mb_strtolower(trim($t->nama_klien)) === mb_strtolower(trim($identitas['nama_klien'])) && trim((string)$t->kontak_klien) === trim((string)$identitas['kontak_klien']) && trim((string)$t->alamat_klien) === trim((string)$identitas['alamat_klien']);
                    }
                    if (!$cocok) $gagal("dokumen.$i",'Identitas klien dokumen tidak sesuai.');
                    if (!isset($terpakai[$d->id])) {
                        // Locking read: jangan gunakan snapshot SUM lama dari transaksi.
                        $terpakai[$d->id] = DB::table('serah_terima_dokumen as s')->join('serah_terima as h','h.id','=','s.serah_terima_id')->where('s.tanda_terima_dokumen_id',$d->id)->whereNull('s.deleted_at')->whereNull('h.deleted_at')->lockForUpdate()->get(['s.jumlah'])->sum('jumlah');
                    }
                    $terpakai[$d->id] += $row['jumlah'];
                    if ($terpakai[$d->id] > $d->jumlah) $gagal("dokumen.$i.jumlah",'Jumlah penyerahan melebihi sisa dokumen.');
                    foreach (['master_dokumen_id','nama_dokumen','nomor_dokumen','atas_nama','jenis_dokumen','satuan'] as $field) $row[$field] = $d->$field;
                } else {
                    $m = $master->get($row['master_dokumen_id']);
                    if (!$m) $gagal("dokumen.$i",'Master Dokumen tidak ditemukan.');
                    $row['nama_dokumen'] = $m->nama_dokumen;
                }
                $snapshot[] = $row;
            }
            $tanggal = Carbon::createFromFormat('!Y-m-d',$data['tanggal_serah_terima']);
            $st = SerahTerima::create(array_merge($identitas,[
                'request_id'=>$requestId,'nomor_serah_terima'=>$this->buatNomorSerahTerima((int)$tanggal->year,(int)$tanggal->month),
                'tanggal_serah_terima'=>$tanggal->toDateString(),'diserahkan_oleh'=>trim($data['diserahkan_oleh']), 'diterima_oleh'=>trim($data['diterima_oleh']), 'keterangan'=>$this->normalisasiTeksSerahTerima($data['keterangan'] ?? null),'user_id'=>$user->id,
            ]));
            $st->dokumen()->createMany($snapshot);
            $st->load('dokumen');
            SerahTerimaRiwayat::create(['serah_terima_id'=>$st->id,'jenis_aktivitas'=>'buat','data_sesudah'=>['request_fingerprint'=>$fingerprint,'serah_terima'=>$st->getAttributes(),'dokumen'=>$st->dokumen->map(fn($d)=>$d->getAttributes())->values()->all()],'user_id'=>$user->id,'nama_pengguna'=>$pengguna->name,'created_at'=>now()]);
            return [$st,false];
        },5);
        [$st,$duplikat] = $hasil;
        return response()->json(['success'=>true,'message'=>$duplikat?'Serah Terima sudah tersimpan sebelumnya.':'Serah Terima berhasil disimpan.','duplikat'=>$duplikat,'data'=>['id'=>$st->id,'nomor_serah_terima'=>$st->nomor_serah_terima],'redirect'=>route('order.serah-terima')],$duplikat?200:201);
    }

    private function rincianRiwayatSerahTerima($riwayat): ?array
    {
        $utama = ['order_pekerjaan_id'=>'ID Order', 'tanggal_serah_terima'=>'Tanggal Serah Terima', 'sumber_klien'=>'Sumber Klien', 'jenis_klien'=>'Jenis Klien', 'klien_id'=>'ID Klien', 'nama_klien'=>'Nama Klien', 'kontak_klien'=>'Kontak Klien', 'alamat_klien'=>'Alamat Klien', 'diserahkan_oleh'=>'Diserahkan Oleh', 'diterima_oleh'=>'Diterima Oleh', 'keterangan'=>'Keterangan Serah Terima'];
        $dok = ['sumber_dokumen'=>'Sumber Dokumen', 'tanda_terima_dokumen_id'=>'ID Rincian Tanda Terima', 'master_dokumen_id'=>'ID Master Dokumen', 'nama_dokumen'=>'Nama Dokumen', 'nomor_dokumen'=>'Nomor Dokumen', 'atas_nama'=>'Atas Nama', 'jenis_dokumen'=>'Jenis Dokumen', 'jumlah'=>'Jumlah', 'satuan'=>'Satuan', 'keterangan'=>'Keterangan Dokumen', 'urutan'=>'Urutan'];
        $normal = static function ($value, $key) {
            if ($value === null || trim((string)$value) === '') return null;
            if (in_array($key, ['order_pekerjaan_id','klien_id','tanda_terima_dokumen_id','master_dokumen_id','jumlah','urutan'], true)) return (int)$value;
            if ($key === 'tanggal_serah_terima') return substr((string)$value, 0, 10);
            return trim((string)$value);
        };
        $valid = static function ($row, $fields) {
            if (!is_array($row)) return false;
            foreach ($fields as $key => $label) {
                if (!array_key_exists($key, $row) || ($row[$key] !== null && !is_scalar($row[$key]))) return false;
            }
            return true;
        };
        $index = static function ($rows) use ($valid, $dok) {
            if (!is_array($rows)) return null;
            $result = [];
            foreach ($rows as $row) {
                if (!$valid($row, $dok) || !isset($row['id']) || !is_scalar($row['id']) || !ctype_digit((string)$row['id']) || (int)$row['id'] < 1 || isset($result[(int)$row['id']])) return null;
                $result[(int)$row['id']] = $row;
            }
            return $result;
        };
        $a = $riwayat->data_sebelum;
        $b = $riwayat->data_sesudah;
        if (!is_array($a) || !is_array($b) || !$valid($a['serah_terima'] ?? null, $utama) || !$valid($b['serah_terima'] ?? null, $utama)) return null;
        $old = $index($a['dokumen'] ?? null);
        $new = $index($b['dokumen'] ?? null);
        if ($old === null || $new === null) return null;
        $diff = static function ($a, $b, $fields, $all = false) use ($normal) {
            $result = [];
            foreach ($fields as $key => $label) {
                $x = $normal($a[$key] ?? null, $key);
                $y = $normal($b[$key] ?? null, $key);
                if ($all || $x !== $y) $result[] = ['label'=>$label,'sebelum'=>$x,'sesudah'=>$y];
            }
            return $result;
        };
        $result = ['utama'=>$diff($a['serah_terima'], $b['serah_terima'], $utama), 'diubah'=>[], 'ditambah'=>[], 'dihapus'=>[]];
        foreach ($new as $id => $row) {
            $changes = $diff($old[$id] ?? [], $row, $dok, !isset($old[$id]));
            if ($changes) $result[isset($old[$id]) ? 'diubah' : 'ditambah'][] = ['id'=>$id,'nama'=>$row['nama_dokumen'],'perubahan'=>$changes];
        }
        foreach ($old as $id => $row) {
            if (!isset($new[$id])) $result['dihapus'][] = ['id'=>$id,'nama'=>$row['nama_dokumen'],'perubahan'=>$diff($row, [], $dok, true)];
        }
        return $result;
    }

    public function show(int $serahTerimaId)
    {
        abort_unless(request()->user(), 403);

        $serahTerima = SerahTerima::query()->with([
            'orderPekerjaan:id,nomor_order',
            'dokumen.tandaTerimaDokumen.tandaTerima',
            'pengguna:id,name',
            'riwayat',
        ])->findOrFail($serahTerimaId);

        $totalItemDokumen = $serahTerima->dokumen->count();
        $labelSumberKlien = match ($serahTerima->sumber_klien) {
            'order' => 'Order Pekerjaan',
            'terdaftar' => 'Klien Terdaftar',
            'manual' => 'Klien Baru / Input Manual',
            default => '—',
        };
        $labelJenisKlien = match ($serahTerima->jenis_klien) {
            'perorangan' => 'Perorangan',
            'badan_hukum' => 'Badan Hukum',
            default => '—',
        };

        $rincianRiwayat = [];
        foreach ($serahTerima->riwayat as $riwayat) {
            if ($riwayat->jenis_aktivitas === 'edit') $rincianRiwayat[$riwayat->id] = $this->rincianRiwayatSerahTerima($riwayat);
        }

        return view('order.serah-terima.show', compact(
            'serahTerima', 'totalItemDokumen',
            'labelSumberKlien', 'labelJenisKlien', 'rincianRiwayat'
        ));
    }

    public function edit(int $serahTerimaId)
    {
        abort_unless(request()->user(), 403);
        $serahTerima = SerahTerima::with('dokumen')->findOrFail($serahTerimaId);
        $dataAwal = $serahTerima->getAttributes();
        $dataAwal['dokumen'] = $serahTerima->dokumen->map(fn($d) => $d->getAttributes())->values()->all();
        $versiData = hash('sha256', json_encode(['serah_terima'=>$serahTerima->getAttributes(),'dokumen'=>$dataAwal['dokumen']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
        $dataAwal['sumber_penyerahan'] = $serahTerima->order_pekerjaan_id ? 'dengan_order' : 'tanpa_order';
        $dataAwal['tanggal_serah_terima'] = $serahTerima->tanggal_serah_terima->toDateString();
        $tanggalMinimum = $serahTerima->tanggal_serah_terima->copy()->startOfMonth()->toDateString();
        $tanggalMaksimum = min(now()->toDateString(), $serahTerima->tanggal_serah_terima->copy()->endOfMonth()->toDateString());
        $tanggalSerahTerima = $dataAwal['tanggal_serah_terima'];
        
        $diserahkanOleh = $serahTerima->diserahkan_oleh;
        $daftarOrder = OrderPekerjaan::query()->orderByDesc('tanggal_order')->orderByDesc('id')->get();
        $daftarJenisKlien = ['perorangan'=>'Perorangan','badan_hukum'=>'Badan Hukum'];
        $daftarJenisDokumen = ['asli'=>'Asli','fotokopi'=>'Fotokopi','legalisir'=>'Legalisir','salinan'=>'Salinan','lainnya'=>'Lainnya'];
        $daftarSatuanDokumen = ['lembar'=>'Lembar','berkas'=>'Berkas','buah'=>'Buah'];
        $daftarDokumenTandaTerima = DB::table('tanda_terima_dokumen as d')
            ->join('tanda_terima as t','t.id','=','d.tanda_terima_id')
            ->whereNull('d.deleted_at')->whereNull('t.deleted_at')
            ->select('d.id','d.master_dokumen_id','d.nama_dokumen','d.nomor_dokumen','d.atas_nama','d.jenis_dokumen','d.jumlah','d.satuan','t.nomor_tanda_terima','t.tanggal_tanda_terima','t.order_pekerjaan_id','t.jenis_klien','t.klien_id','t.nama_klien','t.kontak_klien','t.alamat_klien')
            ->selectSub(DB::table('serah_terima_dokumen as s')->join('serah_terima as h','h.id','=','s.serah_terima_id')->whereNull('s.deleted_at')->whereNull('h.deleted_at')->where('s.serah_terima_id','!=',$serahTerimaId)->whereColumn('s.tanda_terima_dokumen_id','d.id')->selectRaw('COALESCE(SUM(s.jumlah),0)'), 'jumlah_diserahkan')
            ->orderByDesc('t.id')->orderBy('d.id')->get()->map(function ($d) {
                $d->sisa = max(0, (int)$d->jumlah - (int)$d->jumlah_diserahkan);
                return $d;
            })->filter(fn($d) => $d->sisa > 0)->values();
        return view('order.serah-terima.edit', compact('tanggalSerahTerima','serahTerima','dataAwal','versiData','tanggalMinimum','tanggalMaksimum','diserahkanOleh','daftarOrder','daftarJenisKlien','daftarJenisDokumen','daftarSatuanDokumen','daftarDokumenTandaTerima'));
    }

    public function update(Request $request, int $serahTerimaId)
    {
        $user = $request->user();
        abort_unless($user, 403);
        if (is_string($request->input('dokumen'))) {
            $request->merge(['dokumen'=>json_decode($request->input('dokumen'), true)]);
        }
        $data = $request->validate([
            'versi_data'=>'required|regex:/^[a-f0-9]{64}$/',
            'alasan'=>'required|string|max:5000',
            'dokumen.*.id'=>'nullable|integer|min:1',
            'tanggal_serah_terima'=>'required|date_format:Y-m-d|before_or_equal:today',
            'sumber_penyerahan'=>'required|in:dengan_order,tanpa_order',
            'sumber_klien'=>'required|in:order,terdaftar,manual',
            'order_pekerjaan_id'=>'nullable|required_if:sumber_klien,order|integer|min:1',
            'jenis_klien'=>'nullable|required_if:sumber_klien,terdaftar,manual|in:perorangan,badan_hukum',
            'klien_id'=>'nullable|required_if:sumber_klien,terdaftar|integer|min:1',
            'nama_klien'=>'nullable|required_if:sumber_klien,manual|string|max:255',
            'kontak_klien'=>'nullable|string|max:255',
            'alamat_klien'=>'nullable|string|max:5000',
            'diserahkan_oleh'=>'required|string|max:255',
            'diterima_oleh'=>'required|string|max:255',
            'keterangan'=>'nullable|string|max:10000',
            'dokumen'=>'required|array|min:1|max:500',
            'dokumen.*'=>'required|array',
            'dokumen.*.sumber_dokumen'=>'required|in:tanda_terima,hasil_pekerjaan',
            'dokumen.*.tanda_terima_dokumen_id'=>'nullable|integer|min:1',
            'dokumen.*.master_dokumen_id'=>'nullable|integer|min:1',
            'dokumen.*.nomor_dokumen'=>'nullable|string|max:255',
            'dokumen.*.atas_nama'=>'nullable|string|max:255',
            'dokumen.*.jenis_dokumen'=>'nullable|in:asli,fotokopi,legalisir,salinan,lainnya',
            'dokumen.*.jumlah'=>'required|integer|min:1|max:999999',
            'dokumen.*.satuan'=>'nullable|in:lembar,berkas,buah',
            'dokumen.*.keterangan'=>'nullable|string|max:5000',
        ]);
        $gagal = static function ($field, $message) { throw ValidationException::withMessages([$field=>$message]); };
        $order = $data['sumber_klien'] === 'order';
        if ($order !== ($data['sumber_penyerahan'] === 'dengan_order') || (!$order && !empty($data['order_pekerjaan_id'])) || ($data['sumber_klien'] !== 'terdaftar' && !empty($data['klien_id']))) {
            $gagal('sumber_klien','Sumber klien dan Order tidak sesuai.');
        }
        $rows = [];
        foreach (array_values($data['dokumen']) as $i=>$d) {
            $asal = $d['sumber_dokumen'] === 'tanda_terima';
            if ($asal && empty($d['tanda_terima_dokumen_id'])) $gagal("dokumen.$i",'Pilih dokumen Tanda Terima.');
            if (!$asal && (!empty($d['tanda_terima_dokumen_id']) || empty($d['master_dokumen_id']) || empty($d['jenis_dokumen']) || empty($d['satuan']))) $gagal("dokumen.$i",'Rincian hasil pekerjaan tidak lengkap atau sumber tidak sesuai.');
            $rows[] = [
                'id'=>isset($d['id']) ? (int)$d['id'] : null,
                'sumber_dokumen'=>$d['sumber_dokumen'],
                'tanda_terima_dokumen_id'=>$asal ? (int)$d['tanda_terima_dokumen_id'] : null,
                'master_dokumen_id'=>$asal ? null : (int)$d['master_dokumen_id'],
                'nomor_dokumen'=>$this->normalisasiTeksSerahTerima($d['nomor_dokumen'] ?? null),
                'atas_nama'=>$this->normalisasiTeksSerahTerima($d['atas_nama'] ?? null),
                'jenis_dokumen'=>$asal ? null : $d['jenis_dokumen'],
                'jumlah'=>(int)$d['jumlah'], 'satuan'=>$asal ? null : $d['satuan'],
                'keterangan'=>$this->normalisasiTeksSerahTerima($d['keterangan'] ?? null), 'urutan'=>$i+1,
            ];
        }
        if (trim($data['alasan']) === '') $gagal('alasan','Alasan perubahan wajib diisi.');
        $st = DB::transaction(function () use ($user,$data,$rows,$serahTerimaId,$gagal) {
            $pengguna = DB::table('users')->where('id',$user->id)->lockForUpdate()->first();
            abort_unless($pengguna,403);
            $st = SerahTerima::whereKey($serahTerimaId)->lockForUpdate()->firstOrFail();
            $existing = $st->dokumen()->lockForUpdate()->get()->keyBy('id');
            $before = ['serah_terima'=>$st->getAttributes(),'dokumen'=>$existing->map(fn($d)=>$d->getAttributes())->values()->all()];
            $version = hash('sha256',json_encode($before, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
            abort_unless(hash_equals($version,$data['versi_data']),409,'Data telah berubah. Muat ulang halaman.');
            if (substr($data['tanggal_serah_terima'],0,7) !== $st->tanggal_serah_terima->format('Y-m')) $gagal('tanggal_serah_terima','Tanggal harus dalam bulan dan tahun penomoran yang sama.');
            $seen = [];
            foreach ($rows as $row) {
                if ($row['id'] !== null) {
                    if (!$existing->has($row['id']) || isset($seen[$row['id']])) $gagal('dokumen','ID rincian tidak sah atau ganda.');
                    $seen[$row['id']] = true;
                }
            }
            // Kunci header TT sebelum rincian, sama seperti update/destroy TT.
            $ids = collect($rows)->pluck('tanda_terima_dokumen_id')->merge($existing->pluck('tanda_terima_dokumen_id'))->filter()->unique()->sort()->values();
            $headerIds = TandaTerimaDokumen::whereIn('id',$ids)->pluck('tanda_terima_id')->unique()->sort()->values();
            $headers = TandaTerima::whereIn('id',$headerIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $docs = TandaTerimaDokumen::whereIn('id',$ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $sama = $st->sumber_klien === $data['sumber_klien'] && (($st->sumber_klien === 'order' && (int)$st->order_pekerjaan_id === (int)($data['order_pekerjaan_id'] ?? 0)) || ($st->sumber_klien === 'terdaftar' && (int)$st->klien_id === (int)($data['klien_id'] ?? 0) && $st->jenis_klien === ($data['jenis_klien'] ?? null)));
            $identitas = $sama ? $st->only(['order_pekerjaan_id','sumber_klien','jenis_klien','klien_id','nama_klien','kontak_klien','alamat_klien']) : $this->ambilIdentitasKlienSerahTerima($data);
            $master = MasterDokumen::whereIn('id',collect($rows)->pluck('master_dokumen_id')->filter()->unique())->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $terpakai = [];
            $snapshot = [];
            foreach ($rows as $i=>$row) {
                if ($row['sumber_dokumen'] === 'tanda_terima') {
                    $d = $docs->get($row['tanda_terima_dokumen_id']);
                    $t = $d ? $headers->get($d->tanda_terima_id) : null;
                    if (!$t || !$d) $gagal("dokumen.$i",'Dokumen penerimaan tidak aktif.');
                    if ($t->tanggal_tanda_terima->toDateString() > $data['tanggal_serah_terima']) $gagal("dokumen.$i",'Tanggal penyerahan mendahului penerimaan.');
                    if ($t->order_pekerjaan_id && (int)$t->order_pekerjaan_id !== (int)$identitas['order_pekerjaan_id']) $gagal("dokumen.$i",'Order dokumen tidak sesuai.');
                    if ($t->klien_id || $identitas['klien_id']) {
                        $cocok = $t->klien_id && $identitas['klien_id'] && (int)$t->klien_id === (int)$identitas['klien_id'] && $t->jenis_klien === $identitas['jenis_klien'];
                    } else {
                        $cocok = $t->jenis_klien === $identitas['jenis_klien'] && mb_strtolower(trim($t->nama_klien)) === mb_strtolower(trim($identitas['nama_klien'])) && trim((string)$t->kontak_klien) === trim((string)$identitas['kontak_klien']) && trim((string)$t->alamat_klien) === trim((string)$identitas['alamat_klien']);
                    }
                    if (!$cocok) $gagal("dokumen.$i",'Identitas klien dokumen tidak sesuai.');
                    if (!isset($terpakai[$d->id])) {
                        // Locking read: jangan gunakan snapshot SUM lama dari transaksi.
                        $terpakai[$d->id] = DB::table('serah_terima_dokumen as s')->join('serah_terima as h','h.id','=','s.serah_terima_id')->where('s.tanda_terima_dokumen_id',$d->id)->where('s.serah_terima_id','!=',$serahTerimaId)->whereNull('s.deleted_at')->whereNull('h.deleted_at')->lockForUpdate()->get(['s.jumlah'])->sum('jumlah');
                    }
                    $terpakai[$d->id] += $row['jumlah'];
                    if ($terpakai[$d->id] > $d->jumlah) $gagal("dokumen.$i.jumlah",'Jumlah penyerahan melebihi sisa dokumen.');
                    foreach (['master_dokumen_id','nama_dokumen','nomor_dokumen','atas_nama','jenis_dokumen','satuan'] as $field) $row[$field] = $d->$field;
                } else {
                    $m = $master->get($row['master_dokumen_id']);
                    if (!$m) $gagal("dokumen.$i",'Master Dokumen tidak ditemukan.');
                    $row['nama_dokumen'] = $m->nama_dokumen;
                }
                $snapshot[] = $row;
            }
            $st->fill(array_merge($identitas,[
                'tanggal_serah_terima'=>$data['tanggal_serah_terima'],
                'diserahkan_oleh'=>trim($data['diserahkan_oleh']),
                'diterima_oleh'=>trim($data['diterima_oleh']),
                'keterangan'=>$this->normalisasiTeksSerahTerima($data['keterangan'] ?? null),
            ]));
            $changed = $st->isDirty();
            foreach ($snapshot as $row) {
                $id = $row['id']; unset($row['id']);
                if ($id !== null) {
                    $doc = $existing->get($id);
                    if ($row['sumber_dokumen'] === 'hasil_pekerjaan' && $doc->sumber_dokumen === 'hasil_pekerjaan' && (int)$doc->master_dokumen_id === (int)$row['master_dokumen_id']) $row['nama_dokumen'] = $doc->nama_dokumen;
                    $doc->fill($row);
                    if ($doc->isDirty()) { $doc->saveOrFail(); $changed = true; }
                } else { $st->dokumen()->create($row); $changed = true; }
            }
            foreach ($existing as $id=>$doc) if (!isset($seen[$id])) { if (!$doc->delete()) throw new \RuntimeException('Gagal menghapus rincian.'); $changed = true; }
            if (!$changed) $gagal('dokumen','Tidak ada perubahan data.');
            $st->saveOrFail(); $st->touch();
            $st->refresh()->load('dokumen');
            SerahTerimaRiwayat::create(['serah_terima_id'=>$st->id,'jenis_aktivitas'=>'edit','data_sebelum'=>$before,'data_sesudah'=>['serah_terima'=>$st->getAttributes(),'dokumen'=>$st->dokumen->map(fn($d)=>$d->getAttributes())->values()->all()],'alasan'=>trim($data['alasan']),'user_id'=>$user->id,'nama_pengguna'=>$pengguna->name,'created_at'=>now()]);
            return $st;
        },5);
        return response()->json(['success'=>true,'message'=>'Perubahan Serah Terima berhasil disimpan.','data'=>['id'=>$st->id,'nomor_serah_terima'=>$st->nomor_serah_terima],'redirect'=>route('order.serah-terima.show',$st->id)]);
    }

    public function destroy(Request $request, int $serahTerimaId)
    {
        $user = $request->user();
        abort_unless($user, 403);
        $data = $request->validate([
            'versi_data' => ['required', 'string', 'regex:/^[a-f0-9]{64}$/'],
            'alasan' => ['required', 'string', 'max:5000'],
        ]);
        $alasan = trim($data['alasan']);
        if ($alasan === '') {
            throw ValidationException::withMessages(['alasan' => 'Alasan penghapusan wajib diisi.']);
        }
        $hasil = DB::transaction(function () use ($user, $data, $alasan, $serahTerimaId) {
            $pengguna = DB::table('users')->where('id', $user->id)->lockForUpdate()->first();
            abort_unless($pengguna, 403);
            $st = SerahTerima::whereKey($serahTerimaId)->lockForUpdate()->firstOrFail();
            $dokumen = $st->dokumen()->lockForUpdate()->get();
            $before = ['serah_terima' => $st->getAttributes(), 'dokumen' => $dokumen->map(fn ($d) => $d->getAttributes())->values()->all()];
            $version = hash('sha256', json_encode($before, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
            abort_unless(hash_equals($version, $data['versi_data']), 409, 'Data telah berubah. Muat ulang dashboard.');
            // Gunakan urutan penguncian sumber yang sama dengan update.
            $ids = $dokumen->pluck('tanda_terima_dokumen_id')->filter()->unique()->sort()->values();
            $headerIds = TandaTerimaDokumen::withTrashed()->whereIn('id', $ids)->pluck('tanda_terima_id')->unique()->sort()->values();
            TandaTerima::withTrashed()->whereIn('id', $headerIds)->orderBy('id')->lockForUpdate()->get();
            TandaTerimaDokumen::withTrashed()->whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get();
            foreach ($dokumen as $doc) {
                if (!$doc->delete()) throw new \RuntimeException('Gagal menghapus rincian Serah Terima.');
            }
            if (!$st->delete()) throw new \RuntimeException('Gagal menghapus Serah Terima.');
            SerahTerimaRiwayat::create([
                'serah_terima_id' => $st->id,
                'jenis_aktivitas' => 'hapus',
                'data_sebelum' => $before,
                'data_sesudah' => ['serah_terima' => $st->getAttributes(), 'dokumen' => $dokumen->map(fn ($d) => $d->getAttributes())->values()->all()],
                'alasan' => $alasan,
                'user_id' => $user->id,
                'nama_pengguna' => $pengguna->name,
                'created_at' => now(),
            ]);
            return ['id' => $st->id, 'nomor_serah_terima' => $st->nomor_serah_terima];
        }, 5);
        return response()->json(['success' => true, 'message' => 'Serah Terima berhasil dihapus.', 'data' => $hasil, 'redirect' => route('order.serah-terima')]);
    }

    public function preview(int $serahTerimaId)
{
    abort_unless(request()->user(), 403);
    // =========================================
    // 01. AMBIL DATA DOKUMEN SERAH TERIMA
    // =========================================

    $data = $this->dataDokumenSerahTerima(
        $serahTerimaId
    );


    // =========================================
    // 02. TAMPILKAN HALAMAN PREVIEW
    // =========================================

    return view(
        'order.serah-terima.preview',
        $data
    );
}

    public function downloadPdf(int $serahTerimaId)
{
    abort_unless(request()->user(), 403);
    // =========================================
    // 01. AMBIL DATA DOKUMEN SERAH TERIMA
    // =========================================

    $data = $this->dataDokumenSerahTerima(
        $serahTerimaId
    );


    // =========================================
    // 02. SIAPKAN NAMA FILE PDF
    // =========================================

    $nomorFile = str_replace(
        ['/', '\\'],
        '-',
        $data['serahTerima']->nomor_serah_terima
    );

    $namaFile = 'Serah-Terima-'
        . $nomorFile
        . '.pdf';


    // =========================================
    // 03. GENERATE DOKUMEN PDF
    // =========================================

    $pdf = Pdf::loadView(
        'order.serah-terima.pdf',
        $data
    )->setPaper('a4', 'portrait');


    // =========================================
    // 04. RENDER DOKUMEN PDF
    // =========================================

    $pdf->render();


    // =========================================
    // 05. AMBIL CANVAS DOMPDF
    // =========================================

    $dompdf = $pdf->getDomPDF();

    $canvas = $dompdf->getCanvas();


    // =========================================
    // 06. TAMBAHKAN NOMOR HALAMAN
    // =========================================

    $canvas->page_script(
        function (
            $pageNumber,
            $pageCount,
            $canvas,
            $fontMetrics
        ) {
            $font = $fontMetrics->getFont(
                'Helvetica',
                'normal'
            );

            $fontSize = 8;

            $teks = 'Halaman '
                . $pageNumber
                . ' dari '
                . $pageCount;

            $lebarTeks = $fontMetrics->getTextWidth(
                $teks,
                $font,
                $fontSize
            );

            $marginKanan = 15 * 72 / 25.4;

            $posisiX = $canvas->get_width()
                - $marginKanan
                - $lebarTeks;

            $posisiY = $canvas->get_height() - 25;

            $canvas->text(
                $posisiX,
                $posisiY,
                $teks,
                $font,
                $fontSize,
                [0.39, 0.45, 0.55]
            );
        }
    );


    // =========================================
    // 07. UNDUH FILE PDF
    // =========================================

    return $pdf->download($namaFile);
}

    private function dataDokumenSerahTerima(
    int $serahTerimaId
): array
{
    // =========================================
    // 01. AMBIL DATA SERAH TERIMA AKTIF
    // =========================================

    $serahTerima = SerahTerima::query()
        ->with([
            'orderPekerjaan:id,nomor_order',
            'dokumen.tandaTerimaDokumen.tandaTerima',
        ])
        ->findOrFail($serahTerimaId);


    // =========================================
    // 02. AMBIL PROFIL PENERBIT DOKUMEN
    // =========================================

    $profile = DB::table('notary_ppat_profiles')
        ->where('id', 1)
        ->select(
            'id',
            'nama_lengkap',
            'gelar_depan',
            'gelar_belakang',
            'alamat_kantor',
            'kantor_rt',
            'kantor_rw',
            'kantor_kode_pos',
            'telepon_kantor',
            'email_kantor',
            'kantor_regency_id',
            'notaris_regency_id',
            'ppat_regency_id'
        )
        ->first();


    // =========================================
    // 03. VALIDASI PROFIL PENERBIT
    // =========================================

    abort_if(
        !$profile
            || blank($profile->nama_lengkap)
            || blank($profile->alamat_kantor),
        422,
        'Profil penerbit Serah Terima belum lengkap.'
    );


    // =========================================
    // 04. SUSUN NAMA NOTARIS DAN GELAR
    // =========================================

    $namaNotaris = trim(implode(' ', array_filter([
        $profile->gelar_depan,
        $profile->nama_lengkap,
        $profile->gelar_belakang,
    ])));


    // =========================================
    // 05. AMBIL WILAYAH KANTOR
    // =========================================

    $wilayahKantor = DB::table('regencies')
        ->where('id', $profile->kantor_regency_id)
        ->value('name');

    $wilayahNotaris = DB::table('regencies')
        ->where('id', $profile->notaris_regency_id)
        ->value('name');

    $wilayahPpat = DB::table('regencies')
        ->where('id', $profile->ppat_regency_id)
        ->value('name');


    // =========================================
    // 06. SIAPKAN IDENTITAS DOKUMEN
    // =========================================

    $nomorOrder = $serahTerima
        ->orderPekerjaan
        ?->nomor_order;

    $tanggalSerahTerima = Carbon::parse(
        $serahTerima->tanggal_serah_terima
    )->locale('id')->translatedFormat('d F Y');


    // =========================================
    // 07. SIAPKAN RINCIAN DOKUMEN
    // =========================================

    $daftarDokumen = $serahTerima->dokumen;

    $jumlahItemDokumen = $daftarDokumen->count();


    // =========================================
    // 08. KEMBALIKAN DATA DOKUMEN
    // =========================================

    return compact(
        'serahTerima',
        'profile',
        'namaNotaris',
        'wilayahKantor',
        'wilayahNotaris',
        'wilayahPpat',
        'nomorOrder',
        'tanggalSerahTerima',
        'daftarDokumen',
        'jumlahItemDokumen'
    );
}
private function normalisasiTeksSerahTerima(
    ?string $nilai
): ?string {

    if ($nilai === null) {

        return null;

    }

    $nilai = trim($nilai);

    return $nilai === ''
        ? null
        : $nilai;

}

/*
|--------------------------------------------------------------------------
| VERIFIKASI IDENTITAS KLIEN TANDA TERIMA
|--------------------------------------------------------------------------
*/

private function ambilIdentitasKlienSerahTerima(
    array $data
): array {

    $sumberKlien = $data['sumber_klien'];


    /* =========================================
       01. KLIEN DARI ORDER PEKERJAAN
    ========================================= */

    if ($sumberKlien === 'order') {

        $order = OrderPekerjaan::query()

            ->whereKey(
                $data['order_pekerjaan_id']
            )

            ->lockForUpdate()

            ->first();

        if (!$order) {

            throw ValidationException::withMessages([

                'order_pekerjaan_id' =>
                    'Order Pekerjaan tidak ditemukan atau telah dihapus.',

            ]);

        }

        if (blank($order->nama_klien)) {

            throw ValidationException::withMessages([

                'order_pekerjaan_id' =>
                    'Identitas Klien pada Order belum lengkap.',

            ]);

        }

        return [

            'order_pekerjaan_id' =>
                $order->id,

            'sumber_klien' =>
                'order',

            'jenis_klien' =>
                $order->jenis_klien,

            'klien_id' =>
                $order->klien_id,

            'nama_klien' =>
                trim($order->nama_klien),

            'kontak_klien' =>
                $this->normalisasiTeksSerahTerima(
                    $order->kontak_klien
                ),

            'alamat_klien' =>
                $this->normalisasiTeksSerahTerima(
                    $order->alamat_klien
                ),

        ];

    }


    /* =========================================
       02. KLIEN TERDAFTAR
    ========================================= */

    if ($sumberKlien === 'terdaftar') {

        $jenisKlien = $data['jenis_klien'];

        $klienId = (int) $data['klien_id'];


        /* =====================================
           GUNAKAN REFERENSI KLIEN YANG SUDAH ADA
        ===================================== */

        $requestReferensi = Request::create(

            '/referensi/klien',

            'GET',

            [
                'jenis' => $jenisKlien,
            ]

        );

        $responseReferensi = app(
            ReferensiKlienController::class
        )->index($requestReferensi);

        $daftarKlien = collect(
            $responseReferensi->getData(true)
        );

        $klien = $daftarKlien->first(

            function ($item) use ($klienId) {

                return (int) $item['id']
                    === $klienId;

            }

        );

        if (!$klien) {

            throw ValidationException::withMessages([

                'klien_id' =>
                    'Klien Terdaftar tidak ditemukan.',

            ]);

        }

        if (blank($klien['nama'] ?? null)) {

            throw ValidationException::withMessages([

                'klien_id' =>
                    'Identitas Klien Terdaftar belum lengkap.',

            ]);

        }

        return [

            'order_pekerjaan_id' =>
                null,

            'sumber_klien' =>
                'terdaftar',

            'jenis_klien' =>
                $jenisKlien,

            'klien_id' =>
                $klienId,

            'nama_klien' =>
                trim($klien['nama']),

            'kontak_klien' =>
                $this->normalisasiTeksSerahTerima(
                    $klien['kontak'] ?? null
                ),

            'alamat_klien' =>
                $this->normalisasiTeksSerahTerima(
                    $klien['alamat'] ?? null
                ),

        ];

    }


    /* =========================================
       03. KLIEN INPUT MANUAL
    ========================================= */

    return [

        'order_pekerjaan_id' =>
            null,

        'sumber_klien' =>
            'manual',

        'jenis_klien' =>
            $data['jenis_klien'] ?? null,

        'klien_id' =>
            null,

        'nama_klien' =>
            trim($data['nama_klien']),

        'kontak_klien' =>
            $this->normalisasiTeksSerahTerima(
                $data['kontak_klien'] ?? null
            ),

        'alamat_klien' =>
            $this->normalisasiTeksSerahTerima(
                $data['alamat_klien'] ?? null
            ),

    ];

}

/*
|--------------------------------------------------------------------------
| PENOMORAN OTOMATIS TANDA TERIMA
|--------------------------------------------------------------------------
*/

private function buatNomorSerahTerima(
    int $tahun,
    int $bulan
): string {

    /* =========================================
       01. DAFTAR BULAN ROMAWI
    ========================================= */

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


    /* =========================================
       02. SIAPKAN NOMOR URUT BULANAN
    ========================================= */

    DB::table('nomor_urut_serah_terima')

        ->insertOrIgnore([

            'tahun' => $tahun,

            'bulan' => $bulan,

            'nomor_terakhir' => 0,

            'created_at' => now(),

            'updated_at' => now(),

        ]);


    /* =========================================
       03. KUNCI NOMOR URUT
    ========================================= */

    $nomorUrut = NomorUrutSerahTerima::query()

        ->where('tahun', $tahun)

        ->where('bulan', $bulan)

        ->lockForUpdate()

        ->firstOrFail();


    /* =========================================
       04. NOMOR BERIKUTNYA
    ========================================= */

    $nomorBerikutnya =
        (int) $nomorUrut->nomor_terakhir + 1;


    /* =========================================
       05. PERBARUI NOMOR URUT
    ========================================= */

    $nomorUrut->update([

        'nomor_terakhir' => $nomorBerikutnya,

    ]);


    /* =========================================
       06. FORMAT NOMOR TANDA TERIMA
    ========================================= */

    return sprintf(

        '%03d/ST/%s/%04d',

        $nomorBerikutnya,

        $bulanRomawi[$bulan],

        $tahun

    );

}

/*
|--------------------------------------------------------------------------
| FINGERPRINT PERMINTAAN TANDA TERIMA
|--------------------------------------------------------------------------
*/

private function buatFingerprintSerahTerima(
    array $data,
    array $daftarDokumen
): string {

    /* =========================================
       01. SUMBER IDENTITAS KLIEN
    ========================================= */

    $sumberKlien = $data['sumber_klien'];

    $identitas = [

        'sumber_klien' => $sumberKlien,

    ];


    /* =========================================
       02. IDENTITAS DARI ORDER PEKERJAAN
    ========================================= */

    if ($sumberKlien === 'order') {

        $identitas['order_pekerjaan_id'] =
            (int) $data['order_pekerjaan_id'];

    }


    /* =========================================
       03. IDENTITAS KLIEN TERDAFTAR
    ========================================= */

    elseif ($sumberKlien === 'terdaftar') {

        $identitas['jenis_klien'] =
            $data['jenis_klien'];

        $identitas['klien_id'] =
            (int) $data['klien_id'];

    }


    /* =========================================
       04. IDENTITAS KLIEN MANUAL
    ========================================= */

    else {

        $identitas['jenis_klien'] =
            $data['jenis_klien'] ?? null;

        $identitas['nama_klien'] =
            trim($data['nama_klien']);

        $identitas['kontak_klien'] =
            $this->normalisasiTeksSerahTerima(
                $data['kontak_klien'] ?? null
            );

        $identitas['alamat_klien'] =
            $this->normalisasiTeksSerahTerima(
                $data['alamat_klien'] ?? null
            );

    }


    /* =========================================
       05. SUSUN DATA PERMINTAAN
    ========================================= */

    $payload = [

        'tanggal_serah_terima' =>
            $data['tanggal_serah_terima'],

        'sumber_penyerahan' =>
            $data['sumber_penyerahan'],

        'identitas' =>
            $identitas,

        'diserahkan_oleh' =>
            trim($data['diserahkan_oleh']),

        'diterima_oleh' =>
            trim($data['diterima_oleh']),

        'keterangan' =>
            $this->normalisasiTeksSerahTerima(
                $data['keterangan'] ?? null
            ),

        'dokumen' =>
            array_values($daftarDokumen),

    ];


    /* =========================================
       06. HASIL FINGERPRINT
    ========================================= */

    return hash(

        'sha256',

        json_encode(

            $payload,

            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_THROW_ON_ERROR

        )

    );

}


}
