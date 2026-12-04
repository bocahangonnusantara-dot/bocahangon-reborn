<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PembukuanLaporanJurnalService;
use Illuminate\Support\Facades\DB;
use App\Models\ClientIndividual;
use App\Models\KlienBadanHukum;

class BerandaController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $profil = $user->notaryPpatProfile()->first(['user_id', 'nama_lengkap', 'gelar_depan', 'gelar_belakang', 'notaris_akhir_jabatan', 'notaris_ada_perpanjangan', 'notaris_akhir_perpanjangan']);
        $namaProfil = $profil ? trim(implode(' ', array_filter([$profil->gelar_depan, $profil->nama_lengkap, $profil->gelar_belakang]))) : '';
        // Same office-wide scope as existing client and order dashboards.
        $order = DB::table('order_pekerjaan')->whereNull('deleted_at');
        $perorangan = ClientIndividual::where('tenant_id', app(\App\Services\Tenancy\ClientIndividualTenant::class)->resolve())->count();
        $badanHukum = KlienBadanHukum::where('tenant_id', app(\App\Services\Tenancy\ClientCorporateTenant::class)->resolve())->count();
        $statistik = [
            'Total Klien' => [$perorangan + $badanHukum, "$perorangan perorangan · $badanHukum badan hukum"],
            'Order Aktif' => [(clone $order)->whereIn('status', ['baru', 'dalam_proses'])->count(), 'Baru dan dalam proses'],
            'Dalam Proses' => [(clone $order)->where('status', 'dalam_proses')->count(), 'Status order pekerjaan'],
            'Pendaftaran' => [null, 'Modul belum terintegrasi'],
            'Pekerjaan Selesai' => [(clone $order)->where('status', 'selesai')->count(), 'Seluruh periode'],
            'Invoice Belum Lunas' => [DB::table('invoice')->whereNull('deleted_at')->whereIn('status', ['belum_dibayar', 'dibayar_sebagian'])->count(), 'Seluruh periode'],
        ];
        $orderTerakhir = (clone $order)
            ->select('order_pekerjaan.id', 'nomor_order', 'nama_klien', 'tanggal_order', 'status')
            ->selectSub(function ($query) {
                $query->from('order_pekerjaan_layanan')->select('uraian_layanan')
                    ->whereColumn('order_pekerjaan_layanan.order_pekerjaan_id', 'order_pekerjaan.id')
                    ->orderBy('urutan')->orderBy('id')->limit(1);
            }, 'nama_layanan')
            ->orderByDesc('order_pekerjaan.id')->limit(5)->get();
        // Explicit office authorization; default deny.
        $bolehKeuangan = in_array((int) $user->getKey(), config('beranda.pengguna_keuangan', []), true);
        $periode = now();
        $ringkasanKeuangan = null;
        if ($bolehKeuangan) {
            $ringkasanKeuangan = app(PembukuanLaporanJurnalService::class)->ringkasanPeriode(
                $periode->copy()->startOfMonth()->toDateString(),
                $periode->copy()->endOfMonth()->toDateString()
            );
        }
        $tahun = $periode->year;
        $orderTahun = (clone $order)->whereBetween('tanggal_order', ["$tahun-01-01", "$tahun-12-31"]);
        $bulanan = (clone $orderTahun)->selectRaw('MONTH(tanggal_order) as bulan, COUNT(*) as jumlah')->groupByRaw('MONTH(tanggal_order)')->pluck('jumlah', 'bulan');
        $statusGrafik = (clone $orderTahun)->selectRaw('status, COUNT(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');
        $layananGrafik = DB::table('order_pekerjaan_layanan as l')
            ->join('order_pekerjaan as o', 'o.id', '=', 'l.order_pekerjaan_id')
            ->whereNull('o.deleted_at')->whereBetween('o.tanggal_order', ["$tahun-01-01", "$tahun-12-31"])
            ->selectRaw('l.layanan_utama as kategori, COUNT(*) as jumlah')
            ->groupBy('l.layanan_utama')->get()
            ->groupBy(fn ($r) => trim((string) $r->kategori) === '' ? 'Belum dikategorikan' : $r->kategori)
            ->map(fn ($rows, $kategori) => (object) ['kategori' => (string) $kategori, 'jumlah' => (int) $rows->sum('jumlah')])
            ->sortBy([['jumlah', 'desc'], ['kategori', 'asc']])->values();
        $agenda = [];
        $hari = $periode->toDateString();
        $batas = $periode->copy()->addDays(30)->toDateString();
        if ($bolehKeuangan) {
            $agenda[] = ['Invoice Belum Lunas', $statistik['Invoice Belum Lunas'][0].' invoice', 'order.invoice', $statistik['Invoice Belum Lunas'][0] > 0 ? 'warning' : 'success'];
            foreach ([['hutang','pembayaran','nominal_pembayaran','tanggal_pembayaran'], ['piutang','penerimaan','nominal_penerimaan','tanggal_penerimaan']] as [$jenis,$relasi,$nominal,$tanggal]) {
                $tabel = 'pembukuan_'.$jenis;
                $bayar = DB::table($tabel.'_'.$relasi)->where($tanggal, '<', $periode->copy()->addDay()->startOfDay())->selectRaw($jenis.'_id as induk, SUM('.$nominal.') as total')->groupBy($jenis.'_id');
                $q = DB::table($tabel.' as h')->leftJoinSub($bayar, 'b', 'b.induk', '=', 'h.id')->where('h.tanggal_'.$jenis, '<=', $hari)->whereNotNull('h.tanggal_jatuh_tempo')->whereRaw('h.nominal_'.$jenis.' > COALESCE(b.total, 0)');
                $lewat = (clone $q)->where('h.tanggal_jatuh_tempo', '<', $hari)->count();
                $dekat = (clone $q)->whereBetween('h.tanggal_jatuh_tempo', [$hari,$batas])->count();
                $agenda[] = ['Jatuh Tempo '.ucfirst($jenis), "$lewat lewat jatuh tempo · $dekat dalam 30 hari (termasuk hari ini)", 'pembukuan.data.'.$jenis, $lewat > 0 ? 'danger' : ($dekat > 0 ? 'warning' : 'success')];
            }
        }
        if ($profil) {
            $akhir = $profil->notaris_ada_perpanjangan === 'ya' ? $profil->notaris_akhir_perpanjangan : $profil->notaris_akhir_jabatan;
            $detail = 'Tanggal akhir belum tersedia';
            $urgensi = 'neutral';
            if ($akhir) {
                $tanggalAkhir = \Carbon\Carbon::parse($akhir)->startOfDay();
                $hariTersisa = (int) $periode->copy()->startOfDay()->diffInDays($tanggalAkhir, false);
                $status = match (true) {
                    $hariTersisa < 0 => 'Melewati tanggal akhir tercatat',
                    $hariTersisa === 0 => 'Berakhir hari ini (tercatat)',
                    $hariTersisa <= 30 => 'Segera berakhir',
                    $hariTersisa <= 90 => 'Mendekati akhir masa jabatan',
                    default => 'Masih dalam masa tercatat',
                };
                $urgensi = $hariTersisa <= 0 ? 'danger' : ($hariTersisa <= 90 ? 'warning' : 'success');
                $detail = 'Akhir tercatat: '.$tanggalAkhir->format('d-m-Y').' · '.$status;
            }
            $agenda[] = ['Masa Jabatan Notaris', $detail, 'input-data.notaris-ppat', $urgensi];
        }
        $aktivitas = collect();
        $sumber = [['order_pekerjaan','nomor_order','Pembuatan Order','dibuat_oleh']];
        if ($bolehKeuangan) {
            $sumber[] = ['invoice','nomor_invoice','Penerbitan Invoice','dibuat_oleh'];
            $sumber[] = ['kwitansi','nomor_kwitansi','Penerbitan Kwitansi','dibuat_oleh'];
        }
        foreach ($sumber as [$tabel,$nomor,$label,$aktor]) {
            foreach (DB::table($tabel)->whereNull('deleted_at')->whereNotNull('created_at')->orderByDesc('created_at')->orderByDesc('id')->limit(8)->get(['id',$nomor,$aktor,'created_at']) as $r) {
                $aktivitas->push(['label'=>$label,'ref'=>$r->$nomor,'aktor'=>$r->$aktor,'waktu'=>$r->created_at,'kunci'=>$tabel.':'.$r->id]);
            }
        }
        if ($bolehKeuangan) {
            foreach (DB::table('kwitansi as k')->leftJoin('users as u','u.id','=','k.dibatalkan_oleh')->whereNull('k.deleted_at')->whereNotNull('k.dibatalkan_at')->orderByDesc('k.dibatalkan_at')->orderByDesc('k.id')->limit(8)->get(['k.id','k.nomor_kwitansi','k.dibatalkan_at','u.name']) as $r) {
                $aktivitas->push(['label'=>'Pembatalan Kwitansi','ref'=>$r->nomor_kwitansi,'aktor'=>$r->name,'waktu'=>$r->dibatalkan_at,'kunci'=>'batal:'.$r->id]);
            }
            foreach (DB::table('pembukuan_transaksi as t')->leftJoin('users as u','u.id','=','t.user_id')->whereNotNull('t.created_at')->orderByDesc('t.created_at')->orderByDesc('t.id')->limit(8)->get(['t.id','t.nomor_transaksi','t.created_at','t.jenis_transaksi','u.name']) as $r) {
                $aktivitas->push(['label'=>'Pencatatan Jurnal','ref'=>$r->nomor_transaksi.' · '.$r->jenis_transaksi,'aktor'=>$r->name,'waktu'=>$r->created_at,'kunci'=>'jurnal:'.$r->id]);
            }
        }
        $aktivitas = $aktivitas->sortBy([['waktu','desc'],['kunci','desc']])->take(8)->values();
        return view('beranda', [
            'tahunGrafik'=>$tahun, 'bulanan'=>$bulanan, 'statusGrafik'=>$statusGrafik, 'layananGrafik'=>$layananGrafik, 'agenda'=>$agenda, 'aktivitas'=>$aktivitas,
            'ringkasanKeuangan' => $ringkasanKeuangan,
            'periodeKeuangan' => $periode->locale('id')->translatedFormat('F Y'),
            'statistik' => $statistik,
            'orderTerakhir' => $orderTerakhir,
            'namaPengguna' => $user->name,
            'namaProfil' => $namaProfil,
            'tanggalBeranda' => now()->locale('id')->translatedFormat('l, d F Y'),
        ]);
    }
}
