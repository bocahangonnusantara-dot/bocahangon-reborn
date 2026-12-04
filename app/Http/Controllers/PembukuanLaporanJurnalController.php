<?php
namespace App\Http\Controllers;
use App\Models\PembukuanAkun;
use App\Services\PembukuanLaporanJurnalService;
use Illuminate\Http\Request;
class PembukuanLaporanJurnalController extends Controller
{
    public function index() { return view('pembukuan.laporan-jurnal.index'); }
    public function bukuBesar(Request $request, PembukuanLaporanJurnalService $service)
    {
        $v = $request->validate(['awal'=>'required_with:akhir|nullable|date_format:Y-m-d|after_or_equal:1900-01-01','akhir'=>'required_with:awal|nullable|date_format:Y-m-d|after_or_equal:awal','akun_id'=>'nullable|integer|min:1']);
        $awal = $v['awal'] ?? now()->startOfMonth()->toDateString();
        $akhir = $v['akhir'] ?? now()->endOfMonth()->toDateString();
        $akunList = PembukuanAkun::where('is_posting',true)->orderBy('kode_akun')->get();
        $akun = isset($v['akun_id']) ? $akunList->firstWhere('id',(int)$v['akun_id']) : null;
        if (isset($v['akun_id']) && !$akun) throw \Illuminate\Validation\ValidationException::withMessages(['akun_id'=>'Pilih akun posting yang tersedia.']);
        $laporan = $akun ? $service->bukuBesar($akun,$awal,$akhir) : null;
        return view('pembukuan.laporan-jurnal.buku-besar',compact('awal','akhir','akunList','akun','laporan'));
    }

    public function neracaSaldo(Request $request, PembukuanLaporanJurnalService $service)
    {
        $v = $request->validate(['awal'=>'required_with:akhir|nullable|date_format:Y-m-d|after_or_equal:1900-01-01','akhir'=>'required_with:awal|nullable|date_format:Y-m-d|after_or_equal:awal']);
        $awal = $v['awal'] ?? now()->startOfMonth()->toDateString();
        $akhir = $v['akhir'] ?? now()->endOfMonth()->toDateString();
        $laporan = $service->neracaSaldo($awal,$akhir);
        return view('pembukuan.laporan-jurnal.neraca-saldo',compact('awal','akhir','laporan'));
    }

    public function neraca(Request $request, PembukuanLaporanJurnalService $service)
    {
        $v = $request->validate(['akhir'=>'nullable|date_format:Y-m-d|after_or_equal:1900-01-01']);
        $akhir = $v['akhir'] ?? now()->endOfMonth()->toDateString();
        $laporan = $service->neraca($akhir);
        return view('pembukuan.laporan-jurnal.neraca',compact('akhir','laporan'));
    }
    public function rugiLaba(Request $request, PembukuanLaporanJurnalService $service)
    {
        $v = $request->validate(['awal'=>'required_with:akhir|nullable|date_format:Y-m-d|after_or_equal:1900-01-01','akhir'=>'required_with:awal|nullable|date_format:Y-m-d|after_or_equal:awal']);
        $awal = $v['awal'] ?? now()->startOfMonth()->toDateString();
        $akhir = $v['akhir'] ?? now()->endOfMonth()->toDateString();
        $laporan = $service->rugiLaba($awal,$akhir);
        return view('pembukuan.laporan-jurnal.rugi-laba',compact('awal','akhir','laporan'));
    }

    public function informasiSaldo(Request $request, PembukuanLaporanJurnalService $service)
    {
        $v = $request->validate(['akhir'=>'nullable|date_format:Y-m-d|after_or_equal:1900-01-01']);
        $akhir = $v['akhir'] ?? now()->endOfMonth()->toDateString();
        $laporan = $service->informasiSaldo($akhir);
        return view('pembukuan.laporan-jurnal.informasi-saldo',compact('akhir','laporan'));
    }
    public function laporanBulanan(Request $request, PembukuanLaporanJurnalService $service)
    {
        $v = $request->validate(['bulan'=>'nullable|integer|between:1,12','tahun'=>'nullable|integer|between:1900,9999']);
        $bulan = (int)($v['bulan'] ?? now()->month); $tahun = (int)($v['tahun'] ?? now()->year);
        $tanggal = \Carbon\CarbonImmutable::create($tahun,$bulan,1);
        $laporan = $service->ringkasanPeriode($tanggal->toDateString(),$tanggal->endOfMonth()->toDateString());
        return view('pembukuan.laporan-jurnal.laporan-bulanan',compact('bulan','tahun','laporan'));
    }
    public function laporanTahunan(Request $request, PembukuanLaporanJurnalService $service)
    {
        $v = $request->validate(['tahun'=>'nullable|integer|between:1900,9999']);
        $tahun = (int)($v['tahun'] ?? now()->year); $rincian = [];
        for ($bulan=1;$bulan<=12;$bulan++) {
            $tanggal = \Carbon\CarbonImmutable::create($tahun,$bulan,1);
            $rincian[$bulan] = $service->ringkasanPeriode($tanggal->toDateString(),$tanggal->endOfMonth()->toDateString());
        }
        $laporan = $service->ringkasanPeriode(sprintf('%04d-01-01',$tahun),sprintf('%04d-12-31',$tahun));
        return view('pembukuan.laporan-jurnal.laporan-tahunan',compact('tahun','rincian','laporan'));
    }
}
