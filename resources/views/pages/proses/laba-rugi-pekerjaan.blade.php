@php
    $orders = \App\Models\OrderPekerjaan::query()->where('dibuat_oleh',auth()->user()->name)->with('rincian')->orderByDesc('id')->get();
    $ids = $orders->flatMap(fn($o)=>$o->rincian->pluck('id'));
    $expenses = \Illuminate\Support\Facades\DB::table('pembukuan_transaksi')->where('jenis_transaksi','pengeluaran')->where('status','aktif')->whereNull('transaksi_asal_id')->where('user_id',auth()->id())->whereIn('order_rincian_id',$ids)->selectRaw('order_rincian_id, SUM(total_nominal) as total')->groupBy('order_rincian_id')->pluck('total','order_rincian_id');
    $rows = $orders->map(function($o) use ($expenses){
        $cost='0.00'; $expense='0.00';
        foreach($o->rincian as $r){ $cost=bcadd($cost,(string)$r->jumlah,2); $expense=bcadd($expense,(string)($expenses[$r->id]??0),2); }
        return ['id'=>$o->id,'number'=>$o->nomor_order,'client'=>$o->nama_klien,'month'=>$o->tanggal_order?->format('n'),'year'=>$o->tanggal_order?->format('Y'),'cost'=>$cost,'expense'=>$expense,'net'=>bcsub($cost,$expense,2),'url'=>route('proses.index',['panel'=>'laba-rugi-detail','order_id'=>$o->id])];
    })->values();
@endphp
<style>
#m911{color:#1e2945;font-size:14px}#m911 *{box-sizing:border-box}#m911 h2{font-size:23px;font-weight:700;margin:0}#m911 h3{font-size:19px;font-weight:700;margin:0}#m911 p{color:#64748b;margin:6px 0}#m911 .cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin:20px 0}#m911 .tile,#m911 .panel{background:#fff;border:1px solid #dce2eb;border-radius:12px;padding:18px}#m911 .value{font-size:28px;font-weight:700;margin:10px 0}#m911 .panel{margin:16px 0}#m911 .chart{min-height:170px;display:flex;align-items:center;justify-content:center;flex-direction:column;background:#f8fafc;border-radius:8px;margin-top:14px;text-align:center}#m911 .filters{display:flex;flex-wrap:wrap;gap:10px;margin:16px 0;align-items:end}#m911 label{display:flex;flex-direction:column;gap:5px;font-size:12px}#m911 .search{flex:1;min-width:220px}#m911 input,#m911 select{border:1px solid #cbd5e1;border-radius:7px;padding:10px;background:white;color:#1e2945;width:100%}#m911 button,#m911 .back{border:0;border-radius:7px;padding:10px 15px;background:#293653;color:white;text-decoration:none;font-weight:600}#m911 button:disabled{opacity:.45;cursor:not-allowed}#m911 .scroll{overflow-x:auto}#m911 table{width:100%;min-width:900px;border-collapse:collapse}#m911 th,#m911 td{padding:12px;border-bottom:1px solid #e2e8f0;text-align:left}#m911 th{background:#f1f5f9;font-size:12px;white-space:nowrap}#m911 .empty{text-align:center;padding:32px;color:#64748b}#m911 .footer{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-top:16px}#m911 .back{background:#64748b;display:inline-block}#m911 .heading{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}#m911 .back{white-space:nowrap}#m911 .back:hover{background:#475569}#m911 .back:focus-visible{outline:2px solid #293653;outline-offset:3px}@media(max-width:900px){#m911 .cards{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:480px){#m911 .cards{grid-template-columns:1fr}}</style>
<style>#m911 .num{text-align:right;font-variant-numeric:tabular-nums}#m911 .profit{color:#15803d}#m911 .loss{color:#b8323d}#m911 .bars{width:100%;padding:20px;text-align:left}#m911 .track{background:#e2e8f0;height:20px;border-radius:5px;overflow:hidden;margin:8px 0 16px}#m911 .bar{height:100%;background:#405889}#m911 .bar.expense{background:#d97706}</style>
<section id="m911" aria-labelledby="m911-title">
<div class="heading"><div><h2 id="m911-title">Dashboard Laba/Rugi Pekerjaan</h2><p>Ringkasan biaya Order dan pengeluaran terkait.</p></div><a class="back" href="{{ route('proses.index') }}">&#8592; Kembali</a></div>
<div class="cards">
@foreach(['Total Biaya (Rp)','Total Pengeluaran (Rp)','Total Laba Pekerjaan','Total Rugi Pekerjaan','Hasil Bersih Pekerjaan','Margin Laba'] as $i=>$label)
<div class="tile"><div>{{ $label }}</div><div class="value" data-total="{{ $i }}">0</div></div>
@endforeach
</div>
<div class="panel"><h3>Grafik Biaya dan Pengeluaran Pekerjaan</h3><div class="chart"><div class="bars"><div>Biaya: <strong data-cost></strong></div><div class="track"><div class="bar" data-cost-bar></div></div><div>Pengeluaran: <strong data-expense></strong></div><div class="track"><div class="bar expense" data-expense-bar></div></div></div></div></div>
<div class="panel"><h3>Daftar Laba/Rugi Pekerjaan</h3>
<div class="filters">
<label class="search">Pencarian<input type="search" placeholder="Cari nomor Order atau nama klien..." autocomplete="off" data-search></label>
<label>Bulan<select data-month><option value="">Semua Bulan</option>@foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i=>$bulan)<option value="{{ $i+1 }}">{{ $bulan }}</option>@endforeach</select></label>
<label>Tahun<select data-year><option value="">Semua Tahun</option>@foreach($rows->pluck('year')->filter()->unique()->sortDesc() as $year)<option value="{{ $year }}">{{ $year }}</option>@endforeach</select></label>
<label>Status<select data-status><option value="">Semua Status</option><option value="laba">Laba</option><option value="rugi">Rugi</option><option value="impas">Impas</option></select></label><button type="button" data-reset>Reset</button></div>
<div class="scroll"><table><thead><tr>@foreach(['No.','Nomor Order','Nama Klien','Biaya (Rp)','Pengeluaran','Laba/Rugi (Rp)','Margin','Aksi'] as $column)<th scope="col">{{ $column }}</th>@endforeach</tr></thead><tbody data-list></tbody></table></div>
<div class="footer"><span data-count aria-live="polite"></span><div><button type="button" data-prev>Sebelumnya</button> <button type="button" data-next>Berikutnya</button></div></div>
<p>Informasi pekerjaan, bukan laporan laba/rugi akuntansi atau penerimaan kas.</p></div></section>
<script>
(()=>{const root=document.getElementById('m911');if(!root)return;
const rows={{ \Illuminate\Support\Js::from($rows) }};
const q=s=>root.querySelector(s), filters=['[data-search]','[data-month]','[data-year]','[data-status]'];
const cents=s=>{const [a,b='']=String(s).replace('-','').split('.');return (String(s).startsWith('-')?-1n:1n)*(BigInt(a)*100n+BigInt((b+'00').slice(0,2)));};
const fmt=n=>{const neg=n<0n;const a=neg?-n:n;return (neg?'-':'')+((a+50n)/100n).toLocaleString('id-ID');};
const margin=(n,c)=>c===0n?'—':(Number(n*10000n/c)/100).toLocaleString('id-ID',{maximumFractionDigits:2})+'%';
rows.forEach(r=>{r.c=cents(r.cost);r.e=cents(r.expense);r.n=cents(r.net);});
let page=1;const size=15;
function render(){const [search,month,year,status]=filters.map(s=>q(s).value);const term=search.trim().toLocaleLowerCase('id-ID');
const list=rows.filter(r=>(String(r.number)+' '+String(r.client??'')).toLocaleLowerCase('id-ID').includes(term)&&(!month||r.month===month)&&(!year||r.year===year)&&(!status||status===(r.n>0n?'laba':r.n<0n?'rugi':'impas')));
let c=0n,e=0n,p=0n,l=0n;list.forEach(r=>{c+=r.c;e+=r.e;if(r.n>0n)p+=r.n;else l-=r.n;});
[fmt(c),fmt(e),fmt(p),fmt(l),fmt(c-e),margin(c-e,c)].forEach((v,i)=>q('[data-total="'+i+'"]').textContent=v);
q('[data-total="2"]').classList.add('profit');q('[data-total="3"]').classList.add('loss');q('[data-total="4"]').className='value '+(c-e<0n?'loss':'profit');
q('[data-cost]').textContent=fmt(c);q('[data-expense]').textContent=fmt(e);const max=c>e?c:e;for(const [sel,v] of [['[data-cost-bar]',c],['[data-expense-bar]',e]])q(sel).style.width=(max>0n?Math.max(0,Number(v*10000n/max)/100):0)+'%';
const pages=Math.max(1,Math.ceil(list.length/size));page=Math.min(page,pages);const start=(page-1)*size;const body=q('[data-list]');body.replaceChildren();
list.slice(start,start+size).forEach((r,i)=>{const tr=document.createElement('tr');[start+i+1,r.number,r.client??'—',fmt(r.c),fmt(r.e),fmt(r.n),margin(r.n,r.c)].forEach((v,j)=>{const td=document.createElement('td');td.textContent=v;if(j>=3)td.className='num';if(j===5)td.classList.add(r.n<0n?'loss':'profit');tr.append(td);});const td=document.createElement('td'),a=document.createElement('a');a.className='back';a.href=r.url;a.textContent='Detail';td.append(a);tr.append(td);body.append(tr);});
if(!list.length){const tr=document.createElement('tr'),td=document.createElement('td');td.colSpan=8;td.className='empty';td.textContent='Tidak ada Order yang sesuai.';tr.append(td);body.append(tr);}
q('[data-count]').textContent=(list.length?start+1:0)+'–'+Math.min(start+size,list.length)+' dari '+list.length+' data';q('[data-prev]').disabled=page<=1;q('[data-next]').disabled=page>=pages;}
filters.forEach(s=>q(s).addEventListener(s==='[data-search]'?'input':'change',()=>{page=1;render();}));q('[data-reset]').addEventListener('click',()=>{filters.forEach(s=>q(s).value='');page=1;render();});q('[data-prev]').addEventListener('click',()=>{page--;render();});q('[data-next]').addEventListener('click',()=>{page++;render();});render();})();
</script>
