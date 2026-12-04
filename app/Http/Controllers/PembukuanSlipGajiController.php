<?php
namespace App\Http\Controllers;
use App\Models\Employee;
use App\Models\PembukuanSlipGaji;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\UniqueConstraintViolationException;
class PembukuanSlipGajiController extends Controller {
 const INCOME=['gaji_pokok'=>'Gaji Pokok','transport'=>'Uang Transport','makan'=>'Uang Makan','bonus'=>'Bonus / Insentif','tambahan'=>'Tambahan Lainnya'];
 const DEDUCTION=['kasbon'=>'Kasbon / Pinjaman','pph21'=>'PPh 21','bpjs'=>'BPJS','potongan'=>'Potongan Lainnya'];
 private function daftarKasbon(int $user, ?int $employee=null){
 return \App\Models\PembukuanPiutang::where('user_id',$user)->whereNotNull('employee_id')->when($employee,fn($q)=>$q->where('employee_id',$employee))->whereHas('akun',fn($q)=>$q->where('kode_akun','1850'))->withSum('penerimaan','nominal_penerimaan')->orderBy('id')->get()->map(function($p){return ['id'=>$p->id,'employee_id'=>$p->employee_id,'nomor'=>$p->nomor_piutang,'tanggal'=>$p->tanggal_piutang->format('d-m-Y'),'nominal'=>$p->nominal_piutang,'sisa'=>bcsub($p->nominal_piutang,(string)($p->penerimaan_sum_nominal_penerimaan??0),2)];})->filter(fn($p)=>bccomp($p['sisa'],'0',2)>0)->values();
 }
 private function validasiKasbon(Request $request,int $employee,int $total): array {
 $input=$request->validate(['alokasi'=>'nullable|array|max:100','alokasi.*'=>'nullable|integer|min:0|max:999999999999'])['alokasi']??[];
 $hasil=[]; $sum=0;
 foreach($input as $id=>$jumlah){if(!$jumlah)continue;
 if(!ctype_digit((string)$id))throw ValidationException::withMessages(['kasbon'=>'ID kasbon tidak valid.']);
 $p=\App\Models\PembukuanPiutang::where('user_id',$request->user()->id)->where('employee_id',$employee)->whereHas('akun',fn($q)=>$q->where('kode_akun','1850'))->lockForUpdate()->find($id);
 if(!$p || bccomp((string)$jumlah,bcsub($p->nominal_piutang,(string)$p->penerimaan()->sum('nominal_penerimaan'),2),2)>0)throw ValidationException::withMessages(['kasbon'=>'Kasbon tidak sesuai karyawan atau melebihi sisa piutang.']);
 $hasil[]=['piutang_id'=>$p->id,'nomor'=>$p->nomor_piutang,'nominal'=>(int)$jumlah];$sum+=(int)$jumlah;
 }
 if($sum!==$total)throw ValidationException::withMessages(['kasbon'=>'Total alokasi kasbon tidak sesuai.']);
 return $hasil;
 }
 public function index(Request $request){
 $f=$request->validate(['bulan'=>'nullable|integer|min:1|max:12','tahun'=>'nullable|integer|min:1900|max:2100','status'=>'nullable|in:belum_dibayar,dibayar']);
 $bulan=$f['bulan']??now()->month; $tahun=$f['tahun']??now()->year; $status=$f['status']??null;
 $base=PembukuanSlipGaji::where('user_id',$request->user()->id)->where('bulan',$bulan)->where('tahun',$tahun);
 $aktif=Employee::where('tenant_id', app(\App\Services\Tenancy\EmployeeTenant::class)->resolve())->where('status','Aktif')->count(); $total=(clone $base)->sum('neto'); $dibayar=(clone $base)->where('status','dibayar')->sum('neto'); $belum=(clone $base)->where('status','belum_dibayar')->sum('neto');
 $rows=(clone $base)->when($status,fn($q)=>$q->where('status',$status))->latest('id')->paginate(10)->withQueryString();
 return view('pembukuan.slip-gaji.index',compact('bulan','tahun','status','aktif','total','dibayar','belum','rows'));
 }
 public function show(Request $request, int $slip){
 $r=PembukuanSlipGaji::where('user_id',$request->user()->id)->findOrFail($slip);
 return view('pembukuan.slip-gaji.show',['r'=>$r,'income'=>self::INCOME,'deduction'=>self::DEDUCTION]);
 }
 private function dataDokumen(Request $request, int $slip): array {
 $r=PembukuanSlipGaji::where('user_id',$request->user()->id)->findOrFail($slip);
 $profile=\App\Models\NotaryPpatProfile::where('user_id',$request->user()->id)->orderBy('id')->first();
 $namaNotaris=$profile ? trim(implode(' ',array_filter([$profile->gelar_depan,$profile->nama_lengkap,$profile->gelar_belakang]))) : '';
 $wilayahKantor=$profile && $profile->kantor_regency_id ? DB::table('regencies')->where('id',$profile->kantor_regency_id)->value('name') : null;
 return ['r'=>$r,'income'=>self::INCOME,'deduction'=>self::DEDUCTION,'profile'=>$profile,'namaNotaris'=>$namaNotaris,'wilayahKantor'=>$wilayahKantor];
 }
 public function preview(Request $request, int $slip){
 return response()->view('pembukuan.slip-gaji.preview',$this->dataDokumen($request,$slip))->header('Cache-Control','private, no-store');
 }
 private function dataDokumenTerbit(Request $request, int $slip): array {
 $data=$this->dataDokumen($request,$slip);
 abort_if(!$data['profile'] || blank($data['profile']->nama_lengkap) || blank($data['profile']->alamat_kantor),422,'Lengkapi profil kantor sebelum menerbitkan dokumen.');
 return $data;
 }
 public function pdf(Request $request, int $slip){
 $data=$this->dataDokumenTerbit($request,$slip);
 $nama='Slip-Gaji-'.str_replace('/','-',$data['r']->nomor_slip).'.pdf';
 $pdf=\Barryvdh\DomPDF\Facade\Pdf::loadView('pembukuan.slip-gaji.pdf',$data)->setPaper('a4','portrait')->setOption(['isRemoteEnabled'=>false,'isPhpEnabled'=>false,'isJavascriptEnabled'=>false]);
 return $pdf->download($nama)->header('Cache-Control','private, no-store');
 }
 public function cetak(Request $request, int $slip){
 return response()->view('pembukuan.slip-gaji.cetak',$this->dataDokumenTerbit($request,$slip))->header('Cache-Control','private, no-store');
 }
 private function versiSlip(PembukuanSlipGaji $r): string {
 return hash('sha256',json_encode($r->getAttributes(),JSON_THROW_ON_ERROR));
 }
 public function edit(Request $request, int $slip){
 $r=PembukuanSlipGaji::where('user_id',$request->user()->id)->findOrFail($slip);
 abort_unless($r->status==='belum_dibayar',409,'Slip gaji sudah terkunci.');
 return view('pembukuan.slip-gaji.edit',['r'=>$r,'income'=>self::INCOME,'deduction'=>self::DEDUCTION,'versi'=>$this->versiSlip($r),'kasbonList'=>$this->daftarKasbon($request->user()->id,$r->employee_id)]);
 }
 public function update(Request $request, int $slip){
 $rules=['keterangan'=>'nullable|string|max:2000','versi'=>'required|string|size:64'];
 foreach(self::INCOME+self::DEDUCTION as $key=>$label) $rules[$key]='required|integer|min:0|max:999999999999';
 $d=$request->validate($rules);
 $versi=$d['versi']; unset($d['versi']);
 $d['bruto']=array_sum(array_intersect_key($d,self::INCOME));
 $d['total_potongan']=array_sum(array_intersect_key($d,self::DEDUCTION));
 if($d['bruto']<=0 || $d['total_potongan']>$d['bruto']) throw ValidationException::withMessages(['gaji_pokok'=>'Penghasilan harus positif dan potongan tidak boleh melebihi penghasilan.']);
 $d['neto']=$d['bruto']-$d['total_potongan'];
 DB::transaction(function()use($request,$slip,$d,$versi){
 $r=PembukuanSlipGaji::where('user_id',$request->user()->id)->lockForUpdate()->findOrFail($slip);
 abort_unless($r->status==='belum_dibayar',409,'Slip gaji sudah terkunci.');
 if(!hash_equals($this->versiSlip($r),$versi)) throw ValidationException::withMessages(['versi'=>'Data telah berubah. Buka ulang halaman Edit sebelum menyimpan.']);
 $d['alokasi_kasbon']=$this->validasiKasbon($request,$r->employee_id,(int)$d['kasbon']);
 $r->update($d);
 },5);
 return redirect()->route('pembukuan.slip-gaji.show',$slip)->with('success','Perubahan slip gaji berhasil disimpan.');
 }
 private function akunPembayaran(){
 return \App\Models\PembukuanAkun::whereIn('kode_akun',['1110','1120'])->where('is_active',true)->where('is_posting',true)->where('kelompok_akun','aset')->where('saldo_normal','debit');
 }
 public function pembayaran(Request $request,int $slip){
 $r=PembukuanSlipGaji::where('user_id',$request->user()->id)->findOrFail($slip);
 abort_unless($r->status==='belum_dibayar',409,'Slip gaji sudah terkunci.');
 $akun=$this->akunPembayaran()->orderBy('kode_akun')->get();
 return response()->view('pembukuan.slip-gaji.pembayaran',['r'=>$r,'akun'=>$akun,'versi'=>$this->versiSlip($r)])->header('Cache-Control','private, no-store');
 }
 private function prosesPembayaran(Request $request,int $slip,bool $simpan){
 return DB::transaction(function()use($request,$slip,$simpan){
 $user=$request->user();
 \App\Models\PembukuanAkun::query()->orderBy('id')->lockForUpdate()->firstOrFail();
 $r=PembukuanSlipGaji::where('user_id',$user->id)->lockForUpdate()->findOrFail($slip);
 abort_unless($r->status==='belum_dibayar',409,'Slip gaji sudah dibayar atau terkunci.');
 $d=$request->validate(['versi'=>'required|string|size:64','tanggal'=>'required|date_format:Y-m-d|in:'.now()->toDateString().'|after_or_equal:'.sprintf('%04d-%02d-01',$r->tahun,$r->bulan),'metode'=>'required|in:tunai,transfer_bank','akun_id'=>'required|integer','referensi'=>'nullable|string|max:150','keterangan'=>'nullable|string|max:2000']);
 $tolak=static function($pesan){throw ValidationException::withMessages(['akun_id'=>$pesan]);};
 if(!hash_equals($this->versiSlip($r),$d['versi'])) $tolak('Slip berubah. Buka ulang form pembayaran.');
 if($r->pph21 || $r->bpjs || $r->potongan) $tolak('Pemetaan akun potongan selain kasbon belum tersedia.');
 $bruto=0;foreach(self::INCOME as $key=>$label)$bruto+=(int)$r->$key;
 if($bruto!==(int)$r->bruto || (int)$r->total_potongan!==(int)$r->kasbon || $bruto-(int)$r->kasbon!==(int)$r->neto || $r->neto<=0) $tolak('Ringkasan gaji tidak valid atau gaji bersih nol.');
 $akun=$this->akunPembayaran()->where('kode_akun',$d['metode']==='tunai'?'1110':'1120')->lockForUpdate()->find($d['akun_id']);
 if(!$akun)$tolak('Akun aktif harus sesuai metode pembayaran.');
 $beban=\App\Models\PembukuanAkun::where('kode_akun','5100')->where('kelompok_akun','beban')->where('saldo_normal','debit')->where('is_active',true)->where('is_posting',true)->lockForUpdate()->first();
 if(!$beban)$tolak('Akun beban gaji tidak tersedia.');
 $saldo=app(\App\Services\PembukuanLaporanJurnalService::class)->bukuBesar($akun,$d['tanggal'],$d['tanggal'])['saldoAkhir'];
 if(bccomp($saldo,(string)$r->neto,2)<0)$tolak('Saldo akun sumber dana tidak mencukupi.');
 $alokasi=$r->alokasi_kasbon??[]; $ids=[];$sum=0;$pelunasan=[];$akunPiutang=null;
 foreach($alokasi as $a){
 $id=(int)($a['piutang_id']??0);$n=$a['nominal']??0;
 if($id<=0 || !is_int($n) || $n<=0 || isset($ids[$id]))$tolak('Alokasi kasbon tidak valid.');
 $ids[$id]=true;$sum+=$n;
 $p=\App\Models\PembukuanPiutang::where('user_id',$user->id)->where('employee_id',$r->employee_id)->whereHas('akun',fn($q)=>$q->where('kode_akun','1850')->where('is_active',true)->where('is_posting',true)->where('saldo_normal','debit')->where('kelompok_akun','aset'))->lockForUpdate()->find($id);
 if(!$p || $p->tanggal_piutang->format('Y-m-d')>$d['tanggal'])$tolak('Kasbon tidak sesuai karyawan atau tanggal.');
 $awal=\App\Models\PembukuanTransaksi::where('sumber_kunci','piutang:'.$id.':buat')->where('status','aktif')->first();
 if(!$awal || bccomp((string)$awal->jurnal()->where('akun_id',$p->akun_id)->sum('debit'),$p->nominal_piutang,2)!==0)$tolak('Jurnal awal kasbon belum direkonsiliasi.');
 $total=(string)$p->penerimaan()->sum('nominal_penerimaan');$sisa=bcsub($p->nominal_piutang,$total,2);
 if(bccomp((string)$n,$sisa,2)>0)$tolak('Potongan melebihi sisa kasbon.');
 if($akunPiutang!==null && $akunPiutang!==$p->akun_id)$tolak('Akun kasbon tidak konsisten.');
 $akunPiutang=$p->akun_id;$pelunasan[]=[$p,$n,$total,$sisa];
 }
 if($sum!==(int)$r->kasbon)$tolak('Hubungkan seluruh potongan kasbon melalui Edit Slip Gaji.');
 if(!$simpan)return response()->view('pembukuan.slip-gaji.pembayaran',['r'=>$r,'akun'=>$this->akunPembayaran()->orderBy('kode_akun')->get(),'versi'=>$this->versiSlip($r),'d'=>$d,'terperiksa'=>true])->header('Cache-Control','private, no-store');
 $j=[['akun_id'=>$beban->id,'debit'=>(string)$r->bruto,'kredit'=>'0'],['akun_id'=>$akun->id,'debit'=>'0','kredit'=>(string)$r->neto]];
 if($sum>0)$j[]=['akun_id'=>$akunPiutang,'debit'=>'0','kredit'=>(string)$sum];
 $trx=app(\App\Services\PembukuanJurnalService::class)->catat(['request_id'=>(string)\Illuminate\Support\Str::uuid(),'jenis_transaksi'=>'pengeluaran','tanggal_transaksi'=>$d['tanggal'],'nama_pihak'=>$r->nama_karyawan,'uraian'=>'Pembayaran slip gaji '.$r->nomor_slip,'nomor_referensi'=>$r->nomor_slip,'keterangan'=>$d['keterangan']??null],$j,$user,['sumber_modul'=>'slip_gaji','sumber_id'=>$r->id,'sumber_kunci'=>'slip-gaji:'.$r->id.':bayar']);
 $hasil=[];
 foreach($pelunasan as [$p,$n,$total,$sisa]){
 $ref=$r->nomor_slip;$ket='Potongan gaji; jurnal '.$trx->nomor_transaksi.' (nonkas)';
 $terima=\App\Models\PembukuanPiutangPenerimaan::create(['piutang_id'=>$p->id,'request_id'=>(string)\Illuminate\Support\Str::uuid(),'request_hash'=>hash('sha256',json_encode([$r->id,$p->id,$n,$trx->id])),'tanggal_penerimaan'=>$d['tanggal'],'nominal_penerimaan'=>$n,'nomor_referensi'=>$ref,'keterangan'=>$ket,'user_id'=>$user->id]);
 $akhir=bcsub($sisa,(string)$n,2);
 \App\Models\PembukuanPiutangRiwayat::create(['piutang_id'=>$p->id,'jenis_aktivitas'=>'penerimaan','data_sebelum'=>$p->getAttributes()+['total_penerimaan'=>$total,'sisa_piutang'=>$sisa,'status_pelunasan'=>bccomp($total,'0',2)>0?'dibayar_sebagian':'belum_dibayar'],'data_sesudah'=>$p->getAttributes()+['total_penerimaan'=>bcadd($total,(string)$n,2),'sisa_piutang'=>$akhir,'status_pelunasan'=>bccomp($akhir,'0',2)===0?'lunas':'dibayar_sebagian','penerimaan_baru'=>$terima->getAttributes(),'transaksi_id'=>$trx->id],'alasan'=>$ket,'user_id'=>$user->id,'nama_pengguna'=>$user->name,'created_at'=>now()]);
 $hasil[]=['piutang_id'=>$p->id,'penerimaan_id'=>$terima->id,'nominal'=>$n];
 }
 $r->update(['status'=>'dibayar','transaksi_pembayaran_id'=>$trx->id,'snapshot_pembayaran'=>['tanggal'=>$d['tanggal'],'metode'=>$d['metode'],'akun_id'=>$akun->id,'akun'=>$akun->kode_akun.' - '.$akun->nama_akun,'referensi'=>$d['referensi']??null,'keterangan'=>$d['keterangan']??null,'nomor_transaksi'=>$trx->nomor_transaksi,'user_id'=>$user->id,'nama_pengguna'=>$user->name,'waktu'=>now()->toDateTimeString(),'bruto'=>$bruto,'neto'=>(int)$r->neto,'pelunasan'=>$hasil]]);
 return redirect()->route('pembukuan.slip-gaji.show',$slip)->with('success','Pembayaran gaji berhasil dicatat beserta jurnal dan pelunasan kasbon.');
 },5);
 }
 public function periksaPembayaran(Request $request,int $slip){return $this->prosesPembayaran($request,$slip,false);}
 public function simpanPembayaran(Request $request,int $slip){return $this->prosesPembayaran($request,$slip,true);}
 public function create(Request $request){ $employees=Employee::where('tenant_id', app(\App\Services\Tenancy\EmployeeTenant::class)->resolve())->where('status','Aktif')->orderBy('nama')->get(['id','nama','jabatan']); return view('pembukuan.slip-gaji.create',['employees'=>$employees,'income'=>self::INCOME,'deduction'=>self::DEDUCTION,'kasbonList'=>$this->daftarKasbon($request->user()->id)]); }
 public function store(Request $request){
 $rules=['employee_id'=>'required|integer','bulan'=>'required|integer|min:1|max:12','tahun'=>'required|integer|min:1900|max:'.now()->year,'keterangan'=>'nullable|string|max:2000'];
 foreach(self::INCOME+self::DEDUCTION as $key=>$label) $rules[$key]='required|integer|min:0|max:999999999999';
 $d=$request->validate($rules); $d['bruto']=array_sum(array_intersect_key($d,self::INCOME)); $d['total_potongan']=array_sum(array_intersect_key($d,self::DEDUCTION));
 if($d['bruto']<=0 || $d['total_potongan']>$d['bruto']) throw ValidationException::withMessages(['gaji_pokok'=>'Penghasilan harus positif dan potongan tidak boleh melebihi penghasilan.']);
 if($d['tahun']==now()->year && $d['bulan']>now()->month) throw ValidationException::withMessages(['bulan'=>'Periode gaji belum dimulai.']);
 $d['neto']=$d['bruto']-$d['total_potongan'];
 try { DB::transaction(function()use($d,$request){
 $e=Employee::where('tenant_id', app(\App\Services\Tenancy\EmployeeTenant::class)->resolve())->where('status','Aktif')->lockForUpdate()->find($d['employee_id']);
 if(!$e) throw ValidationException::withMessages(['employee_id'=>'Karyawan aktif tidak ditemukan.']);
 $end=\Carbon\Carbon::create($d['tahun'],$d['bulan'],1)->endOfMonth();
 if($e->tanggal_masuk && $e->tanggal_masuk->gt($end)) throw ValidationException::withMessages(['bulan'=>'Periode mendahului tanggal masuk karyawan.']);
 $d['alokasi_kasbon']=$this->validasiKasbon($request,$e->id,(int)$d['kasbon']);
 PembukuanSlipGaji::create($d+['user_id'=>$request->user()->id,'nama_karyawan'=>$e->nama,'jabatan'=>$e->jabatan,'status'=>'belum_dibayar']);
 },5); } catch(UniqueConstraintViolationException $e){throw ValidationException::withMessages(['employee_id'=>'Slip karyawan untuk periode ini sudah tersedia.']);}
 return redirect()->route('pembukuan.slip-gaji',['bulan'=>$d['bulan'],'tahun'=>$d['tahun']])->with('success','Slip gaji berhasil disimpan.');
 }
}
