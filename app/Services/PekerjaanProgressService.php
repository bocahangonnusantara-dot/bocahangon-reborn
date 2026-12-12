<?php
declare(strict_types=1);
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use DomainException;

final class PekerjaanProgressService
{
    public function __construct(private PekerjaanProgressEngine $engine) {}

    // Deliberate hard gate: M9-02E must implement trusted tenant context,
    // permissions and stable order-line identity before enabling this service.
    private function guard(): void
    {
        throw new DomainException('M9-02E operational authorization required');
    }

    private function member(int $tenant, int $member): void
    {
        if (!DB::table('tenant_users')->where('tenant_id',$tenant)->where('id',$member)->where('status_keanggotaan','active')->lockForUpdate()->first()) {
            throw new DomainException('Invalid active tenant member');
        }
    }

    private function line(int $tenant, int $order, int $line): object
    {
        if (!Schema::hasColumn('order_pekerjaan','tenant_id')) throw new DomainException('Order ownership unavailable');
        if (!DB::table('order_pekerjaan')->where('id',$order)->where('tenant_id',$tenant)->whereNull('deleted_at')->lockForUpdate()->first()) throw new DomainException('Order unavailable');
        $row = DB::table('order_pekerjaan_layanan')->where('id',$line)->where('order_pekerjaan_id',$order)->lockForUpdate()->first();
        if (!$row) throw new DomainException('Order service unavailable');
        return $row;
    }

    public function definitions(array $steps): array
    {
        $this->engine->layanan($steps, [], 'belum_dimulai');
        $result = [];
        foreach ($steps as $i => $step) {
            if (!is_string($step['nama'] ?? null) || trim($step['nama']) === '' || mb_strlen($step['nama']) > 255 || !in_array($step['modul'] ?? null,['proses','pendaftaran','monitoring'],true)) throw new DomainException('Invalid stage metadata');
            $result[] = ['kode'=>$step['kode'],'nama'=>trim($step['nama']),'modul'=>$step['modul'],'bobot'=>$step['bobot'],'urutan'=>$i+1];
        }
        return $result;
    }

    private function snapshot(int $tenant, int $id): array
    {
        $parent = DB::table('pekerjaan_progres')->where('tenant_id',$tenant)->where('id',$id)->first();
        if (!$parent) throw new DomainException('Progress unavailable');
        $steps = DB::table('pekerjaan_progres_tahapan')->where('tenant_id',$tenant)->where('pekerjaan_progres_id',$id)->orderBy('urutan')->get()->map(fn($r)=>(array)$r)->all();
        return ['progres'=>(array)$parent,'tahapan'=>$steps];
    }

    private function history(int $tenant,int $id,int $actor,string $activity,?array $before,array $after,?string $reason): void
    {
        DB::table('pekerjaan_progres_riwayat')->insert(['tenant_id'=>$tenant,'pekerjaan_progres_id'=>$id,'tenant_user_id'=>$actor,'jenis_aktivitas'=>$activity,'data_sebelum'=>$before===null?null:json_encode($before,JSON_THROW_ON_ERROR),'data_sesudah'=>json_encode($after,JSON_THROW_ON_ERROR),'alasan'=>$reason,'version'=>$after['progres']['version'],'created_at'=>now()]);
    }

    public function initialize(int $tenant,int $actor,int $order,int $line,array $steps): array
    {
        $this->guard();
        $definitions = $this->definitions($steps);
        return DB::transaction(function() use($tenant,$actor,$order,$line,$definitions) {
            $row = $this->line($tenant,$order,$line);
            $this->member($tenant,$actor);
            $now=now();
            $id=DB::table('pekerjaan_progres')->insertGetId(['uuid'=>(string)Str::uuid(),'tenant_id'=>$tenant,'order_pekerjaan_id'=>$order,'order_pekerjaan_layanan_id'=>$line,'layanan_id'=>$row->layanan_id,'status'=>'belum_dimulai','persentase'=>0,'version'=>1,'created_at'=>$now,'updated_at'=>$now]);
            foreach($definitions as $step) DB::table('pekerjaan_progres_tahapan')->insert($step+['tenant_id'=>$tenant,'pekerjaan_progres_id'=>$id,'created_at'=>$now,'updated_at'=>$now]);
            $after=$this->snapshot($tenant,$id);
            $this->history($tenant,$id,$actor,'inisialisasi',null,$after,null);
            return $after;
        });
    }

    public function change(int $tenant,int $actor,int $id,int $version,string $status,?string $stage=null,?bool $complete=null,?string $reason=null,array $metadata=[]): array
    {
        $this->guard();
        if (($stage===null)!==($complete===null)) throw new DomainException('Invalid stage action');
        if (($complete===false || $status==='dibatalkan') && trim($reason??'')==='') throw new DomainException('Reason required');
        if (array_diff(array_keys($metadata),['penanggung_jawab_id','target_selesai','catatan'])) throw new DomainException('Invalid metadata');
        if (isset($metadata['target_selesai'])) {
            $date=$metadata['target_selesai'];
            if (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D',$date) || !checkdate((int)substr($date,5,2),(int)substr($date,8,2),(int)substr($date,0,4))) throw new DomainException('Invalid target date');
        }
        if (isset($metadata['catatan']) && !is_string($metadata['catatan'])) throw new DomainException('Invalid note');
        return DB::transaction(function() use($tenant,$actor,$id,$version,$status,$stage,$complete,$reason,$metadata) {
            $hint=DB::table('pekerjaan_progres')->where('tenant_id',$tenant)->where('id',$id)->first();
            if (!$hint) throw new DomainException('Progress unavailable');
            $line=$this->line($tenant,(int)$hint->order_pekerjaan_id,(int)$hint->order_pekerjaan_layanan_id);
            $parent=DB::table('pekerjaan_progres')->where('tenant_id',$tenant)->where('id',$id)->lockForUpdate()->first();
            if (!$parent || (int)$parent->version!==$version || (int)$parent->layanan_id!==(int)$line->layanan_id || (int)$parent->order_pekerjaan_id!==(int)$hint->order_pekerjaan_id || (int)$parent->order_pekerjaan_layanan_id!==(int)$hint->order_pekerjaan_layanan_id) throw new DomainException('Stale or inconsistent progress');
            if ($parent->status==='dibatalkan') throw new DomainException('Cancelled progress is closed');
            $this->member($tenant,$actor);
            if (isset($metadata['penanggung_jawab_id'])) {
                if (!is_int($metadata['penanggung_jawab_id'])) throw new DomainException('Invalid assignee');
                $this->member($tenant,$metadata['penanggung_jawab_id']);
            }
            $before=$this->snapshot($tenant,$id); $now=now();
            if ($stage!==null) {
                $query=DB::table('pekerjaan_progres_tahapan')->where('tenant_id',$tenant)->where('pekerjaan_progres_id',$id)->where('kode',$stage);
                $step=$query->lockForUpdate()->first();
                if (!$step || ($step->selesai_at!==null)===$complete) throw new DomainException('Invalid or repeated stage action');
                $query->update(['selesai_at'=>$complete?$now:null,'selesai_oleh'=>$complete?$actor:null,'updated_at'=>$now]);
            }
            $steps=$this->snapshot($tenant,$id)['tahapan'];
            $defs=array_map(fn($s)=>['kode'=>$s['kode'],'bobot'=>(int)$s['bobot']],$steps);
            $done=array_values(array_map(fn($s)=>$s['kode'],array_filter($steps,fn($s)=>$s['selesai_at']!==null)));
            $result=$this->engine->layanan($defs,$done,$status);
            DB::table('pekerjaan_progres')->where('tenant_id',$tenant)->where('id',$id)->where('version',$version)->update($metadata+['status'=>$status,'persentase'=>$result['persentase'],'version'=>$version+1,'tanggal_mulai'=>$parent->tanggal_mulai??($status==='belum_dimulai'?null:$now),'tanggal_selesai'=>$status==='selesai'?($parent->tanggal_selesai??$now):null,'updated_at'=>$now]);
            $after=$this->snapshot($tenant,$id);
            $this->history($tenant,$id,$actor,$stage===null?'perubahan_progres':($complete?'tahapan_selesai':'koreksi_tahapan'),$before,$after,$reason);
            return $after;
        });
    }
}