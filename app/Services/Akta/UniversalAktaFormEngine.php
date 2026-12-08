<?php
namespace App\Services\Akta;

final class UniversalAktaFormEngine
{
    public function __construct(private ?array $registry = null) {}

    public function describe(int $layananId, string $mode = 'master'): array
    {
        if ($mode !== 'master') throw new \DomainException('Operational mode is not enabled');
        $registry = $this->registry ?? config('master-akta-registry');
        $r = $registry[$layananId] ?? null;
        if (!$r || $r['layanan_id'] !== $layananId) throw new \OutOfBoundsException('Unknown akta service');
        $common = ['informasi_order','kepala_akta','identitas_pejabat','penghadap','saksi','penutup'];
        $labels = ['informasi_order'=>'Informasi Order','kepala_akta'=>'Kepala Akta','identitas_pejabat'=>$r['jenis_pejabat']==='ppat'?'Identitas PPAT':'Identitas Notaris','penghadap'=>'Identitas Para Penghadap','saksi'=>'Identitas Saksi','penutup'=>'Penutup Akta','identitas_entitas'=>'Nama dan Kedudukan Badan Usaha','kegiatan_usaha'=>'Maksud dan Tujuan serta Kegiatan Usaha','permodalan'=>'Permodalan','pemegang_saham'=>'Susunan Pemegang Saham','direksi_komisaris'=>'Susunan Direksi dan Dewan Komisaris','objek_tanah'=>'Data Objek Tanah dan Bangunan','akta_sebelumnya'=>'Data Akta Sebelumnya','materi_perubahan'=>'Materi Perubahan'];
        $sections = [];
        foreach ($r['komponen'] as $i => $key) {
            $sections[] = ['key'=>$key,'number'=>$i+1,'label'=>$labels[$key] ?? ucwords(str_replace('_',' ',$key)), 'shared'=>in_array($key,$common,true),'status'=>$layananId===92?'existing_pilot':'pending_integration'];
        }
        return ['layanan_id'=>$layananId,'nama'=>$r['nama'],'jenis_pejabat'=>$r['jenis_pejabat'],'mode'=>$mode,'schema_version'=>1,'sections'=>$sections,'form_ready'=>$layananId===92 && $r['form_ready']===true,'operational_ready'=>false,'renderer'=>$layananId===92?'existing_pt_pmdn':null];
    }
    /** Structural contract only; does not authorize persistence or document generation. */
    public function draftContract(int $layananId): array
    {
        $descriptor = $this->describe($layananId);
        $aliases = [
            'identitas_pejabat' => $descriptor['jenis_pejabat'] === 'ppat' ? 'ppat' : 'notaris',
            'penutup' => 'penutup_akta',
        ];
        $sections = [];
        foreach ($descriptor['sections'] as $section) {
            $key = $section['key'];
            $target = $aliases[$key] ?? $key;
            if (in_array($target, $sections, true)) {
                throw new \LogicException('Duplicate draft contract key');
            }
            $sections[$key] = $target;
        }
        return [
            'layanan_id' => $layananId,
            'schema_version' => $descriptor['schema_version'],
            'section_keys' => $sections,
            'persistence_enabled' => false,
        ];
    }
    /** Map explicit section payloads without authorizing persistence. */
    public function collectDraftData(int $layananId, array $sections): array
    {
        $contract = $this->draftContract($layananId);
        $map = $contract['section_keys'];
        if (array_diff_key($sections, $map) || array_diff_key($map, $sections)) {
            throw new \InvalidArgumentException('Section keys do not match contract');
        }
        $data = [];
        foreach ($map as $source => $target) {
            if (!is_array($sections[$source])) throw new \InvalidArgumentException('Section must be an array');
            $data[$target] = $sections[$source];
        }
        return ['layanan_id'=>$layananId, 'schema_version'=>$contract['schema_version'], 'data_formulir'=>$data];
    }

    public function restoreDraftData(int $layananId, array $payload): array
    {
        $contract = $this->draftContract($layananId);
        if (($payload['layanan_id'] ?? null) !== $layananId || ($payload['schema_version'] ?? null) !== $contract['schema_version'] || !is_array($payload['data_formulir'] ?? null)) {
            throw new \InvalidArgumentException('Draft identity or schema mismatch');
        }
        $data = $payload['data_formulir'];
        $map = array_flip($contract['section_keys']);
        if (array_diff_key($data, $map) || array_diff_key($map, $data)) throw new \InvalidArgumentException('Draft keys do not match contract');
        $sections = [];
        foreach ($map as $target => $source) {
            if (!is_array($data[$target])) throw new \InvalidArgumentException('Section must be an array');
            $sections[$source] = $data[$target];
        }
        return $sections;
    }
}
