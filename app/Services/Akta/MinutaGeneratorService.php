<?php
namespace App\Services\Akta;
final class MinutaGeneratorService
{
    public function render(array $snapshot, string $mode): array
    {
        $d = $snapshot;
        if (is_string($d['kepala_akta']['pukul'] ?? null)) $d['kepala_akta']['pukul'] = str_replace('.', ':', $d['kepala_akta']['pukul']);
        $result = ['mode'=>$mode,'ready'=>false,'review_required'=>true,'blocks'=>[],'errors'=>[],'warnings'=>[],'template_manifest'=>[]];
        $check = (new MinutaReadinessService())->check($d,$mode);
        $result['warnings'] = $check['warnings'];
        $words = new TerbilangService();
        $head = $d['kepala_akta']['tanggal'] ?? '';
        $reference = null;
        try { if (is_string($head) && $head !== '') $reference = $words->date($head); } catch (\InvalidArgumentException $e) {}
        foreach ($d['penghadap'] ?? [] as $p) foreach ($p['pihak_diwakili'] ?? [] as $r) {
            if (($r['jenis'] ?? '') !== 'corporate') continue;
            $dates = [];
            foreach ($r['identitas']['dokumen_pendirian'] ?? [] as $doc) {
                try { $dates[$doc['jenis_dokumen']] = $words->date($doc['tanggal'] ?? ''); } catch (\InvalidArgumentException $e) {}
            }
            if (isset($dates['akta_pendirian'], $dates['sk_pendirian']) && $dates['sk_pendirian'] < $dates['akta_pendirian']) $result['warnings'][] = 'Review kronologi: SK pengesahan mendahului akta pendirian.';
            foreach ($r['identitas']['akta_perubahan'] ?? [] as $doc) {
                foreach (['tanggal_akta','sk_tanggal','sp_tanggal'] as $key) {
                    if (empty($doc[$key])) continue;
                    try { $dates[] = $words->date($doc[$key]); } catch (\InvalidArgumentException $e) {}
                }
            }
            foreach ($dates as $date) if ($reference && $date > $reference) { $result['warnings'][] = 'Review kronologi: dokumen badan hukum bertanggal setelah tanggal akta pada draft.'; break; }
        }
        $result['warnings'] = array_values(array_unique($result['warnings']));
        if (!$check['ready']) { $result['errors']=$check['errors']; return $result; }
        $parts = [
            'kepala-komparisi'=>fn()=>(new KepalaAktaService())->render($d,$mode),
            'pasal-1-4'=>fn()=>(new AnggaranDasarAwalService())->render($d),
            'pasal-5-20'=>fn()=>(new AnggaranDasarLanjutanService())->render($d),
            'penutup'=>fn()=>(new PenutupAktaService())->render($d),
        ];
        $blocks=[];
        foreach ($parts as $name=>$render) {
            try { $part=$render(); } catch (\InvalidArgumentException $e) { $result['errors'][$name]=[$e->getMessage()]; return $result; }
            $result['warnings']=array_values(array_unique(array_merge($result['warnings'],$part['warnings']??[])));
            $path=dirname(__DIR__,3).'/resources/akta-templates/pt-pmdn/pendirian/'.$name.'.php';
            $result['template_manifest'][$name]=['version'=>$part['template_version']??null,'sha256'=>hash_file('sha256',$path)];
            foreach ($part['blocks'] as $block) {
                if (!is_string($block['role']??null)||!is_string($block['text']??null)) throw new \LogicException('Invalid block');
                if ($name==='penutup' && $block['role']==='paragraph' && in_array(trim($block['text']),['Dilangsungkan dengan','- Dilangsungkan dengan'],true)) { $result['warnings'][]='Renvoi belum dikonfirmasi; lengkapi pada minuta sesuai kejadian sebenarnya.'; }
                if ($block['role']!=='blank' && trim($block['text'])==='') throw new \LogicException('Empty block');
                $blocks[]=$block;
            }
        }
        $numbers=array_column(array_filter($blocks,fn($b)=>$b['role']==='article_number'),'text');
        if ($numbers!==array_map(fn($n)=>'Pasal '.$n,range(1,20))) throw new \LogicException('Article order invalid');
        $result['blocks']=$blocks; $result['ready']=true;
        return $result;
    }
}
