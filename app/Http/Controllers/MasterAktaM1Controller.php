<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
class MasterAktaM1Controller extends Controller
{
    public function show(int $layananId, ?string $dokumen = null)
    {
        $map = config('master-akta-m1');
        $entry = $map[$layananId] ?? null;
        abort_unless($entry, 404);
        $layanan = DB::table('layanan')->where('id', $layananId)->where('kategori_layanan_id', $entry['category'])->where('kode', $entry['code'])->where('slug', $entry['slug'])->where('aktif', 1)->first();
        abort_unless($layanan, 404);
        $title = $entry['title'];
        $base = preg_replace('/^Akta\s+/iu', '', $title);
        $docs = ['minuta' => 'Minuta Akta '.$base, 'salinan' => 'Salinan Akta '.$base, 'sidik-jari' => 'Sidik Jari '.$title];
        abort_if($dokumen !== null && (!$entry['akta'] || !isset($docs[$dokumen])), 404);
        if ($entry['akta'] && $dokumen === 'minuta' && request()->has('holder_legal_id')) {
            $v = request()->validate(['holder_legal_id'=>'required|integer|min:1|max:'.PHP_INT_MAX]);
            return response()->json(app(\App\Services\Akta\CorporateIdentityService::class)->legalSnapshot((int)$v['holder_legal_id']))->header('Cache-Control','private, no-store');
        }
        if ($entry['akta'] && $dokumen === 'minuta' && request()->boolean('holder_corporate')) {
            $v = request()->validate(['q'=>'nullable|string|max:200','page'=>'nullable|integer|min:1|max:10000']);
            return response()->json(app(\App\Services\Akta\CorporateIdentityService::class)->browse($v['q'] ?? '', (int)($v['page'] ?? 1)))->header('Cache-Control','private, no-store');
        }
        if ($layananId === 92 && $dokumen === 'minuta' && !request()->boolean('create') && !request()->has('edit_draft')) {
            return redirect()->route('layanan.akta-drafts.index');
        }
        $witnessEmployees = [];
        $notaryIdentity = [];
        if ($layananId === 92 && $dokumen === 'minuta') {
            $notaryIdentity = app(\App\Services\Akta\NotaryIdentityService::class)->snapshot(app(\App\Services\Tenancy\EmployeeTenant::class)->resolve());
        }
        if ($entry['akta'] && $dokumen === 'minuta') {
            $tenant = app(\App\Services\Tenancy\EmployeeTenant::class)->resolve();
            $witnessEmployees = \App\Models\Employee::query()
                ->where('tenant_id', $tenant)->where('status', 'Aktif')
                ->with(['province', 'regency', 'district', 'village'])
                ->orderBy('nama')->orderBy('id')->get([
                    'id','nama','tempat_lahir','tanggal_lahir','kewarganegaraan','pekerjaan','nik',
                    'province_id','regency_id','district_id','village_id','jalan','rt','rw'
                ])->map(fn ($e) => [
                    'id' => (string) $e->id, 'nama' => $e->nama,
                    'tempat_lahir' => $e->tempat_lahir, 'tanggal_lahir' => $e->tanggal_lahir?->format('d-m-Y'),
                    'kewarganegaraan' => $e->kewarganegaraan, 'pekerjaan' => $e->pekerjaan, 'nik' => $e->nik,
                    'provinsi' => $e->province?->name, 'kabupaten' => $e->regency?->name,
                    'kecamatan' => $e->district?->name, 'desa' => $e->village?->name,
                    'jalan' => $e->jalan, 'rt' => $e->rt, 'rw' => $e->rw,
                ])->values()->all();
        }
        $descriptor = $entry['akta'] ? app(\App\Services\Akta\UniversalAktaFormEngine::class)->describe($layananId) : null;
        $sharedIdentity = [];
        if ($layananId !== 92 && $dokumen === 'minuta' && $descriptor) {
            $sharedIdentity = app(\App\Services\Akta\MasterOfficerIdentityService::class)->snapshot($descriptor['jenis_pejabat']);
        }
        return view('layanan.master-akta-m1', compact('sharedIdentity','descriptor','entry','title','docs','dokumen','layananId','witnessEmployees','notaryIdentity'));
    }
}