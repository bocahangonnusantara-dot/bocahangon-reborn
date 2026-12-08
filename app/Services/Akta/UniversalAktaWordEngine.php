<?php
namespace App\Services\Akta;

/** Candidate engine; no HTTP access, no persistence, no legal fallback. */
final class UniversalAktaWordEngine
{
    public function __construct(private UniversalAktaWordAdapter $adapter, private array $registry) {}
    public function prepare(int $id, int $schema, array $data): array
    {
        $adapted = $this->adapter->adapt($id,$schema,$data);
        $entry = $this->registry[$id] ?? null;
        if (!is_array($entry) || ($entry['layanan_id'] ?? null) !== $id || ($entry['template_key'] ?? null) !== $adapted['template_key']) throw new \LogicException('Registry mismatch');
        return ['ready'=>false,'reason'=>'Universal redaction integration pending','data'=>$adapted];
    }
    public function generate(int $id, int $schema, array $data, string $path): void
    {
        $this->prepare($id,$schema,$data);
        throw new \DomainException('Universal generation not enabled');
    }
}