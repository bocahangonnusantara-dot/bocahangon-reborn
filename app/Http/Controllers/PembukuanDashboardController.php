<?php
namespace App\Http\Controllers;
use App\Models\PembukuanTransaksi;
use App\Services\PembukuanLaporanJurnalService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
class PembukuanDashboardController extends Controller
{
    public function index(Request $request, PembukuanLaporanJurnalService $service)
    {
        $sekarang = now();
        $v = $request->validate([
            'bulan' => 'nullable|integer|between:1,12',
            'tahun' => 'nullable|integer|between:'.($sekarang->year-10).','.$sekarang->year,
        ]);
        $bulanAktif = (int)($v['bulan'] ?? $sekarang->month);
        $tahunAktif = (int)($v['tahun'] ?? $sekarang->year);
        $grafik = [];
        for ($i=1; $i<=12; $i++) {
            $tanggal = CarbonImmutable::create($tahunAktif,$i,1);
            $grafik[$i] = $service->ringkasanPeriode($tanggal->toDateString(),$tanggal->endOfMonth()->toDateString());
        }
        $ringkasan = $grafik[$bulanAktif];
        $tanggal = CarbonImmutable::create($tahunAktif,$bulanAktif,1);
        $transaksi = PembukuanTransaksi::whereBetween('tanggal_transaksi',[$tanggal->toDateString(),$tanggal->endOfMonth()->toDateString()])
            ->orderByDesc('tanggal_transaksi')->orderByDesc('id')->limit(5)->get();
        return view('pembukuan.index',compact('bulanAktif','tahunAktif','grafik','ringkasan','transaksi'));
    }
}
