<?php
namespace App\Http\Controllers;
use App\Models\PembukuanAset;
use App\Models\PembukuanAkun;
use App\Models\PembukuanTransaksi;
use App\Services\PembukuanJurnalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class PembukuanPenyusutanAsetController extends Controller
{
    public function store(Request $request, int $asetId)
    {
        abort_unless($request->user(),403);
        $data=$request->validate(['masa_manfaat'=>'required|integer|min:1|max:600','nilai_residu'=>'required|numeric|min:0|max:9999999999999999|decimal:0,2','periode'=>'required|date_format:Y-m']);
        DB::transaction(function() use($request,$asetId,$data){
            $aset=PembukuanAset::with('akun')->lockForUpdate()->findOrFail($asetId);
            $map=['1420'=>'1910','1500'=>'1920','1600'=>'1930','1700'=>'1940'];
            $kode=$map[$aset->akun->kode_akun]??null;
            $fail=static function($msg){throw ValidationException::withMessages(['periode'=>$msg]);};
            if (!$kode || $aset->peruntukan!=='usaha' || $aset->status!=='aktif' || !$aset->tanggal_perolehan || !PembukuanTransaksi::where('sumber_kunci','aset:'.$asetId.':buat')->where('status','aktif')->exists()) $fail('Aset tidak memenuhi syarat penyusutan.');
            $rows=DB::table('pembukuan_aset_penyusutan')->where('aset_id',$asetId)->orderBy('periode')->get();
            $first=$rows->first(); $last=$rows->last();
            $residu=bcadd((string)$data['nilai_residu'],'0',2); $harga=(string)$aset->nilai_perolehan; $umur=(int)$data['masa_manfaat'];
            if (bccomp($residu,$harga,2)>=0) $fail('Nilai residu harus lebih kecil dari nilai perolehan.');
            if ($first && ((int)$first->masa_manfaat!==$umur || bccomp($first->nilai_residu,$residu,2)!==0)) $fail('Pengaturan penyusutan sudah terkunci.');
            $next=$last?\Carbon\Carbon::createFromFormat('!Y-m',$last->periode)->addMonth()->format('Y-m'):$aset->tanggal_perolehan->format('Y-m');
            if ($data['periode']!==$next || $next>now()->format('Y-m')) $fail('Periode harus berurutan dan tidak boleh melebihi bulan berjalan.');
            $basis=bcsub($harga,$residu,2); $n=$rows->count()+1;
            if ($n>$umur) $fail('Masa manfaat telah berakhir.');
            $akumulasi=bcdiv(bcmul($basis,(string)$n,2),(string)$umur,2);
            $nominal=bcsub($akumulasi,$last?$last->akumulasi:'0',2);
            if (bccomp($nominal,'0',2)<=0) $fail('Nominal penyusutan terlalu kecil.');
            $akun=function($k,$kelompok,$normal) use($fail){$a=PembukuanAkun::where('kode_akun',$k)->where('kelompok_akun',$kelompok)->where('saldo_normal',$normal)->where('is_active',true)->where('is_posting',true)->first(); if(!$a)$fail('Akun penyusutan tidak tersedia.'); return $a;};
            $debit=$akun('5800','beban','debit'); $kredit=$akun($kode,'aset','kredit');
            $tanggal=\Carbon\Carbon::createFromFormat('!Y-m',$next)->endOfMonth()->min(now())->format('Y-m-d');
            $id=DB::table('pembukuan_aset_penyusutan')->insertGetId(['aset_id'=>$asetId,'periode'=>$next,'masa_manfaat'=>$umur,'nilai_residu'=>$residu,'nominal'=>$nominal,'akumulasi'=>$akumulasi,'nilai_buku'=>bcsub($harga,$akumulasi,2),'user_id'=>$request->user()->id,'created_at'=>now(),'updated_at'=>now()]);
            $trx=app(PembukuanJurnalService::class)->catat(['request_id'=>(string)Str::uuid(),'jenis_transaksi'=>'penyesuaian','tanggal_transaksi'=>$tanggal,'uraian'=>'Penyusutan '.$aset->nama_aset.' '.$next,'nomor_referensi'=>$aset->kode_aset],[['akun_id'=>$debit->id,'debit'=>$nominal,'kredit'=>'0'],['akun_id'=>$kredit->id,'debit'=>'0','kredit'=>$nominal]],$request->user(),['sumber_modul'=>'aset_penyusutan','sumber_id'=>$id,'sumber_kunci'=>'aset:'.$asetId.':susut:'.$next]);
            DB::table('pembukuan_aset_penyusutan')->where('id',$id)->update(['transaksi_id'=>$trx->id]);
        },5);
        return redirect()->route('pembukuan.akun.aset.show',$asetId)->with('penyusutan_sukses','Penyusutan berhasil dicatat.');
    }
}
