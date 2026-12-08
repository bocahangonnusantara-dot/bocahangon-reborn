<?php
namespace App\Services\Akta;

final class MinutaReadinessService
{
    public function check(array $d, string $mode): array
    {
        if (!in_array($mode, ['tanpa_nomor','dengan_nomor'], true)) throw new \InvalidArgumentException('Mode tidak valid');
        $errors=[];
        $add=static function($section,$message) use (&$errors) { $errors[$section][]=$message; };
        $text=static fn($v)=>is_string($v)||is_int($v)?trim((string)$v):'';
        $arr=static fn($v)=>is_array($v)?$v:[];
        $date=static function($v) use ($text) { $s=$text($v); $x=\DateTimeImmutable::createFromFormat('!d-m-Y',$s); return $x && $x->format('d-m-Y')===$s ? $x:null; };
        $region=static fn($v)=>is_array($v)?$text($v['nama']??null):$text($v);
        $identity=static function($p,$section,$label) use ($add,$text,$date,$region,$arr) {
            $p=$arr($p); $w=$text($p['warga']??$p['kewarganegaraan']??null);
            foreach(['nama','pekerjaan','jalan'] as $k) if($text($p[$k]??null)==='') $add($section,"$label: $k wajib diisi.");
            if(!in_array($p['sapaan']??null,['Tuan','Nyonya','Nona'],true)) $add($section,"$label: sapaan belum valid.");
            if(!$text($p['lahir']??$p['tempat_lahir']??null)||!$date($p['tanggal']??$p['tanggal_lahir']??null)) $add($section,"$label: tempat/tanggal lahir belum valid.");
            foreach(['provinsi','kabupaten','kecamatan','desa'] as $k) if(!$region($p[$k]??null)) $add($section,"$label: $k belum diisi.");
            if(in_array($w,['Indonesia','WNI'],true)) { $id=$text($p['nik']??null); if(!preg_match('/^\d{16}$/D',$id)) $add($section,"$label: NIK harus 16 digit."); return 'nik:'.$id; }
            if(in_array($w,['Asing','WNA'],true)) { $id=$text($p['paspor']??null); if(!$id) $add($section,"$label: paspor wajib diisi."); return 'paspor:'.strtoupper($id); }
            $add($section,"$label: kewarganegaraan belum valid."); return '';
        };
        $h=$arr($d['kepala_akta']??null); $hari=null;
        if($mode==='dengan_nomor') {
            if(!$text($h['nomor']??null)) $add('02','Nomor akta wajib diisi.');
            $dt=$date($h['tanggal']??null);
            if(!$dt) $add('02','Tanggal akta tidak valid.'); else { $hari=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][(int)$dt->format('w')]; if($text($h['hari']??null)!=='' && $text($h['hari'])!==$hari) $add('02','Hari tidak sesuai tanggal.'); }
            if(!preg_match('/^(?:[01]\d|2[0-3])[:.][0-5]\d$/D',$text($h['pukul']??null))||!in_array($h['zona']??null,['WIB','WITA','WIT'],true)) $add('02','Pukul atau zona waktu tidak valid.');
        }
        $n=$arr($d['notaris']??null); foreach(['nama','kedudukan'] as $k) if(!$text($n[$k]??null)) $add('03',"Notaris: $k wajib diisi.");
        $people=[];$owners=[];$seen=[];
        $ps=$arr($d['penghadap']??null); if(count($ps)<2) $add('04','Minimal dua penghadap untuk formulir ini.');
        foreach($ps as $i=>$p) { $p=$arr($p); $label='Penghadap '.($i+1); $id=$text($p['id']??null); $key=$identity($p,'04',$label); if(!$id||isset($people[$id])||($key&&isset($seen[$key]))) $add('04',"$label: identitas duplikat atau referensi kosong."); $people[$id]=$p; $seen[$key]=true;
            $caps=$arr($p['kapasitas']??null); if(!$caps||count(array_filter($caps,static fn($c)=>!in_array($c,['self','individual','corporate'],true)))) $add('04',"$label: kapasitas belum valid."); if(in_array('self',$caps,true)) $owners[$id]=$key;
            $types=[]; foreach($arr($p['pihak_diwakili']??null) as $r) { $r=$arr($r); $kind=$r['jenis']??null; $rid='rep:'.$id.':'.$text($r['id']??null); $x=$arr($r['identitas']??null); $types[]=$kind;
                if(!in_array($kind,['individual','corporate'],true)||!in_array($kind,$caps,true)||!$text($r['dasar_kewenangan']??null)||!$text($r['nama']??null)||!$text($r['id']??null)) $add('04',"$label: perwakilan atau dasar kewenangan belum lengkap.");
                if($kind==='individual') { $owners[$rid]=$identity($x,'04',"$label — pihak diwakili"); $people[$rid]=$x; }
                elseif($kind==='corporate') { foreach(['nama','jenis','jalan'] as $k) if(!$text($x[$k]??null)) $add('04',"$label: badan hukum $k belum diisi."); foreach(['provinsi','kabupaten','kecamatan','desa'] as $k) if(!$region($x[$k]??null)) $add('04',"$label: wilayah badan hukum belum lengkap."); if(!$text($r['jabatan']??null)||!$arr($x['dokumen_pendirian']??null)) $add('04',"$label: jabatan atau dokumen pendirian belum lengkap."); $owners[$rid]='corporate:'.strtolower($text($x['nama']??null)); }
            } foreach(['individual','corporate'] as $k) if(in_array($k,$caps,true)&&!in_array($k,$types,true)) $add('04',"$label: pihak diwakili belum diisi.");
        }
        $p=$arr($d['perseroan']??null); if(!$text($p['nama']??null)||!$region($p['provinsi']??null)||!$region($p['kedudukan']??null)) $add('05','Nama dan kedudukan perseroan wajib lengkap.');
        if(!in_array($p['jangka_waktu']??null,['limited','unlimited'],true)||(($p['jangka_waktu']??null)==='limited'&&!preg_match('/^[1-9]\d*$/D',$text($p['tahun']??null)))) $add('05','Jangka waktu belum valid.');
        $codes=[]; foreach($arr($d['kbli']??null) as $r) { $r=$arr($r); $c=$text($r['kode']??null); if(!preg_match('/^\d{5}$/D',$c)||isset($codes[$c])||!$text($r['judul']??null)||!$text($r['uraian']??null)) $add('06','Snapshot KBLI belum lengkap atau duplikat.'); $codes[$c]=true; } if(!$codes) $add('06','Pilih minimal satu KBLI.');
        // Exact integer arithmetic; no floating point or trusting computed UI totals.
        $num=static function($v) use ($text) { $s=$text($v); if(!preg_match('/^(?:\d+|\d{1,3}(?:\.\d{3})+)$/D',$s)) return null; return ltrim(str_replace('.','',$s),'0')?:'0'; };
        $m=$arr($d['permodalan']??null); $a=$num($m['modal_dasar']??null); $u=$num($m['nominal_saham']??null); $b=$num($m['jumlah_saham_dasar']??null); $paid=$num($m['modal_disetor']??null); $count=$num($m['jumlah_saham_disetor']??null);
        $pct=str_replace(',','.',$text($m['persen_disetor']??null)); $ok=preg_match('/^\d{1,3}(?:\.\d{1,2})?$/D',$pct);
        if(!extension_loaded('bcmath')) throw new \RuntimeException('BCMath wajib aktif.');
        if(!$a||!$u||!$b||!$paid||!$count||!$ok||bccomp($pct,'25',2)<0||bccomp($pct,'100',2)>0||bcmul($u,$b,0)!==$a||bcmul($u,$count,0)!==$paid||bccomp(bcmul($a,$pct,2),bcmul($paid,'100',2),2)!==0) $add('07','Permodalan tidak konsisten.');
        $sum='0';$holders=[]; foreach($arr($d['pemegang_saham']??null) as $r) { $r=$arr($r); $id=$text($r['penghadap_id']??null); $key=$owners[$id]??''; $qty=$num($r['jumlah_saham']??null); if(!$key||isset($holders[$key])||!$qty) $add('08','Pemegang saham tidak valid atau duplikat.'); $holders[$key]=true; if($qty!==null) { $sum=bcadd($sum,$qty,0); if($u!==null&&$num($r['nilai']??null)!==bcmul($qty,$u,0)) $add('08','Nilai saham tidak sesuai.'); } } if(count($holders)<2||$sum!==$count) $add('08','Minimal dua pemegang saham dan total saham harus sesuai modal disetor.');
        $board=$arr($d['pengurus']??null);$used=[]; foreach(['direksi'=>'Direktur','komisaris'=>'Komisaris'] as $k=>$role) { $rows=$arr($board[$k]??null); $lead=0; if(!$rows) $add('09',"Minimal satu $role."); foreach($rows as $r) { $r=$arr($r); $id=$text($r['penghadap_id']??null); $source=$r['sumber_identitas']??($id==='other'?'manual':'penghadap'); $x=match($source){'penghadap'=>!str_starts_with($id,'rep:')?($people[$id]??[]):[], 'diwakili'=>str_starts_with($id,'rep:')?($people[$id]??[]):[], 'manual','database'=>$id==='other'?$arr($r['identitas_lain']??null):[],default=>[]}; if($source==='database'&&!$text($r['klien_id']??null)) $add('09','Referensi klien pengurus belum lengkap.'); $key=$identity($x,'09',$role); if($key&&isset($used[$key])) $add('09','Identitas pengurus duplikat.'); $used[$key]=true; $j=$r['jabatan']??null; if(!in_array($j,['Presiden '.$role,'Wakil Presiden '.$role,$role.' Utama','Wakil '.$role.' Utama',$role.' Independen',$role,'Wakil '.$role],true)) $add('09','Jabatan pengurus tidak valid.'); if($j===$role.' Utama') $lead++; } if(count($rows)>1&&$lead!==1) $add('09',"Harus tepat satu $role Utama."); }
        $w=$arr($d['saksi']??null); $ids=[];$keys=[]; if(count($w)!==2) $add('10','Harus dua saksi.'); foreach($w as $r) { $r=$arr($r); $id=$text($r['karyawan_id']??null); $key=$identity($r,'10','Saksi'); if(!$id||isset($ids[$id])||isset($keys[$key])) $add('10','Saksi harus berbeda dan terpilih.'); $ids[$id]=true;$keys[$key]=true; }
        $p=$arr($d['penutup_akta']??null); if(!$text($p['tempat']??null)||!in_array($p['pembacaan']??null,['read','exception'],true)) $add('11','Tempat dan pilihan pembacaan wajib diisi.');
        return ['ready'=>!$errors,'mode'=>$mode,'hari'=>$hari,'errors'=>$errors,'warnings'=>($p['pembacaan']??null)==='exception'?['Verifikasi syarat pengecualian pembacaan sebelum pelaksanaan akta.']:[]];
    }
}
