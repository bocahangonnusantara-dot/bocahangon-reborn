<?php
namespace App\Services\Akta;
final class MinutaWordFormatterService {
 public function lines(string $text,int $width): array {
  if($width<20) throw new \InvalidArgumentException('Width too small');
  $text=preg_replace('/Rp\.\s+(?=\d)/u',"Rp.\u{00A0}",$text);$words=preg_split('/[ \t\r\n]+/u',trim($text),-1,PREG_SPLIT_NO_EMPTY);$out=[];$line='';
  foreach($words as $word){if(mb_strlen($word)>$width)throw new \RuntimeException('Token exceeds line capacity: '.$word);$next=$line===''?$word:$line.' '.$word;if(mb_strlen($next)>$width){$out[]=$line;$line=$word;}else $line=$next;}
  if($line!=='')$out[]=$line;return $out;
 }
 public function plan(array $blocks,string $mode): array {
  $out=[];$inArticle=false;
  foreach($blocks as $b){$r=$b['role'];$t=$b['text'];if($r==='article_number')$inArticle=true;
   $center=in_array($r,['title','heading','article_title','article_number','number'],true);
   $blank=$r==='blank'||$t==='';$headBlank=$mode==='tanpa_nomor'&&in_array($r,['date','time'],true);
   if(in_array($r,['title','article_title'],true))$t=mb_strtoupper($t,'UTF-8');
   $indent=0;$hang=0;
   if(!$center&&!$blank&&!$headBlank){if($r==='shareholder'){$indent=3;$hang=3;}elseif(preg_match('/^\d+\.\s/u',$t))$hang=3;elseif(preg_match('/^[a-z]\.\s/u',$t)){$indent=3;$hang=3;}elseif(preg_match('/^-\s/u',$t)){$indent=6;$hang=2;}elseif($r==='kapasitas')$indent=3;}
   $width=55-$indent-$hang;if($r==='article_title')$width-=4;$lines=$blank?['']:$this->lines($t,$width);
   foreach($lines as $i=>$line){$left=$indent+($i>0?$hang:0);$fill=(!$center&&!$blank&&!$headBlank&&!in_array(trim($t),['Dilangsungkan dengan','- Dilangsungkan dengan'],true))?str_repeat('-',max(0,55-$left-mb_strlen($line))):'';
    if(in_array($r,['article_title','article_number'],true)||($r==='heading'&&$t==='DEMIKIAN AKTA INI')){ $remaining=max(0,55-mb_strlen($line)-2); $prefix=str_repeat('-',intdiv($remaining,2)).' '; $fill=' '.str_repeat('-',$remaining-intdiv($remaining,2)); }else{$prefix='';}
    $out[]=['prefix'=>$prefix,'role'=>$r,'text'=>$line,'fill'=>$fill,'indent'=>$left,'center'=>$center,'bold'=>$center,'keep'=>$center&&$r!=='number'];}
  }return $out;
 }
 public function write(array $result,array $snapshot,string $path): void {
  if(empty($result['ready'])||!empty($result['errors']))throw new \RuntimeException('Generator not ready');
  $word=new \PhpOffice\PhpWord\PhpWord();$word->setDefaultFontName('Courier New');$word->setDefaultFontSize(12);
  $section=$word->addSection(['paperSize'=>'A4','orientation'=>'portrait','marginLeft'=>3402,'marginRight'=>567,'marginTop'=>1020,'marginBottom'=>1247,'footerHeight'=>567]);
  $names=[];$add=function($v)use(&$names){if(is_string($v)&&trim($v)!=='')$names[]=trim($v);};$add($snapshot['notaris']['nama']??null);$add($snapshot['perseroan']['nama']??null);
  foreach(['penghadap','saksi'] as $group)foreach($snapshot[$group]??[] as $p){$add($p['nama']??null);foreach($p['pihak_diwakili']??[] as $rep)$add($rep['identitas']['nama']??null);}
  foreach(['direksi','komisaris'] as $group)foreach($snapshot['pengurus'][$group]??[] as $p)$add($p['identitas_lain']['nama']??null);
  $names=array_unique($names);usort($names,fn($a,$b)=>strlen($b)<=>strlen($a));$pattern=$names?'/(?<![\pL\pN])('.implode('|',array_map(fn($n)=>preg_quote($n,'/'),$names)).')(?![\pL\pN])/iu':null;
  $k=new KomparisiService();
  foreach(['penghadap','saksi'] as $group)foreach($snapshot[$group]??[] as $p){$add($k->namaAkta($p));}
  $add($k->namaAkta($snapshot['notaris']??[]));
  $names=array_unique($names);usort($names,fn($a,$b)=>strlen($b)<=>strlen($a));$pattern=$names?'/(?<![\pL\pN])('.implode('|',array_map(fn($n)=>preg_quote($n,'/'),$names)).')(?![\pL\pN])/iu':null;
  $font=['name'=>'Courier New','size'=>12];
  $base=['spaceBefore'=>0,'spaceAfter'=>0,'spacing'=>480,'spacingLineRule'=>'exact'];
  $emit=function($run,string $text,bool $bold=false)use($pattern,$font){
   $parts=$pattern&&!$bold?preg_split($pattern,$text,-1,PREG_SPLIT_DELIM_CAPTURE):[$text];
   foreach($parts as $i=>$part)if($part!=='')$run->addText($part,$font+['bold'=>$bold||$i%2===1]);
  };
  $inArticle=false;
  foreach($result['blocks'] as $b){
   $r=$b['role'];$text=trim($b['text']);
   if($r==='article_number')$inArticle=true;
   if($r==='shareholder'||str_starts_with($text,'Sehingga seluruhnya berjumlah')){
    if(preg_match('/^(.*?)(Rp\. [0-9.]+,-)(.*)$/u',$text,$m)){
     $table=$section->addTable(['borderSize'=>0,'cellMargin'=>0,'width'=>7900,'unit'=>'dxa']);
     $table->addRow(null,['cantSplit'=>true]);
     $left=$table->addCell(4900);$right=$table->addCell(3000,['valign'=>'bottom']);
     $run=$left->addTextRun($base+['alignment'=>'both','indentation'=>['left'=>432,'hanging'=>432]]);
     $emit($run,preg_replace('/^(\d+)\) /u','$1. ',rtrim($m[1])));
     $right->addText($m[2],$font,$base+['alignment'=>'right']);
     if(trim($m[3])!=='')$section->addText(trim($m[3]),$font,$base+['alignment'=>'both','indentation'=>['left'=>432]]);
     continue;
    }
   }
   if($r==='officer'&&preg_match('/^([^:]+) : (.*)$/u',$text,$m)){
    $run=$section->addTextRun($base+['alignment'=>'left','indentation'=>['left'=>3600,'hanging'=>3600],'tabs'=>[new \PhpOffice\PhpWord\Style\Tab('left',3600)]]);
    $run->addText(trim($m[1]),$font);$run->addText("\t: ",$font);$emit($run,$m[2]);continue;
   }
   if($inArticle&&in_array($r,['paragraph','company_name'],true)&&isset($snapshot['perseroan']['nama'])&&strcasecmp($text,trim($snapshot['perseroan']['nama']))===0){$text=mb_strtoupper($text,'UTF-8');$b=['role'=>'article_title','text'=>$text];$r='article_title';}
   if(in_array($r,['title','heading','article_title','article_number','number','blank'],true)||$text===''){
    foreach($this->plan([$b],$result['mode']) as $line){$run=$section->addTextRun($base+['alignment'=>$line['center']?'center':'left','keepNext'=>$line['keep']]);if($line['prefix']!=='')$run->addText($line['prefix'],$font);$emit($run,$line['text'],$line['bold']);if($line['fill']!=='')$run->addText($line['fill'],$font);if($line['text']==='')$run->addText(' ',$font);}continue;
   }
   $left=0;$hang=0;
   if(preg_match('/^\d+\.\s/u',$text)){$left=432;$hang=432;}
   elseif(preg_match('/^[a-z]\.\s/u',$text)){$left=864;$hang=432;}
   elseif(preg_match('/^-\s/u',$text)){$left=1152;$hang=288;}
   elseif($r==='kapasitas')$left=432;
   $blankHead=$result['mode']==='tanpa_nomor'&&in_array($r,['date','time'],true);
   $renvoi=preg_match('/^(?:- )?Dilangsungkan dengan\s*$/u',$text);
   $style=$base+['alignment'=>($blankHead||$renvoi)?'left':'both','indentation'=>['left'=>$left,'hanging'=>$hang],'tabs'=>[new \PhpOffice\PhpWord\Style\Tab('right',7900,'hyphen')]];
   $run=$section->addTextRun($style);
   $emit($run,$text);
   if(!$blankHead&&!$renvoi){$run->addText("\t",$font);}
  }
  $style=['alignment'=>'center','spaceBefore'=>0,'spaceAfter'=>0,'spacing'=>480,'spacingLineRule'=>'exact','keepNext'=>true];
  $font=['name'=>'Courier New','size'=>12,'bold'=>true];
  $section->addTextBreak(3,null,$style);
  $people=array_values($snapshot['penghadap']??[]);
  foreach(array_chunk($people,2) as $pair){
   $table=$section->addTable(['borderSize'=>0,'cellMargin'=>0,'width'=>7900,'unit'=>'dxa']);$table->addRow(null,['cantSplit'=>true]);
   foreach($pair as $p){$cell=$table->addCell(3950);$cell->addText(mb_strtoupper($p['nama'],'UTF-8'),$font,$style);foreach($p['pihak_diwakili']??[] as $rep)if(!empty($rep['identitas']['nama']))$cell->addText('QQ. '.mb_strtoupper($rep['identitas']['nama'],'UTF-8'),$font,$style);}
   if(count($pair)===1)$table->addCell(3950);
   $section->addTextBreak(3,null,$style);
  }
  $section->addText('SAKSI – SAKSI',$font,$style);$section->addTextBreak(3,null,$style);
  $table=$section->addTable(['borderSize'=>0,'cellMargin'=>0,'width'=>7900,'unit'=>'dxa']);$table->addRow(null,['cantSplit'=>true]);foreach($snapshot['saksi']??[] as $p)$table->addCell(3950)->addText(mb_strtoupper($p['nama'],'UTF-8'),$font,$style);
  $section->addText('NOTARIS '.mb_strtoupper($snapshot['notaris']['kedudukan'],'UTF-8'),$font,$style);$section->addTextBreak(4,null,$style);$section->addText(mb_strtoupper($snapshot['notaris']['nama'],'UTF-8'),$font,array_replace($style,['keepNext'=>false]));
  \PhpOffice\PhpWord\IOFactory::createWriter($word,'Word2007')->save($path);
 }
}
