<?php
namespace App\Services\Akta;
final class TerbilangService {
 public function angka(int $n): string {
  if($n<0) throw new \InvalidArgumentException('Angka negatif.');
  $a=['nol','satu','dua','tiga','empat','lima','enam','tujuh','delapan','sembilan','sepuluh','sebelas'];
  if($n<12)return $a[$n];
  if($n<20)return $a[$n-10].' belas';
  foreach([1000000000000000=>'kuadriliun',1000000000000=>'triliun',1000000000=>'miliar',1000000=>'juta',1000=>'ribu',100=>'ratus',10=>'puluh'] as $v=>$label){if($n<$v)continue;$q=intdiv($n,$v);$r=$n%$v;$s=$q===1&&$v===1000?'seribu':($q===1&&$v===100?'seratus':$this->angka($q).' '.$label);return $s.($r?' '.$this->angka($r):'');}
  throw new \LogicException('Angka tidak didukung.');
 }
 public function date(string $s): \DateTimeImmutable { $d=\DateTimeImmutable::createFromFormat('!d-m-Y',$s);if(!$d||$d->format('d-m-Y')!==$s)throw new \InvalidArgumentException('Tanggal tidak valid.');return $d; }
 public function tanggal(string $s): string {$d=$this->date($s);$m=['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];return $this->angka((int)$d->format('j')).' '.$m[(int)$d->format('n')-1].' '.$this->angka((int)$d->format('Y'));}
 public function hari(string $s): string {return ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][(int)$this->date($s)->format('w')];}
 public function waktu(string $s,string $zona): string {if(!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D',$s)||!isset(['WIB'=>1,'WITA'=>1,'WIT'=>1][$zona]))throw new \InvalidArgumentException('Waktu tidak valid.');[$h,$m]=array_map('intval',explode(':',$s));return $this->angka($h).($m?' lewat '.$this->angka($m).' menit':'').' Waktu Indonesia Bagian '.['WIB'=>'Barat','WITA'=>'Tengah','WIT'=>'Timur'][$zona];}
}
