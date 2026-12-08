<?php
namespace App\Services\Akta;
final class AnggaranDasarAwalService {
 public function __construct(private TerbilangService $words=new TerbilangService()){}
 private function text(array $a,string $k):string { $v=$a[$k]??null;if(!is_string($v)||trim($v)==='')throw new \InvalidArgumentException('Data wajib: '.$k);return trim($v); }
 private function number(mixed $v):int {if(!is_string($v)&&!is_int($v))throw new \InvalidArgumentException('Angka tidak valid');$s=(string)$v;if(!preg_match('/^(?:[0-9]+|[0-9]{1,3}(?:\.[0-9]{3})+)$/D',$s))throw new \InvalidArgumentException('Format angka tidak valid');$s=ltrim(str_replace('.','',$s),'0');if($s===''||strlen($s)>15)throw new \InvalidArgumentException('Angka harus positif, maksimal 15 digit');return (int)$s;}
 private function countText(int $n):string{return number_format($n,0,',','.').' ('.$this->words->angka($n).')';}
 private function rupiah(int $n):string{return 'Rp. '.number_format($n,0,',','.').',- ('.$this->words->angka($n).' Rupiah)';}
 public function render(array $data):array {
 $t=require dirname(__DIR__,3).'/resources/akta-templates/pt-pmdn/pendirian/pasal-1-4.php';$p=$data['perseroan']??[];$m=$data['permodalan']??[];$blocks=[];
 $add=function(string $role,string $text)use(&$blocks){$blocks[]=['role'=>$role,'text'=>$text];};
 $head=function(int $n)use($add,$t){$add('article_title',$t['titles'][$n]);$add('article_number','Pasal '.$n);};
 $head(1);$add('paragraph','1. Perseroan Terbatas ini bernama :');$add('company_name',$this->text($p,'nama'));$add('paragraph','(selanjutnya dalam anggaran dasar ini cukup disingkat dengan “PERSEROAN”), berkedudukan di '.$this->text($p['kedudukan']??[],'nama').'.');$add('paragraph',$t['cabang']);
 $head(2);$duration=match($p['jangka_waktu']??null){'unlimited'=>'tidak terbatas lamanya','limited'=>$this->countText($this->number($p['tahun']??null)).' tahun',default=>throw new \InvalidArgumentException('Jangka waktu tidak valid')};$add('paragraph','Perseroan didirikan untuk jangka waktu '.$duration.', dan dimulai pada tanggal anggaran dasar ini disetujui oleh yang berwenang.');
 $head(3);$items=$data['kbli']??[];if(!is_array($items)||!count($items))throw new \InvalidArgumentException('KBLI wajib dipilih');$seen=[];$list=[];foreach($items as $k){$code=$this->text($k,'kode');if(!preg_match('/^[0-9]{5}$/D',$code)||isset($seen[$code]))throw new \InvalidArgumentException('Kode KBLI tidak valid atau duplikat');$seen[$code]=true;$list[]=[$code,$this->text($k,'judul'),$this->text($k,'uraian')];}
 $add('paragraph','1. Maksud dan tujuan Perseroan adalah berusaha dalam bidang :');foreach($list as $i=>$k)$add('list_item',($i+1).'. '.$k[1].' (KBLI '.$k[0].').');$add('paragraph','2. Untuk mencapai maksud dan tujuan tersebut di atas Perseroan dapat melaksanakan kegiatan usaha sebagai berikut:');foreach($list as $i=>$k)$add('list_item',($i+1).'. '.$k[2].' (KBLI '.$k[0].').');
 $a=$this->number($m['modal_dasar']??null);$n=$this->number($m['nominal_saham']??null);$s=$this->number($m['jumlah_saham_dasar']??null);$b=$this->number($m['modal_disetor']??null);$q=$this->number($m['jumlah_saham_disetor']??null);
 if($a%$n||intdiv($a,$n)!==$s||$b%$n||intdiv($b,$n)!==$q||$b>$a||$b*4<$a)throw new \InvalidArgumentException('Permodalan tidak konsisten');
 // Percentage is derived exactly, never rounded into a false statement.
 $num=$b*100;$whole=intdiv($num,$a);$rem=$num%$a;$digits='';while($rem&&strlen($digits)<12){$rem*=10;$digits.=intdiv($rem,$a);$rem%=$a;}
 $pct=$whole.($digits!==''?','.$digits:'');$pctWords=$this->words->angka($whole);if($digits!==''){$pctWords.=' koma';foreach(str_split($digits) as $digit)$pctWords.=' '.$this->words->angka((int)$digit);}
 $head(4);$add('paragraph','1. Modal Dasar Perseroan berjumlah '.$this->rupiah($a).' terbagi atas '.$this->countText($s).' saham, masing-masing saham bernilai nominal '.$this->rupiah($n).'.');
 $add('paragraph','2. Dari modal dasar tersebut telah ditempatkan dan disetor '.($rem?'':$pct.' % ('.$pctWords.' persen) atau ').'sejumlah '.$this->countText($q).' saham dengan nilai nominal seluruhnya sebesar '.$this->rupiah($b).' oleh Para Pendiri yang telah mengambil bagian saham dan rincian serta nilai nominal saham yang disebutkan pada akhir akta.');$add('paragraph',$t['simpanan']);
 return ['template_version'=>$t['version'],'blocks'=>$blocks,'review_required'=>true,'warnings'=>$rem?['Persentase berulang: redaksi memakai jumlah saham dan nominal eksak.']:[]];
 }
}
