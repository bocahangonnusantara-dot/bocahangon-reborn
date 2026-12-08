<?php
namespace App\Services\Akta;
final class KepalaAktaService {
 public function __construct(private TerbilangService $words=new TerbilangService(),private KomparisiService $komparisi=new KomparisiService()){}
 public function render(array $data,string $mode): array {
  if(!in_array($mode,['tanpa_nomor','dengan_nomor'],true))throw new \InvalidArgumentException('Mode tidak valid.');
  $tpl=require dirname(__DIR__,3).'/resources/akta-templates/pt-pmdn/pendirian/kepala-komparisi.php';
  $h=$data['kepala_akta']??[];$n=$data['notaris']??[];$k=$this->komparisi;$tempat=$k->wajib($n,'kedudukan');
  $blocks=[];$add=function(string $role,string $text)use(&$blocks){$blocks[]=['role'=>$role,'text'=>$text];};
  foreach($tpl['judul'] as $t)$add('title',$t);$add('title',$k->wajib($data['perseroan']??[],'nama'));
  if($mode==='tanpa_nomor'){$add('number','Nomor :');$add('date','Pada hari ini,');$add('blank','');$add('time','Pukul :');$add('blank','');}else{$no=$k->wajib($h,'nomor');$tgl=$k->wajib($h,'tanggal');$p=$k->wajib($h,'pukul');$z=$k->wajib($h,'zona');$add('number','Nomor : '.(str_ends_with($no,'.-')?$no:$no.'.-'));$add('date','Pada hari ini, '.$this->words->hari($tgl).', tanggal '.$tgl.' ('.$this->words->tanggal($tgl).').');$add('time','Pukul : '.str_replace(':','.',$p).' '.$z.' ('.$this->words->waktu($p,$z).').');}
  $add('notaris',sprintf($tpl['notaris'],$k->namaAkta($n),$tempat));$ps=$data['penghadap']??[];if(count($ps)<2)throw new \InvalidArgumentException('Penghadap minimal dua untuk template ini.');foreach(array_values($ps) as $idx=>$person){foreach($k->render($person,$tempat) as $j=>$line)$add($j===0?'penghadap':'kapasitas',($j===0?($idx+1).'. ':'').$line);}
  $add('pengenalan',$tpl['pengenalan']);$add('premis',$tpl['premis']);return ['template_version'=>$tpl['version'],'mode'=>$mode,'blocks'=>$blocks,'review_required'=>true];
 }
}
