@extends('layouts.app')
@section('page-title','Finalisasi SPT Tahunan')
@section('content')
<style>
.spt-finalisasi .spt-confirm-row { display:flex; align-items:flex-start; gap:10px; margin:12px 0; }
.spt-finalisasi .spt-confirm-row input[type=checkbox] { width:18px !important; height:18px !important; min-height:0 !important; padding:0 !important; margin:2px 0 0 !important; flex:0 0 18px; accent-color:#303f65; }
.spt-finalisasi .spt-check-ok { color:#166534; font-weight:600; }
.spt-finalisasi .spt-check-fail { color:#b91c1c; font-weight:600; }
</style>
<div class="spt-page spt-modern spt-finalisasi"><header class="spt-header"><div><h1>Finalisasi dan Pengarsipan — {{ $spt->tahun_pajak }}</h1><p>{{ $spt->status }}</p></div><a class="spt-btn" href="{{ route('pembukuan.spt-tahunan.show',$spt) }}">Kembali</a></header>
@if(session('success'))<div class="spt-panel" id="sptNotifikasiSuccess">{{ session('success') }}</div>@endif
@if($errors->any())<div class="spt-panel spt-error">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
@if($spt->status==='draft')
<section class="spt-panel"><h2>Checklist Sistem</h2><table><thead><tr><th>Pemeriksaan</th><th>Status</th></tr></thead><tbody>@foreach($checks as $label=>$ok)<tr><td>{{ $label }}</td><td class="{{ $ok ? 'spt-check-ok' : 'spt-check-fail' }}">{{ $ok?'Memenuhi':'Belum memenuhi' }}</td></tr>@endforeach</tbody></table><p>Sinkronkan harta dan hutang setelah akhir tahun, periksa kode dan tahun perolehan, lalu simpan ulang perhitungan jika jurnal berubah. Data manual lama perlu diperiksa dan disimpan ulang.</p></section>
<section class="spt-panel"><h2>Konfirmasi Wajib Pajak</h2><p>Validasi internal tidak menggantikan pemeriksaan ketentuan pajak atau validasi DJP.</p><form method="POST" action="{{ route('pembukuan.spt-tahunan.finalize',$spt) }}" data-bupot-confirm="Finalisasi dan kunci SPT?">@csrf<input type="hidden" name="versi" value="{{ $data['versi'] }}">
@foreach(['identitas'=>'Identitas dan status PTKP telah diperiksa.','penghasilan'=>'Seluruh penghasilan, termasuk final dan bukan objek pajak, telah diperiksa; bruto profesi tidak dikurangi potongan.','metode'=>'Metode, norma dan pemberitahuan NPPN atau rekonsiliasi fiskal telah diperiksa.','pendukung'=>'Harta, hutang, kredit pajak dan dokumen sah telah direkonsiliasi per akhir tahun; tidak ada duplikasi.','cakupan'=>'Tidak ada kondisi pajak yang belum didukung sistem atau penghasilan/kredit yang belum tercakup dalam rekap.','bukan_uji'=>'Seluruh data merupakan data sebenarnya, bukan simulasi atau pengujian.'] as $k=>$label)<p><label class="spt-confirm-row"><input type="checkbox" name="{{ $k }}" value="1" required> {{ $label }}</label></p>@endforeach
<button class="spt-btn spt-primary" @disabled(in_array(false,array_map('boolval',$checks),true))>Finalisasi SPT</button></form></section>
@else
<section class="spt-panel"><h2>Arsip Final</h2><p>Data terkunci sejak {{ $spt->finalisasi_at }}.</p><a class="spt-btn spt-primary" href="{{ route('pembukuan.spt-tahunan.rekap',$spt) }}">Cetak PDF Rekap Internal</a></section>
@if($spt->status==='siap_lapor')<section class="spt-panel"><h2>Catat Pelaporan DJP</h2><form method="POST" enctype="multipart/form-data" action="{{ route('pembukuan.spt-tahunan.report',$spt) }}" data-bupot-confirm="Arsipkan pelaporan SPT?">@csrf<div class="spt-filter"><label>Tanggal Pelaporan<input name="tanggal_lapor" type="date" required max="{{ now()->toDateString() }}"></label><label>Nomor BPE<input name="nomor_bpe" required maxlength="150"></label><label>Dokumen BPE<input type="file" name="dokumen" accept=".pdf,.jpg,.jpeg,.png" required></label></div><p><label class="spt-confirm-row"><input type="checkbox" name="konfirmasi" value="1" required> SPT benar-benar telah dilaporkan melalui DJP dan BPE sesuai.</label></p><button class="spt-btn spt-primary">Simpan Pelaporan</button></form></section>@else<section class="spt-panel"><h2>Bukti Penerimaan Elektronik</h2><p>{{ $spt->tanggal_lapor }} — {{ $spt->nomor_bpe }}</p><a class="spt-btn" href="{{ route('pembukuan.spt-tahunan.bpe',$spt) }}">Unduh BPE</a></section>@endif
@endif
<section class="spt-panel"><h2>Riwayat Finalisasi dan Pelaporan</h2><table><thead><tr><th>Waktu</th><th>Aktivitas</th><th>Catatan</th></tr></thead><tbody>@forelse($history as $item)<tr><td>{{ $item->created_at }}</td><td>{{ $item->aktivitas }}</td><td>{{ $item->catatan }}</td></tr>@empty<tr><td colspan="3">Belum ada aktivitas finalisasi.</td></tr>@endforelse</tbody></table></section></div>
@endsection
