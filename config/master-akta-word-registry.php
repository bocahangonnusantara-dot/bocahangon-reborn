<?php
// M7-05B-1A: metadata only; never grants permission to generate documents.
$source = require __DIR__.'/master-akta-registry.php';
if (!is_array($source)) throw new LogicException('Invalid master akta registry');
$result = [];
foreach ($source as $id => $entry) {
    if (!is_int($id) || ($entry['layanan_id'] ?? null) !== $id || !in_array($entry['jenis_pejabat'] ?? null, ['notaris','ppat'], true)) {
        throw new LogicException('Invalid akta identity');
    }
    $pilot = $id === 92;
    if ($pilot && ($entry['kode'] ?? null) !== 'PT-PMDN-001') throw new LogicException('Pilot identity mismatch');
    $result[$id] = [
        'layanan_id' => $id,
        'kode' => $entry['kode'],
        'nama' => $entry['nama'],
        'jenis_pejabat' => $entry['jenis_pejabat'],
        'template_key' => $pilot ? 'pt-pmdn/pendirian' : null,
        'template_files' => $pilot ? ['kepala-komparisi.php','pasal-1-4.php','pasal-5-20.php','penutup.php'] : [],
        'status' => $pilot ? 'review_required' : 'not_available',
        'legacy_generator' => $pilot,
        'universal_generation_enabled' => false,
        'practice_verified' => false,
    ];
}
if (!isset($result[92])) throw new LogicException('Pilot missing');
return $result;