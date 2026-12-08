<?php
namespace App\Services\Akta;

use App\Models\Employee;
use App\Services\Tenancy\EmployeeTenant;
use App\Services\Tenancy\NotaryProfileTenant;
use Illuminate\Support\Facades\DB;

/** Read-only candidate for new master drafts; not a persistence authorization. */
final class UniversalDraftReferenceGuard
{
    public function __construct(private UniversalDraftValidationService $validation, private UniversalAktaFormEngine $engine) {}
    private function fail(): never { throw new \InvalidArgumentException('Referensi draft tidak valid.'); }
    private function id(mixed $value): int {
        if (!is_string($value) || !preg_match('/^[1-9][0-9]*$/D',$value) || (string)(int)$value!==$value) $this->fail();
        return (int)$value;
    }
    public function check(int $serviceId, array $payload): array {
        $payload=$this->validation->validate($serviceId,$payload);
        $tenant=app(EmployeeTenant::class)->resolve();
        abort_unless(app(NotaryProfileTenant::class)->resolve()===$tenant,403);
        abort_unless(DB::table('layanan')->where('id',$serviceId)->where('aktif',1)->exists(),404);
        $sections=$this->engine->restoreDraftData($serviceId,$payload);
        $kind=$this->engine->describe($serviceId)['jenis_pejabat'];
        $officer=app(MasterOfficerIdentityService::class)->snapshot($kind);
        foreach($sections['identitas_pejabat'] as $key=>$value) {
            if(!array_key_exists($key,$officer)) $this->fail();
            $sections['identitas_pejabat'][$key]=(string)$officer[$key];
        }
        $people=[]; $individuals=[]; $corporates=[];
        foreach($sections['penghadap'] as $person) {
            $people[$person['id']]=true;
            if($person['klien_id']!==null) $individuals[$this->id($person['klien_id'])]=true;
            $seen=[];
            foreach($person['pihak_diwakili'] as $r) {
                $keys=['id','jenis','sumber','klien_id','nama','identitas','jabatan','dasar_kewenangan'];
                if(!is_array($r)||count($r)!==count($keys)||array_diff($keys,array_keys($r))) $this->fail();
                foreach(['id','jenis','sumber','nama','jabatan','dasar_kewenangan'] as $k) if(!is_string($r[$k])) $this->fail();
                if(!preg_match('/^[0-9]{1,30}$/D',$r['id'])||isset($seen[$r['id']])||!in_array($r['jenis'],['individual','corporate'],true)||!in_array($r['jenis'],$person['kapasitas'],true)) $this->fail();
                $seen[$r['id']]=true;
                if($r['identitas']!==null&&!is_array($r['identitas'])) $this->fail();
                if($r['sumber']==='manual') { if($r['klien_id']!==null) $this->fail(); }
                elseif($r['sumber']==='database') {
                    // A partially selected database row may be saved without a reference.
                    if($r['klien_id']===null) { if($r['identitas']!==null) $this->fail(); continue; }
                    $id=$this->id($r['klien_id']);
                    if($r['jenis']==='individual') $individuals[$id]=true; else $corporates[$id]=true;
                } else $this->fail();
            }
        }
        foreach(array_keys($individuals) as $id) app(ClientIdentityService::class)->snapshot($id);
        foreach(array_keys($corporates) as $id) app(CorporateIdentityService::class)->legalSnapshot($id);
        foreach(['pemegang_saham','susunan_saham','pendiri_anggota_sekutu','direksi_komisaris','organ_entitas'] as $key) {
            foreach($sections[$key]??[] as $row) if($row['person_id']!==null && (!is_string($row['person_id'])||!isset($people[$row['person_id']]))) $this->fail();
        }
        $seen=[];
        foreach($sections['saksi'] as &$row) {
            $id=$row['karyawan_id']; $sapaan=$row['sapaan'];
            if(!in_array($sapaan,['','Tuan','Nyonya','Nona'],true)) $this->fail();
            $employee=null;
            if($id!==null) {
                $id=$this->id($id); if(isset($seen[$id])) $this->fail(); $seen[$id]=true;
                $employee=Employee::query()->where('tenant_id',$tenant)->where('status','Aktif')->with(['province','regency','district','village'])->findOrFail($id);
            }
            foreach(['nama','tempat_lahir','kewarganegaraan','pekerjaan','nik','jalan','rt','rw'] as $k) $row[$k]=(string)($employee?->$k??'');
            $row['tanggal_lahir']=$employee?->tanggal_lahir?->format('d-m-Y')??'';
            foreach(['provinsi'=>'province','kabupaten'=>'regency','kecamatan'=>'district','desa'=>'village'] as $k=>$rel) $row[$k]=(string)($employee?->$rel?->name??'');
        } unset($row);
        $master=null;
        foreach(['kegiatan_usaha','tujuan_kegiatan'] as $key) {
            if(!isset($sections[$key]['kbli'])) continue;
            if($master===null) {
                $master=[];
                foreach(json_decode(file_get_contents(public_path('data/kbli-2025.json')),true,512,JSON_THROW_ON_ERROR) as $r) {
                    $code=(string)$r['code']; if(isset($master[$code])) $this->fail(); $master[$code]=$r;
                }
            }
            foreach($sections[$key]['kbli'] as &$r) {
                $code=$r['kode']; if(!isset($master[$code])) $this->fail();
                $r=['kode'=>$code,'judul'=>(string)$master[$code]['title'],'uraian'=>(string)($master[$code]['description']??'')];
            } unset($r);
        }
        return $this->validation->validate($serviceId,$this->engine->collectDraftData($serviceId,$sections));
    }
}
