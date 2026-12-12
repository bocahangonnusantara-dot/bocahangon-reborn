<?php
namespace App\Http\Controllers;

use App\Models\PembukuanAkun;
use App\Models\PembukuanTransaksi;
use App\Services\PembukuanJurnalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PembukuanTransaksiController extends Controller
{
    private const MENU = [
        'pemasukan'=>'Pemasukan', 'pengeluaran'=>'Pengeluaran',
        'tambah-modal'=>'Tambah Modal', 'tarik-modal'=>'Tarik Modal',
        'penyesuaian'=>'Penyesuaian', 'modal-awal'=>'Set Modal Awal',
    ];
    private function konteks(Request $request): array
    {
        $slug = substr($request->route()->getName(), strlen('pembukuan.transaksi.'));
        $slug = explode('.', $slug)[0];
        abort_unless(isset(self::MENU[$slug]), 404);
        return ['slug'=>$slug, 'judul'=>self::MENU[$slug], 'jenis'=>str_replace('-', '_', $slug), 'basis'=>'pembukuan.transaksi.'.$slug, 'manual'=>in_array($slug,['penyesuaian','modal-awal'],true)];
    }
    private function akun(): \Illuminate\Support\Collection
    {
        return PembukuanAkun::query()->where('is_active',true)->where('is_posting',true)->orderBy('kode_akun')->get();
    }
    private function cocok($akun, string $jenis, string $sisi): bool
    {
        $kas = in_array((string)$akun->kode_akun,['1110','1120'],true);
        return match ($jenis) {
            'pemasukan' => $sisi==='debit' ? $kas : in_array((string)$akun->kode_akun,['4100','4200','4300'],true),
            'pengeluaran' => $sisi==='debit' ? in_array($akun->kelompok_akun,['beban','pengeluaran'],true) : $kas,
            'tambah_modal' => $sisi==='debit' ? $kas : (string)$akun->kode_akun==='3200',
            'tarik_modal' => $sisi==='debit' ? (string)$akun->kode_akun==='3300' : $kas,
            'modal_awal' => in_array($akun->kelompok_akun,['aset','kewajiban','modal','ekuitas'],true),
            default => true,
        };
    }
    public function index(Request $request)
    {
        $ctx=$this->konteks($request);
        $filter=$request->validate(['pencarian'=>'nullable|string|max:150']);
        $q=PembukuanTransaksi::query()->where('jenis_transaksi',$ctx['jenis']);
        if (!empty($filter['pencarian'])) {
            $s=$filter['pencarian'];
            $q->where(fn($x)=>$x->where('nomor_transaksi','like','%'.$s.'%')->orWhere('uraian','like','%'.$s.'%')->orWhere('nama_pihak','like','%'.$s.'%'));
        }
        return view('pembukuan.transaksi.daftar',$ctx+['total'=>(clone $q)->whereNull('transaksi_asal_id')->where('status','aktif')->sum('total_nominal'),'jumlah'=>(clone $q)->count(),'daftar'=>$q->orderByDesc('tanggal_transaksi')->orderByDesc('id')->paginate(15)->withQueryString()]);
    }
    public function create(Request $request)
    {
        $ctx=$this->konteks($request); $akun=$this->akun();
        $pekerjaan = collect();
        if ($ctx['jenis'] === 'pengeluaran') {
            $pekerjaan = \App\Models\OrderPekerjaan::query()
                ->where('dibuat_oleh',$request->user()->name)->with('rincian')->orderByDesc('id')->get();
        }
        $ctx['pilihanPekerjaan'] = $pekerjaan;
        return view('pembukuan.transaksi.create',$ctx+['akunDebit'=>$akun->filter(fn($a)=>$this->cocok($a,$ctx['jenis'],'debit')),'akunKredit'=>$akun->filter(fn($a)=>$this->cocok($a,$ctx['jenis'],'kredit')),'requestId'=>(string)Str::uuid()]);
    }
    public function store(Request $request, PembukuanJurnalService $service)
    {
        $ctx=$this->konteks($request);
        $data=$request->only(['request_id','tanggal_transaksi','nama_pihak','uraian','nomor_referensi','keterangan']);
        $data['jenis_transaksi']=$ctx['jenis'];
        $rincianId = null;
        if ($ctx['jenis'] === 'pengeluaran') {
            $rincianId = $request->validate(['order_rincian_id'=>'nullable|integer|min:1'])['order_rincian_id'] ?? null;
            $rincianId = $rincianId === null ? null : (int)$rincianId;
        }
        if ($ctx['manual']) {
            $r=$request->validate(['jurnal'=>'required|array|min:2|max:100','jurnal.*.akun_id'=>'required|integer|min:1','jurnal.*.debit'=>['required','regex:/^\d{1,16}(?:\.\d{1,2})?$/'],'jurnal.*.kredit'=>['required','regex:/^\d{1,16}(?:\.\d{1,2})?$/']])['jurnal'];
        } else {
            $v=$request->validate(['akun_debit'=>'required|integer|min:1|different:akun_kredit','akun_kredit'=>'required|integer|min:1','nominal'=>['required','regex:/^\d{1,16}(?:\.\d{1,2})?$/']]);
            $r=[['akun_id'=>$v['akun_debit'],'debit'=>$v['nominal'],'kredit'=>'0'],['akun_id'=>$v['akun_kredit'],'debit'=>'0','kredit'=>$v['nominal']]];
        }
        $trx=DB::transaction(function() use($ctx,$data,$r,$request,$service,$rincianId){
            // Serialisasi seluruh pencatatan dari controller ini, termasuk saldo awal.
            $mutex=PembukuanAkun::query()->orderBy('id')->lockForUpdate()->first();
            abort_unless($mutex,422,'Master akun belum tersedia.');
            $lama=PembukuanTransaksi::where('request_id',$data['request_id']??'')->first();
            if (!$lama) {
                if ($ctx['jenis']==='modal_awal' && PembukuanTransaksi::exists()) {
                    throw ValidationException::withMessages(['jurnal'=>'Saldo awal hanya dapat dicatat sebelum transaksi pertama.']);
                }
                $ids=array_unique(array_column($r,'akun_id'));
                $akun=PembukuanAkun::whereIn('id',$ids)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                foreach($r as $i=>$baris){
                    $a=$akun->get($baris['akun_id']);
                    $sisi=bccomp((string)$baris['debit'],'0',2)>0?'debit':'kredit';
                    if (!$a || !$a->is_active || !$a->is_posting || !$this->cocok($a,$ctx['jenis'],$sisi)) throw ValidationException::withMessages(['jurnal.'.$i.'.akun_id'=>'Akun tidak sesuai jenis transaksi.']);
                }
            }
            if ($ctx['jenis'] === 'pengeluaran') {
                if ($lama && ($lama->user_id != $request->user()->id || ($lama->order_rincian_id === null ? null : (int)$lama->order_rincian_id) !== $rincianId)) {
                    throw ValidationException::withMessages(['order_rincian_id'=>'Referensi pekerjaan transaksi tidak sesuai.']);
                }
                if (!$lama && $rincianId !== null) {
                    $detail = \App\Models\OrderPekerjaanRincian::query()->find($rincianId);
                    $order = $detail ? \App\Models\OrderPekerjaan::query()->where('dibuat_oleh',$request->user()->name)->lockForUpdate()->find($detail->order_pekerjaan_id) : null;
                    if (!$order || !\App\Models\OrderPekerjaanRincian::query()->where('order_pekerjaan_id',$order->id)->lockForUpdate()->find($rincianId)) {
                        throw ValidationException::withMessages(['order_rincian_id'=>'Pekerjaan tidak tersedia.']);
                    }
                }
            }
            $trx = $service->catat($data,$r,$request->user());
            if ($ctx['jenis'] === 'pengeluaran' && !$lama && $rincianId !== null) {
                $trx->order_rincian_id = $rincianId;
                $trx->saveOrFail();
            }
            return $trx;
        },5);
        return redirect()->route($ctx['basis'].'.show',$trx->id)->with('success','Transaksi berhasil dicatat.');
    }
    public function batalkan(Request $request, int $transaksiId, PembukuanJurnalService $service)
    {
        $ctx = $this->konteks($request);
        $v = $request->validate(['alasan' => 'required|string|max:1000']);
        $service->batalkan($transaksiId, $ctx['jenis'], $v['alasan'], $request->user());
        return redirect()->route($ctx['basis'].'.show', $transaksiId)->with('success', 'Transaksi dibatalkan dan jurnal pembalik berhasil dicatat.');
    }
    public function show(Request $request, int $transaksiId)
    {
        $ctx=$this->konteks($request);
        $trx=PembukuanTransaksi::where('jenis_transaksi',$ctx['jenis'])->with(['jurnal.akun','riwayat','pengguna'])->findOrFail($transaksiId);
        return view('pembukuan.transaksi.show',$ctx+['trx'=>$trx]);
    }
}
