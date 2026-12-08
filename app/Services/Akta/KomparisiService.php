<?php
namespace App\Services\Akta;
final class KomparisiService {
 public function __construct(private TerbilangService $words=new TerbilangService()){}
 public function wajib(array $a,string $k): string {$v=$a[$k]??null;if(!is_string($v)||trim($v)==='')throw new \InvalidArgumentException('Isian wajib: '.$k);return trim($v);}
 private function wilayah(array $a,string $k): string {return $this->wajib(is_array($a[$k]??null)?$a[$k]:['nama'=>$a[$k]??null],'nama');}
 private function prefiks(string $nama,string $prefix): string {return preg_match('/^'.preg_quote($prefix,'/').'\s+/iu',$nama)?$nama:$prefix.' '.$nama;}
 public function alamat(array $a): string {
  $jalan=preg_replace('/\bNo\.\s*(?=\d)/iu','Nomor ',$this->wajib($a,'jalan'));
  $desa=$this->wilayah($a,'desa');$jenis=is_array($a['desa']??null)?($a['desa']['jenis']??''):'';
  if(in_array($jenis,['Desa','Kelurahan'],true)&&!preg_match('/^(Desa|Kelurahan)\s+/iu',$desa))$desa=$jenis.' '.$desa;
  return implode(', ',[$jalan,'Rukun Tetangga '.$this->wajib($a,'rt'),'Rukun Warga '.$this->wajib($a,'rw'),$desa,$this->prefiks($this->wilayah($a,'kecamatan'),'Kecamatan'),$this->wilayah($a,'kabupaten'),$this->prefiks($this->wilayah($a,'provinsi'),'Provinsi')]);
 }
 public function namaAkta(array $p): string {
  $nama=$this->wajib($p,'nama');
  $map=['Drs'=>'Doktorandus','Dra'=>'Doktoranda','SH'=>'Sarjana Hukum','S.H'=>'Sarjana Hukum','M.Kn'=>'Magister Kenotariatan','MKn'=>'Magister Kenotariatan','SE'=>'Sarjana Ekonomi','S.E'=>'Sarjana Ekonomi'];
  $pattern='/\b('.implode('|',array_map(fn($v)=>preg_quote($v,'/'),array_keys($map))).')\.?(?=\s|,|$)/iu';
  $expand=function($v)use($map,$pattern){return preg_replace_callback($pattern,function($m)use($map){foreach($map as $k=>$label)if(strcasecmp($k,$m[1])===0)return $label;return $m[0];},$v);};
  $parts=preg_split($pattern,$nama,-1,PREG_SPLIT_DELIM_CAPTURE);$out='';
  foreach($parts as $i=>$part){if($i%2===0)$out.=mb_strtoupper($part,'UTF-8');else{foreach($map as $k=>$label)if(strcasecmp($k,$part)===0){$out.=$label;break;}}}
  if(!empty($p['gelar'])&&is_string($p['gelar']))$out.=', '.$expand(trim($p['gelar']));
  return trim($out);
 }
 public function orang(array $p): string {
  $nama=$this->namaAkta($p);$tgl=$this->wajib($p,'tanggal');$w=$this->wajib($p,'warga');
  if(!in_array($w,['Indonesia','Asing'],true))throw new \InvalidArgumentException('Kewarganegaraan tidak valid.');
  if($w==='Indonesia'){$nik=$this->wajib($p,'nik');if(!preg_match('/^\d{16}$/D',$nik))throw new \InvalidArgumentException('NIK tidak valid.');$id='Pemegang Kartu Tanda Penduduk (KTP) dengan Nomor Induk Kependudukan (NIK) : '.$nik;}else{$id='pemegang paspor nomor '.$this->wajib($p,'paspor');}
  $sapaan=$this->wajib($p,'sapaan');if(!in_array($sapaan,['Tuan','Nyonya','Nona'],true))throw new \InvalidArgumentException('Sapaan tidak valid.');
  return $sapaan.' '.$nama.', lahir di '.$this->wajib($p,'lahir').', pada tanggal '.$tgl.' ('.$this->words->tanggal($tgl).'), '.($w==='Indonesia'?'Warga Negara Indonesia':'Warga Negara Asing').', '.$this->wajib($p,'pekerjaan').', bertempat tinggal di '.$this->alamat($p).', '.$id.'.';
 }
 public function perwakilan(array $r): string {
  $i=$r['identitas']??[];$dasar=$this->wajib($r,'dasar_kewenangan');
  if(($r['jenis']??null)==='individual')return 'Dalam hal ini bertindak untuk dan atas nama '.rtrim($this->orang($i),'.').', berdasarkan kewenangan yang dinyatakan dalam '.rtrim($dasar,'.').'.';
  if(($r['jenis']??null)!=='corporate')throw new \InvalidArgumentException('Jenis perwakilan tidak valid.');
  $docs=[];foreach($i['dokumen_pendirian']??[] as $doc){$k=$doc['jenis_dokumen']??'';if(isset($docs[$k]))throw new \InvalidArgumentException('Dokumen pendirian ganda.');$docs[$k]=$doc;}
  $akta=$docs['akta_pendirian']??[];$sk=$docs['sk_pendirian']??[];
  if(($i['jenis']??'')!=='PT')throw new \InvalidArgumentException('Redaksi badan selain PT belum disetujui.');
  $at=$this->wajib($akta,'tanggal');$st=$this->wajib($sk,'tanggal');$this->words->date($at);$this->words->date($st);
  $s='Menurut keterangannya dalam melakukan tindakan hukum dalam akta ini bertindak dalam jabatannya selaku '.$this->wajib($r,'jabatan').' dari Perseroan Terbatas '.mb_strtoupper($this->wajib($i,'nama'),'UTF-8').', berkedudukan di '.$this->wilayah($i,'kabupaten').', yang anggaran dasarnya dimuat dalam akta pendirian Nomor '.$this->wajib($akta,'nomor').', tanggal '.$at.' ('.$this->words->tanggal($at).'), yang dibuat di hadapan '.$this->namaAkta(['nama'=>$this->wajib($akta,'nama_notaris')]).', Notaris di '.$this->wajib($akta,'wilayah_kerja').', dengan SK pengesahan tertanggal '.$st.' ('.$this->words->tanggal($st).') Nomor '.$this->wajib($sk,'nomor').'.';
  $s.=' Beralamat di '.$this->alamat($i).'.';
  foreach($i['akta_perubahan']??[] as $a){$t=$this->wajib($a,'tanggal_akta');$this->words->date($t);$s.=' Akta perubahan nomor '.$this->wajib($a,'nomor_akta').', tanggal '.$t.', dibuat di hadapan '.$this->wajib($a,'nama_notaris').'.';foreach(['sk'=>'SK','sp'=>'Surat penerimaan pemberitahuan'] as $k=>$label){if(!empty($a[$k.'_nomor'])||!empty($a[$k.'_tanggal'])){$t=$this->wajib($a,$k.'_tanggal');$this->words->date($t);$s.=' '.$label.' nomor '.$this->wajib($a,$k.'_nomor').', tanggal '.$t.'.';}}}
  return $s.' Kewenangan perwakilan tersebut berdasarkan '.rtrim($dasar,'.').'.';
 }
 public function render(array $p,string $tempat): array {$out=[$this->orang($p)];if(($p['sementara']??'')==='Ya')$out[]='Untuk sementara berada di '.$tempat.'.';$caps=$p['kapasitas']??[];if(!$caps)throw new \InvalidArgumentException('Kapasitas belum dipilih.');if(in_array('self',$caps,true)&&count($caps)>1)$out[]='Dalam hal ini bertindak untuk diri sendiri.';foreach(['individual','corporate'] as $kind){$rows=array_filter($p['pihak_diwakili']??[],fn($r)=>($r['jenis']??null)===$kind);if(in_array($kind,$caps,true)!==!empty($rows))throw new \InvalidArgumentException('Kapasitas dan perwakilan tidak konsisten.');foreach($rows as $r)$out[]=$this->perwakilan($r);}return $out;}
}
