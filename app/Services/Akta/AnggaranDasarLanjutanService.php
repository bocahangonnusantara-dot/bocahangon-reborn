<?php
namespace App\Services\Akta;
final class AnggaranDasarLanjutanService {
 public function render(array $data = []): array {
  $articles = require dirname(__DIR__,3).'/resources/akta-templates/pt-pmdn/pendirian/pasal-5-20.php';
  if (array_keys($articles)!==range(5,20)) throw new \LogicException('Master pasal tidak lengkap');
  $blocks=[];
  foreach ($articles as $n=>$article) {
   $blocks[]=['role'=>'article_title','text'=>$article['title']];
   $blocks[]=['role'=>'article_number','text'=>'Pasal '.$n];
   foreach($article['paragraphs'] as $p) $blocks[]=['role'=>'paragraph','text'=>$p];
  }
  return ['template_version'=>4,'blocks'=>$blocks,'warnings'=>[
   'Master belum disahkan untuk penggunaan operasional: Redaksi pengurus Pasal 9, 12, 13 dan 16 telah direvisi dan masih memerlukan persetujuan substantif; Pasal 17 penomoran telah diselaraskan; tahun buku pertama dan pembatasan kewarganegaraan perlu ditinjau.'
  ]];
 }
}
