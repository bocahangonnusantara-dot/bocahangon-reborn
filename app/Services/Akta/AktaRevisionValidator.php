<?php
namespace App\Services\Akta;
final class AktaRevisionValidator {
 public function inspect(string $file): array {
  $fail=static function(){throw new \RuntimeException('Invalid revision package');};
  if (!is_file($file) || filesize($file)>20971520) $fail();
  $zip=new \ZipArchive(); if ($zip->open($file,\ZipArchive::RDONLY|\ZipArchive::CHECKCONS)!==true) $fail();
  try {
   if ($zip->numFiles>2000) $fail(); $total=0; $seen=[];
   for ($i=0;$i<$zip->numFiles;$i++) {
    $s=$zip->statIndex($i); if (!$s) $fail(); $n=$s['name']; $key=strtolower($n);
    if (isset($seen[$key]) || preg_match('~(^/|\\\\|:|(?:^|/)\.\.(?:/|$)|[\x00-\x1f])~',$n) || preg_match('~(vbaproject|/activex/|/embeddings/|\.bin$)~i',$n) || ($s['encryption_method']??0)!==0) $fail();
    $seen[$key]=true; $total+=$s['size']; if ($total>104857600 || $s['size']>33554432) $fail();
    if (preg_match('~\.(xml|rels)$~i',$n)) {
     $xml=$zip->getFromIndex($i); if ($xml===false || stripos($xml,'<!DOCTYPE')!==false) $fail();
     $dom=new \DOMDocument(); if (!@$dom->loadXML($xml,LIBXML_NONET)) $fail();
     if ($dom->doctype) $fail();
     if (str_ends_with($key,'.rels')) foreach ($dom->getElementsByTagName('Relationship') as $rel) if (strcasecmp($rel->getAttribute('TargetMode'),'External')===0) $fail();
     if ($key==='[content_types].xml') { $valid=false; foreach ($dom->getElementsByTagName('Override') as $o) if ($o->getAttribute('PartName')==='/word/document.xml' && $o->getAttribute('ContentType')==='application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml') $valid=true; if (!$valid) $fail(); }
    }
   }
  } finally { $zip->close(); }
  return app(AktaDocumentStorageService::class)->inspect($file);
 }
}
