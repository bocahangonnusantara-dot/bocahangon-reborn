<?php
namespace App\Services\Akta;

/** Internal registry dispatch. Caller must authorize draft and output path. */
final class AktaWordTemplateDispatcher
{
    public function __construct(private array $registry) {}

    private function legacy(int $id, int $schema): void
    {
        $entry = $this->registry[$id] ?? [];
        if ($id !== 92 || $schema !== 1 || ($entry['layanan_id'] ?? null) !== $id
            || ($entry['kode'] ?? null) !== 'PT-PMDN-001'
            || ($entry['template_key'] ?? null) !== 'pt-pmdn/pendirian'
            || ($entry['legacy_generator'] ?? false) !== true
            || ($entry['template_files'] ?? null) !== ['kepala-komparisi.php','pasal-1-4.php','pasal-5-20.php','penutup.php']) {
            throw new \DomainException('Template generator unavailable');
        }
        foreach ($entry['template_files'] as $file) {
            if (!is_readable(dirname(__DIR__,3).'/resources/akta-templates/pt-pmdn/pendirian/'.$file)) throw new \RuntimeException('Template unavailable');
        }
    }

    public function readiness(int $id, int $schema, array $snapshot, string $mode): array
    {
        $this->legacy($id,$schema);
        return (new MinutaReadinessService())->check($snapshot,$mode);
    }

    public function render(int $id, int $schema, array $snapshot, string $mode): array
    {
        $this->legacy($id,$schema);
        return (new MinutaGeneratorService())->render($snapshot,$mode);
    }

    public function write(int $id, int $schema, array $snapshot, string $mode, string $path): void
    {
        $result = $this->render($id,$schema,$snapshot,$mode);
        if (($result['ready'] ?? false) !== true || !empty($result['errors'])) throw new \DomainException('Draft not ready');
        (new MinutaWordFormatterService())->write($result,$snapshot,$path);
    }
}