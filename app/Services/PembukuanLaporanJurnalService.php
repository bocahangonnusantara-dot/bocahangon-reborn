<?php
namespace App\Services;
use App\Models\PembukuanAkun;
use Illuminate\Support\Facades\DB;
class PembukuanLaporanJurnalService
{
    public function bukuBesar(PembukuanAkun $akun, string $awal, string $akhir): array
    {
        $q = DB::table('pembukuan_jurnal as j')->join('pembukuan_transaksi as t','t.id','=','j.transaksi_id')->where('j.akun_id',$akun->id);
        $rows = $q->where('t.tanggal_transaksi','<=',$akhir)->orderBy('t.tanggal_transaksi')->orderBy('t.id')->orderBy('j.urutan')->select('t.tanggal_transaksi','t.nomor_transaksi','t.uraian','t.status','t.transaksi_asal_id','j.debit','j.kredit')->cursor();
        $saldoAwal = $debit = $kredit = $saldo = '0.00'; $rincian = [];
        foreach ($rows as $row) {
            $mutasi = $akun->saldo_normal === 'kredit' ? bcsub($row->kredit,$row->debit,2) : bcsub($row->debit,$row->kredit,2);
            $saldo = bcadd($saldo,$mutasi,2);
            if ($row->tanggal_transaksi < $awal) { $saldoAwal = $saldo; continue; }
            $debit = bcadd($debit,$row->debit,2); $kredit = bcadd($kredit,$row->kredit,2);
            $row->saldo = $saldo; $rincian[] = $row;
        }
        return ['saldoAwal'=>$saldoAwal,'debit'=>$debit,'kredit'=>$kredit,'saldoAkhir'=>$saldo,'rincian'=>$rincian];
    }

    public function neracaSaldo(string $awal, string $akhir): array
    {
        $agregat = DB::table('pembukuan_jurnal as j')->join('pembukuan_transaksi as t','t.id','=','j.transaksi_id')
            ->where('t.tanggal_transaksi','<=',$akhir)->groupBy('j.akun_id')
            ->select('j.akun_id')->selectRaw('SUM(CASE WHEN t.tanggal_transaksi < ? THEN j.debit-j.kredit ELSE 0 END) as awal, SUM(CASE WHEN t.tanggal_transaksi >= ? THEN j.debit ELSE 0 END) as debit, SUM(CASE WHEN t.tanggal_transaksi >= ? THEN j.kredit ELSE 0 END) as kredit',[$awal,$awal,$awal])->get()->keyBy('akun_id');
        $keys = ['awalDebit','awalKredit','debit','kredit','akhirDebit','akhirKredit'];
        $total = array_fill_keys($keys,'0.00'); $rincian = [];
        foreach (PembukuanAkun::where('is_posting',true)->orWhereIn('id',$agregat->keys())->orderBy('kode_akun')->get() as $akun) {
            $a = $agregat->get($akun->id); $s = (string)($a->awal ?? '0.00');
            $d = (string)($a->debit ?? '0.00'); $k = (string)($a->kredit ?? '0.00');
            $e = bcadd($s,bcsub($d,$k,2),2);
            $split = static fn($n) => bccomp($n,'0',2) >= 0 ? [$n,'0.00'] : ['0.00',bcsub('0',$n,2)];
            [$sd,$sk] = $split($s); [$ed,$ek] = $split($e);
            $row = array_combine($keys,[$sd,$sk,$d,$k,$ed,$ek]);
            foreach ($keys as $key) $total[$key] = bcadd($total[$key],$row[$key],2);
            $rincian[] = ['akun'=>$akun]+$row;
        }
        $selisih = ['awal'=>bcsub($total['awalDebit'],$total['awalKredit'],2),'mutasi'=>bcsub($total['debit'],$total['kredit'],2),'akhir'=>bcsub($total['akhirDebit'],$total['akhirKredit'],2)];
        return compact('rincian','total','selisih');
    }

    public function rugiLaba(string $awal, string $akhir): array
    {
        $data = $this->neracaSaldo($awal,$akhir);
        $rincian = ['pendapatan'=>[], 'beban'=>[]];
        $total = ['pendapatan'=>'0.00','beban'=>'0.00'];
        foreach ($data['rincian'] as $r) {
            $g = $r['akun']->kelompok_akun;
            if ($g === 'pengeluaran') $g = 'beban';
            if (!isset($rincian[$g])) continue;
            $nilai = $g === 'pendapatan' ? bcsub($r['kredit'],$r['debit'],2) : bcsub($r['debit'],$r['kredit'],2);
            $rincian[$g][] = ['nama'=>$r['akun']->kode_akun.' - '.$r['akun']->nama_akun,'nilai'=>$nilai];
            $total[$g] = bcadd($total[$g],$nilai,2);
        }
        $hasil = bcsub($total['pendapatan'],$total['beban'],2);
        return compact('rincian','total','hasil');
    }

    public function neraca(string $akhir): array
    {
        $awal = substr($akhir,0,4).'-01-01';
        $data = $this->neracaSaldo($awal,$akhir);
        $rincian = ['aset'=>[], 'kewajiban'=>[], 'ekuitas'=>[]];
        $total = array_fill_keys(array_keys($rincian),'0.00');
        $tahunIni = $sebelumnya = '0.00';
        foreach ($data['rincian'] as $r) {
            $g = $r['akun']->kelompok_akun;
            if ($g === 'modal') $g = 'ekuitas';
            if (in_array($g,['pendapatan','beban','pengeluaran'],true)) {
                $tahunIni = bcadd($tahunIni,bcsub($r['kredit'],$r['debit'],2),2);
                $sebelumnya = bcadd($sebelumnya,bcsub($r['awalKredit'],$r['awalDebit'],2),2);
                continue;
            }
            if (!isset($rincian[$g])) continue;
            $nilai = $g === 'aset' ? bcsub($r['akhirDebit'],$r['akhirKredit'],2) : bcsub($r['akhirKredit'],$r['akhirDebit'],2);
            $rincian[$g][] = ['nama'=>$r['akun']->kode_akun.' - '.$r['akun']->nama_akun,'nilai'=>$nilai];
            $total[$g] = bcadd($total[$g],$nilai,2);
        }
        $rincian['ekuitas'][] = ['nama'=>'Hasil periode sebelumnya belum ditutup','nilai'=>$sebelumnya];
        $rincian['ekuitas'][] = ['nama'=>'Hasil tahun berjalan belum ditutup','nilai'=>$tahunIni];
        $total['ekuitas'] = bcadd($total['ekuitas'],bcadd($sebelumnya,$tahunIni,2),2);
        $hasil = bcadd($total['kewajiban'],$total['ekuitas'],2);
        $selisih = bcsub($total['aset'],$hasil,2);
        return compact('rincian','total','hasil','selisih');
    }

    public function informasiSaldo(string $akhir): array
    {
        $data = $this->neracaSaldo($akhir,$akhir);
        $total = array_fill_keys(['kas','bank','kasBank','hutang','piutang','ekuitas'],'0.00');
        $rincian = [];
        foreach ($data['rincian'] as $r) {
            $a = $r['akun']; $kode = (string)$a->kode_akun;
            $net = bcsub($r['akhirDebit'],$r['akhirKredit'],2);
            if ($kode === '1110') $total['kas'] = $net;
            if ($kode === '1120') $total['bank'] = $net;
            if ($a->kelompok_akun === 'kewajiban') $total['hutang'] = bcsub($total['hutang'],$net,2);
            if ($a->jenis_akun === 'piutang') $total['piutang'] = bcadd($total['piutang'],$net,2);
            $rincian[] = ['nama'=>$kode.' - '.$a->nama_akun,'debit'=>$r['akhirDebit'],'kredit'=>$r['akhirKredit']];
        }
        $total['kasBank'] = bcadd($total['kas'],$total['bank'],2);
        $total['ekuitas'] = $this->neraca($akhir)['total']['ekuitas'];
        return compact('total','rincian');
    }

    public function ringkasanPeriode(string $awal, string $akhir): array
    {
        $data = $this->neracaSaldo($awal,$akhir);
        $saldoAwal = $saldoAkhir = $masuk = $keluar = '0.00';
        foreach ($data['rincian'] as $r) {
            if (!in_array((string)$r['akun']->kode_akun,['1110','1120'],true)) continue;
            $saldoAwal = bcadd($saldoAwal,bcsub($r['awalDebit'],$r['awalKredit'],2),2);
            $saldoAkhir = bcadd($saldoAkhir,bcsub($r['akhirDebit'],$r['akhirKredit'],2),2);
        }
        // Net per transaksi menghilangkan transfer internal Kas/Bank.
        $rows = DB::table('pembukuan_jurnal as j')->join('pembukuan_transaksi as t','t.id','=','j.transaksi_id')
            ->join('pembukuan_akun as a','a.id','=','j.akun_id')->whereIn('a.kode_akun',['1110','1120'])
            ->whereBetween('t.tanggal_transaksi',[$awal,$akhir])->groupBy('j.transaksi_id')
            ->selectRaw('SUM(j.debit-j.kredit) as net')->cursor();
        foreach ($rows as $r) {
            if (bccomp($r->net,'0',2)>0) $masuk = bcadd($masuk,$r->net,2);
            else $keluar = bcsub($keluar,$r->net,2);
        }
        $rl = $this->rugiLaba($awal,$akhir); $info = $this->informasiSaldo($akhir)['total'];
        return compact('saldoAwal','saldoAkhir','masuk','keluar') + ['pendapatan'=>$rl['total']['pendapatan'],'beban'=>$rl['total']['beban'],'hasil'=>$rl['hasil'],'hutang'=>$info['hutang'],'piutang'=>$info['piutang']];
    }
}
