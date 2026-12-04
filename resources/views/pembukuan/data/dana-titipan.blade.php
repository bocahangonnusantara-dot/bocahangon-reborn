@extends('layouts.app')
@section('page-title', 'Dana Titipan Klien')
@section('content')
@php
$rp = static function($n) { $p=explode('.',(string)$n,2); return preg_replace('/\B(?=(\d{3})+(?!\d))/', '.', $p[0]).(isset($p[1]) && (int)$p[1] ? ','.str_pad($p[1],2,'0') : ''); };
@endphp
<div class="pembukuan-akun-page dt-modern">
    <div class="pembukuan-akun-header"><div class="pembukuan-akun-header-info"><h1>Dana Titipan Klien</h1><p>Penerimaan berdasarkan alokasi Kwitansi aktif.</p></div><a class="pembukuan-akun-btn-kembali" href="{{ route('pembukuan.data') }}">Kembali ke Data</a></div>
    <div class="dt-summary">
        @foreach(['diterima'=>'Total Penerimaan','penggunaan'=>'Total Penggunaan','pengembalian'=>'Total Pengembalian','sisa'=>'Sisa Dana Teralokasi'] as $k=>$label)
        <div class="dt-stat dt-{{ $k }}"><span>{{ $label }}</span><strong>Rp{{ $rp($mutasi['total'][$k]) }}</strong><small>{{ $k==='sisa' ? 'Belum terverifikasi' : 'Dana titipan klien' }}</small></div>
        @endforeach
    </div>
    <div class="dt-notice"><strong>Informasi rekonsiliasi</strong><p>Belum merupakan saldo akun 2600. Penyimpanan hanya diizinkan untuk penerimaan dengan jurnal yang sesuai.</p><p>Kwitansi aktif tanpa alokasi: {{ $data['historis']->jumlah }} (Rp{{ $rp($data['historis']->nominal) }}). Tidak dimasukkan dalam total titipan.</p></div>
    <div class="dt-card">
        <h2 style="font-weight:700;margin-bottom:12px">Saldo operasional teralokasi (belum terverifikasi)</h2>
        <table style="width:100%;border-collapse:collapse;font-size:14px"><thead style="background:#f1f5f9"><tr><th>Invoice / Klien</th><th>Rincian</th>@foreach(['Diterima','Digunakan','Dikembalikan','Sisa'] as $h)<th style="text-align:right;padding:10px">{{ $h }} (Rp)</th>@endforeach</tr></thead><tbody>
        @foreach($mutasi['rows'] as $r)<tr style="border-bottom:1px solid #e2e8f0"><td style="padding:10px">{{ $r['invoice'] }} / {{ $r['klien'] }}</td><td>{{ $r['rincian'] }}</td>@foreach(['diterima','penggunaan','pengembalian','sisa'] as $k)<td style="text-align:right;padding:10px">{{ $rp($r[$k]) }}</td>@endforeach</tr>@endforeach
        <tr><th colspan="2">Total</th>@foreach($mutasi['total'] as $n)<th style="text-align:right;padding:10px">{{ $rp($n) }}</th>@endforeach</tr></tbody></table>
        <p style="margin-top:12px">Pratinjau atau simpan mutasi. Server memeriksa saldo dan jurnal saat penyimpanan.</p>
        <button type="button" data-titipan-open="penggunaan" aria-pressed="false" style="padding:10px;border:1px solid #cbd5e1">Penggunaan Dana</button>
        <button type="button" data-titipan-open="pengembalian" aria-pressed="false" style="padding:10px;border:1px solid #cbd5e1">Pengembalian Dana</button>
        <section id="titipan-form-panel" hidden style="margin-top:16px;border:1px solid #cbd5e1;border-radius:8px;padding:16px">
            <h2 id="titipan-form-title" style="font-weight:700;margin-bottom:12px"></h2>
            <form id="titipan-preview-form" data-store="{{ route('pembukuan.data.dana-titipan.store') }}" autocomplete="off" method="post" action="{{ route('pembukuan.data.dana-titipan.preview') }}">
                @csrf
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px">
                    <label>Rincian Invoice / Klien<select name="invoice_rincian_id" required style="display:block;width:100%;border:1px solid #cbd5e1;padding:8px"><option value="">Pilih rincian titipan</option>@foreach($mutasi['rows'] as $row) @if(bccomp($row['sisa'],'0',2)>0)<option value="{{ $row['id'] }}" data-sisa="{{ $row['sisa'] }}">{{ $row['invoice'] }} / {{ $row['klien'] }} / {{ $row['rincian'] }}</option>@endif @endforeach</select></label>
                    <label>Sisa teralokasi (belum terverifikasi)<output id="titipan-sisa" style="display:block;padding:8px">—</output></label>
                    <label>Tanggal<input name="tanggal" type="hidden" value="{{ now()->toDateString() }}" data-max="{{ now()->toDateString() }}"><input name="tanggal_tampil" type="text" inputmode="numeric" required maxlength="10" placeholder="dd-mm-yyyy" value="{{ now()->format('d-m-Y') }}" style="display:block;width:100%;border:1px solid #cbd5e1;padding:8px"></label>
                    <label>Jumlah (Rp)<input name="jumlah" type="text" inputmode="decimal" required maxlength="24" placeholder="10.000.000" style="display:block;width:100%;border:1px solid #cbd5e1;padding:8px"></label>
                    <label>Sumber pembayaran<select name="metode" required style="display:block;width:100%;border:1px solid #cbd5e1;padding:8px"><option value="">Pilih sumber</option><option value="tunai">Kas / Tunai</option><option value="transfer">Bank / Transfer</option></select></label>
                </div>
                <details id="titipan-extra" class="dt-extra"><summary>Informasi Tambahan (Opsional)</summary>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px">
                    <label>Penerima (Opsional)<input name="penerima" maxlength="200" style="display:block;width:100%;border:1px solid #cbd5e1;padding:8px"></label>
                    <label id="titipan-keterangan-label"><span id="titipan-keterangan-text">Keterangan (Opsional)</span><textarea name="keterangan" maxlength="1000" style="display:block;width:100%;border:1px solid #cbd5e1;padding:8px"></textarea></label>
                </div>
                </details>
                <p id="titipan-preview-result" role="status" aria-live="polite" class="dt-result"></p>
                <button type="button" id="titipan-preview" style="padding:10px;border:1px solid #cbd5e1">Pratinjau</button>
                <button type="button" id="titipan-save" style="padding:10px;background:#0f766e;color:white">Simpan</button>
                <button type="button" id="titipan-close" style="padding:10px;border:1px solid #cbd5e1">Batal</button>
            </form>
        </section>
    </div>
    <div class="dt-card">
        <h2 style="font-weight:700">Riwayat Mutasi Keluar</h2>
        <table style="width:100%;border-collapse:collapse;font-size:14px;min-width:950px">
            <thead style="background:#f1f5f9"><tr>
                @foreach(['No.','Tanggal','Invoice','Klien','Rincian','Jenis','Sumber','Informasi Tambahan'] as $h)
                    <th scope="col" style="text-align:left">{{ $h }}</th>
                @endforeach
                <th scope="col" style="text-align:right">Jumlah (Rp)</th>
            </tr></thead>
            <tbody>
                @forelse($mutasi['riwayat'] as $m)
                    @php $identitas = $mutasi['rows'][$m->invoice_rincian_id] ?? []; @endphp
                    <tr style="border-bottom:1px solid #e2e8f0">
                        <td>{{ $loop->iteration }}</td>
                        <td style="white-space:nowrap">{{ \Carbon\Carbon::parse($m->tanggal)->format('d-m-Y') }}</td>
                        <td>{{ $identitas['invoice'] ?? ('ID '.$m->invoice_id) }}</td>
                        <td>{{ $identitas['klien'] ?? '—' }}</td>
                        <td>{{ $identitas['rincian'] ?? ('ID '.$m->invoice_rincian_id) }}</td>
                        <td><span style="display:inline-block;border-radius:6px;padding:4px 8px;font-weight:600;background:{{ $m->jenis === 'penggunaan' ? '#fff7ed' : '#eff6ff' }};color:{{ $m->jenis === 'penggunaan' ? '#9a3412' : '#1e40af' }}">{{ ucfirst($m->jenis) }}</span></td>
                        <td>{{ ['tunai'=>'Kas / Tunai','transfer'=>'Bank / Transfer'][$m->metode] ?? $m->metode }}</td>
                        <td style="min-width:140px;overflow-wrap:anywhere;white-space:pre-wrap">@if(trim((string)$m->penerima) !== '')Penerima: {{ $m->penerima }}@endif @if(trim((string)$m->keterangan) !== ''){{ $m->keterangan }}@endif @if(trim((string)$m->bukti) !== '')Bukti: {{ $m->bukti }}@endif @if(trim((string)$m->penerima) === '' && trim((string)$m->keterangan) === '' && trim((string)$m->bukti) === '')—@endif</td>
                        <td style="text-align:right;white-space:nowrap">{{ $rp($m->jumlah) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="text-align:center;color:#64748b">Belum ada mutasi keluar.</td></tr>
                @endforelse
            </tbody>
            <tfoot style="background:#f1f5f9"><tr><th colspan="8" scope="row" style="text-align:left">Total Mutasi Keluar</th><th style="text-align:right">{{ $rp(bcadd($mutasi['total']['penggunaan'], $mutasi['total']['pengembalian'], 2)) }}</th></tr></tfoot>
        </table>
    </div>
    @foreach(['kelompok'=>'Ringkasan per rincian Invoice','rincian'=>'Riwayat penerimaan titipan'] as $key=>$judul)
    <div class="dt-card">
        <h2 style="font-weight:700;margin-bottom:12px">{{ $judul }}</h2>
        <table style="width:100%;border-collapse:collapse;font-size:14px"><thead style="background:#f1f5f9"><tr>
        @foreach(['Order','Invoice','Klien','Rincian'] as $h)<th style="padding:10px;text-align:left">{{ $h }}</th>@endforeach
        @if($key==='rincian')<th>Kwitansi</th><th>Tanggal</th>@endif<th style="padding:10px;text-align:right">Diterima (Rp)</th></tr></thead><tbody>
        @forelse($data[$key] as $row)
        @php $r=(array)$row; @endphp
        <tr style="border-bottom:1px solid #e2e8f0">
        @foreach([$r['order']??$r['nomor_order'],$r['invoice']??$r['nomor_invoice'],$r['klien']??$r['nama_klien'],$r['rincian']??$r['uraian_biaya']] as $v)<td style="padding:10px">{{ $v }}</td>@endforeach
        @if($key==='rincian')<td>{{ $r['nomor_kwitansi'] }}</td><td>{{ \Carbon\Carbon::parse($r['tanggal_kwitansi'])->format('d-m-Y') }}</td>@endif
        <td style="padding:10px;text-align:right">{{ $rp($r['diterima']??$r['jumlah']) }}</td></tr>
        @empty<tr><td colspan="7" style="padding:12px">Belum ada penerimaan titipan teralokasi.</td></tr>@endforelse
        </tbody></table>
    </div>
    @endforeach
</div>
<style>
.dt-modern .dt-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:16px;margin-bottom:18px}
.dt-modern .dt-stat,.dt-modern .dt-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:22px;box-shadow:0 3px 12px #172b4d08}
.dt-modern .dt-stat{border-top:4px solid #42658d;display:grid;gap:8px;min-width:0}.dt-modern .dt-stat strong{font-size:clamp(18px,1.5vw,25px);font-weight:750;overflow-wrap:anywhere;font-variant-numeric:tabular-nums}.dt-modern .dt-stat span,.dt-modern .dt-stat small{color:#64748b}.dt-modern .dt-sisa{border-top-color:#0f766e}.dt-modern .dt-penggunaan{border-top-color:#b7791f}.dt-modern .dt-pengembalian{border-top-color:#64748b}
.dt-modern .dt-notice{background:#f8fafc;border:1px solid #cbd5e1;border-left:4px solid #64748b;border-radius:12px;padding:16px 20px;margin-bottom:20px;color:#334155;font-size:13px;line-height:1.65}
.dt-modern .dt-card{margin-bottom:20px;overflow-x:auto}.dt-modern .dt-card h2{font-size:17px;color:#172b4d;margin-bottom:14px}.dt-modern table{min-width:620px;font-variant-numeric:tabular-nums}.dt-modern th{font-weight:650;color:#334155}.dt-modern td,.dt-modern th{padding:12px!important}.dt-modern tbody tr:hover{background:#f8fafc}
.dt-modern button{border-radius:9px!important;font-weight:600;font-size:14px;padding:10px 16px!important;margin:6px 5px 0 0;cursor:pointer;transition:background .15s}.dt-modern button[data-titipan-open][aria-pressed="true"],.dt-modern #titipan-preview{background:#192e4d;color:#fff;border-color:#192e4d!important}.dt-modern button[data-titipan-open][aria-pressed="false"],.dt-modern #titipan-close{background:#fff;color:#192e4d}.dt-modern button:not(:disabled):hover{filter:brightness(.94)}.dt-modern button:disabled{cursor:not-allowed;background:#e2e8f0;color:#64748b;opacity:1!important}
.dt-modern #titipan-form-panel{background:#f8fafc;border-radius:14px!important;padding:22px!important}.dt-modern #titipan-form-panel[hidden]{display:none!important}.dt-modern form label{font-size:13px;font-weight:600;color:#334155;min-width:0}.dt-modern form input:not([type=hidden]),.dt-modern form select,.dt-modern form textarea{border-radius:9px!important;background:#fff;min-height:42px;margin-top:6px;font-size:14px;font-weight:400;color:#172b4d}.dt-modern form :is(input,select,textarea):focus{outline:2px solid #93b4d8;outline-offset:1px}.dt-modern #titipan-sisa{font-size:18px;font-weight:700;color:#0f766e;margin-top:6px}.dt-modern .dt-result:not(:empty){padding:14px 16px;background:#eaf4f3;border:1px solid #b9d8d4;border-radius:10px;margin:16px 0;color:#134e4a;white-space:pre-line}.dt-modern .dt-result[data-error="true"]{background:#fff1f2;border-color:#fecdd3;color:#9f1239}
@@media(max-width:640px){.dt-modern .dt-card,.dt-modern #titipan-form-panel{padding:14px!important}.dt-modern .dt-summary{grid-template-columns:1fr}}
.dt-modern .dt-extra{margin-top:16px;padding:12px 14px;border:1px solid #cbd5e1;border-radius:10px;background:#fff}.dt-modern .dt-extra summary{cursor:pointer;font-weight:600;color:#334155}.dt-modern .dt-extra[open] summary{margin-bottom:12px}
</style>
@endsection
