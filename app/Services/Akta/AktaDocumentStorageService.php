<?php
namespace App\Services\Akta;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
final class AktaDocumentStorageService {
 // Internal primitive only. Caller must authorize tenant, draft and actor.
 public function path(int $tenantId, string $draftUuid, string $kind, int $version, string $documentUuid): string {
  if ($tenantId < 1 || $version < 1 || !Str::isUuid($draftUuid) || !Str::isUuid($documentUuid) || !in_array($kind,['minuta','salinan','sidik-jari'],true)) throw new \InvalidArgumentException('Invalid document identity');
  return sprintf('tenants/%d/drafts/%s/%s/v%06d-%s.docx',$tenantId,$draftUuid,$kind,$version,$documentUuid);
 }
 public function disk() { return Storage::disk('akta_private'); }
 public function inspect(string $file): array {
  if (!is_file($file) || !is_readable($file)) throw new \RuntimeException('Document unavailable');
  $zip = new \ZipArchive();
  if ($zip->open($file, \ZipArchive::RDONLY) !== true) throw new \RuntimeException('Invalid DOCX');
  try { foreach (['[Content_Types].xml','word/document.xml','_rels/.rels'] as $entry) if ($zip->locateName($entry) === false) throw new \RuntimeException('Invalid DOCX structure'); }
  finally { $zip->close(); }
  $size = filesize($file); $hash = hash_file('sha256',$file);
  if (!$size || !$hash) throw new \RuntimeException('Cannot inspect document');
  return ['ukuran_file'=>$size,'sha256'=>$hash,'mime_type'=>'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
 }
}
