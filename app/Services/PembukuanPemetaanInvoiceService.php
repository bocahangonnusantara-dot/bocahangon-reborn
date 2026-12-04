<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

/** Read-only mapping proposal. No journal or invoice mutation. */
class PembukuanPemetaanInvoiceService
{
    public function petakan(int $invoiceId): array
    {
        $invoice = DB::table('invoice')->where('id', $invoiceId)->whereNull('deleted_at')->first();
        if (!$invoice) throw new RuntimeException('Invoice aktif tidak ditemukan.');
        $rows = DB::table('invoice_rincian as r')->join('invoice_kelompok as k','k.id','=','r.invoice_kelompok_id')
            ->where('k.invoice_id',$invoiceId)->orderBy('k.urutan')->orderBy('r.urutan')->orderBy('r.id')->select('r.*')->get();
        $hasil = []; $total = '0.00';
        foreach ($rows as $r) {
            $item = ['invoice_rincian_id'=>$r->id,'sumber_tabel'=>$r->sumber_tabel,'sumber_id'=>$r->sumber_id,'uraian'=>$r->uraian_biaya,'jumlah'=>(string)$r->jumlah,'layanan_id'=>null,'jalur_layanan'=>[], 'jenis'=> 'perlu_verifikasi','kode_akun_usulan'=>null,'alasan'=>null];
            $total = bcadd($total,$item['jumlah'],2);
            if (bccomp($item['jumlah'],'0',2)<0) { $item['alasan']='Nominal negatif'; }
            elseif ($r->jenis_rincian==='pajak' && $r->sumber_tabel==='order_pekerjaan_pajak') {
                $p=DB::table('order_pekerjaan_pajak')->where('id',$r->sumber_id)->where('order_pekerjaan_id',$invoice->order_pekerjaan_id)->first();
                if ($p && in_array(strtolower(trim($p->jenis_pajak)),['pph','bphtb'],true)) {
                    $item['jenis']='titipan_pajak_usulan'; $item['kode_akun_usulan']='2600';
                    $item['alasan']='Konfirmasi dana diterima untuk klien, bukan penggantian talangan.';
                } else $item['alasan']='Sumber pajak tidak valid atau belum dipetakan.';
            } elseif ($r->jenis_rincian==='layanan' && $r->sumber_tabel==='order_pekerjaan_rincian') {
                $s=DB::table('order_pekerjaan_rincian')->where('id',$r->sumber_id)->where('order_pekerjaan_id',$invoice->order_pekerjaan_id)->first();
                $l=$s ? DB::table('layanan')->where('id',$s->layanan_id)->first() : null;
                if ($l) {
                    $item['layanan_id']=$l->id; $path=[]; $seen=[]; $id=$l->kategori_layanan_id; $root=null;
                    while ($id !== null && !isset($seen[$id])) {
                        $seen[$id]=true; $k=DB::table('kategori_layanan')->where('id',$id)->first();
                        if (!$k) break;
                        array_unshift($path,$k->nama); $id=$k->parent_id;
                        if ($id===null) $root=$k->slug;
                    }
                    $item['jalur_layanan']=array_merge($path,[$l->nama]);
                    $kode=['akta-notaris'=>'4100','akta-ppat'=>'4200','instansi'=>'4300'][$root ?? ''] ?? null;
                    if ($kode) {
                        $item['jenis']='layanan_perlu_klasifikasi'; $item['kode_akun_usulan']=$kode;
                        $item['alasan']='Kategori layanan valid; honorarium, titipan atau talangan belum dibedakan oleh sumber.';
                    } else $item['alasan']='Kategori induk tidak valid atau belum dipetakan.';
                } else $item['alasan']='Referensi layanan/order tidak ditemukan.';
            } else $item['alasan']='Jenis atau tabel sumber belum dipetakan.';
            // Classification describes the bill, not the timing of revenue recognition.
            $kode = $item['kode_akun_usulan'];
            $item['klasifikasi_tagihan'] = match ($kode) {
                '4100', '4200' => 'jasa_akta',
                '4300' => 'paket_layanan_instansi',
                '2600' => 'pajak_klien_perlu_konfirmasi',
                default => 'perlu_verifikasi',
            };
            $item['kode_akun_pendapatan'] = in_array($kode, ['4100','4200','4300'], true) ? $kode : null;
            $item['perlu_realisasi_biaya'] = $kode === '4300';
            $item['sumber_otomatis_spt_existing'] = in_array($kode, ['4100','4200'], true);
            $item['kode_akun_penerimaan_sebelum_jasa'] = $item['kode_akun_pendapatan'] ? '2700' : null;
            $item['profit_final'] = null;
            $hasil[]=$item;
        }
        $ringkasan = ['jasa_akta'=>'0.00','paket_layanan_instansi'=>'0.00','pajak_klien_perlu_konfirmasi'=>'0.00','perlu_verifikasi'=>'0.00'];
        foreach ($hasil as $item) {
            $k = $item['klasifikasi_tagihan'];
            $ringkasan[$k] = bcadd($ringkasan[$k], $item['jumlah'], 2);
        }
        return ['ringkasan_klasifikasi'=>$ringkasan,'invoice_id'=>$invoiceId,'nomor_invoice'=>$invoice->nomor_invoice,'total_invoice'=>(string)$invoice->total_tagihan,'total_rincian'=>$total,'seimbang'=>count($hasil)>0 && bccomp($total,(string)$invoice->total_tagihan,2)===0,'siap_jurnal'=>false,'rincian'=>$hasil];
    }
}
