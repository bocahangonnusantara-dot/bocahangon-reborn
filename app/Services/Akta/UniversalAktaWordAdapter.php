<?php
namespace App\Services\Akta;

/** Pure structural adapter. Caller must authorize the persisted draft first. */
final class UniversalAktaWordAdapter
{
    public function __construct(private UniversalAktaFormEngine $engine, private array $registry) {}

    public function adapt(int $id, int $schema, array $data): array
    {
        $entry = $this->registry[$id] ?? null;
        $contract = $this->engine->draftContract($id);
        $descriptor = $this->engine->describe($id);
        if (!is_array($entry) || ($entry['layanan_id'] ?? null) !== $id ||
            ($entry['jenis_pejabat'] ?? null) !== $descriptor['jenis_pejabat'] ||
            $schema !== $contract['schema_version']) {
            throw new \InvalidArgumentException('Word contract identity or schema mismatch');
        }
        // Legacy PMDN has a distinct payload; never reinterpret it as universal.
        $legacy = $id === 92;
        if ($legacy) throw new \DomainException('Use existing PMDN generator and readiness contract');
        $sections = $this->engine->restoreDraftData($id, [
            'layanan_id'=>$id, 'schema_version'=>$schema, 'data_formulir'=>$data,
        ]);
        return [
            'layanan_id'=>$id, 'schema_version'=>$schema,
            'jenis_pejabat'=>$descriptor['jenis_pejabat'],
            'template_key'=>$entry['template_key'], 'template_status'=>$entry['status'],
            'sections'=>$sections, 'generation_enabled'=>false,
        ];
    }
}