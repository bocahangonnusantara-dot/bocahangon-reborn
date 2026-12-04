@php
$layakSusut = $aset->peruntukan === 'usaha' && $aset->status === 'aktif' && in_array((string)$aset->akun->kode_akun,['1420','1500','1600','1700'],true) && $aset->tanggal_perolehan && \App\Models\PembukuanTransaksi::where('sumber_kunci','aset:'.$aset->id.':buat')->where('status','aktif')->exists();
$riwayatSusut = \Illuminate\Support\Facades\DB::table('pembukuan_aset_penyusutan')->where('aset_id',$aset->id)->orderBy('periode')->get();
$akhirSusut = $riwayatSusut->last();
$nomorSusut = \App\Models\PembukuanTransaksi::whereIn('id',$riwayatSusut->pluck('transaksi_id'))->pluck('nomor_transaksi','id');
$nextSusut = $akhirSusut ? \Carbon\Carbon::createFromFormat('!Y-m',$akhirSusut->periode)->addMonth()->format('Y-m') : $aset->tanggal_perolehan?->format('Y-m');
$bolehSusut = $layakSusut && (!$akhirSusut || $riwayatSusut->count() < $akhirSusut->masa_manfaat);
$formatSusut = fn($n) => number_format((float)$n, fmod((float)$n,1)==0 ? 0 : 2, ',', '.');
$labelSusut = fn($p) => \Carbon\Carbon::createFromFormat('!Y-m',$p)->locale('id')->translatedFormat('F Y');
@endphp
<section class="pembukuan-aset-panel pembukuan-aset-detail-section" id="panelPenyusutan" style="margin-top:16px;padding:18px;background:white;border:1px solid #dbe2ea;border-radius:12px;font-size:13px">
<h2><span class="pembukuan-aset-section-icon" aria-hidden="true">📊</span> Informasi Penyusutan Aset</h2>
@if(session('penyusutan_sukses'))<p role="status" data-susut-success style="color:#166534">{{ session('penyusutan_sukses') }}</p>@endif
@if($errors->any())<div role="alert" data-susut-error style="color:#b91c1c">@foreach($errors->all() as $pesan)<p>{{ $pesan }}</p>@endforeach</div>@endif
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:10px;margin:12px 0">
@foreach(['Nilai Perolehan'=>$aset->nilai_perolehan,'Akumulasi Penyusutan'=>$akhirSusut->akumulasi ?? 0,'Nilai Buku'=>$akhirSusut->nilai_buku ?? $aset->nilai_perolehan] as $label=>$nilai)
<div class="pembukuan-aset-detail-field" style="padding:12px"><span>{{ $label }}</span><div>Rp {{ $formatSusut($nilai) }}</div></div>
@endforeach
</div>
@if($bolehSusut)
<form id="formPenyusutanAset" method="POST" action="{{ route('pembukuan.akun.aset.penyusutan',$aset->id) }}" style="display:flex;flex-wrap:wrap;gap:12px;align-items:end;margin:16px 0">
@csrf
<label style="flex:1;min-width:140px;font-weight:600">Masa Manfaat (bulan)<input style="display:block;width:100%;border:1px solid #cbd5e1;padding:10px;border-radius:8px" type="number" name="masa_manfaat" min="1" max="600" required value="{{ $akhirSusut->masa_manfaat ?? old('masa_manfaat',48) }}" @if($akhirSusut) readonly @endif></label>
<label style="flex:1;min-width:140px;font-weight:600">Nilai Residu (Rp)<input id="residuSusutTampilan" style="display:block;width:100%;border:1px solid #cbd5e1;padding:10px;border-radius:8px" type="text" inputmode="decimal" required value="{{ $formatSusut($akhirSusut->nilai_residu ?? old('nilai_residu',0)) }}" @if($akhirSusut) readonly @endif><input type="hidden" name="nilai_residu" value="{{ $akhirSusut->nilai_residu ?? old('nilai_residu',0) }}"></label>
<label style="flex:1;min-width:140px;font-weight:600">Periode<input style="display:block;width:100%;border:1px solid #cbd5e1;padding:10px;border-radius:8px;background:#f8fafc" readonly value="{{ $labelSusut($nextSusut) }}"><input type="hidden" name="periode" value="{{ $nextSusut }}"></label>
<button style="background:#394365;color:white;padding:11px 16px;border-radius:8px;font-weight:600;{{ $nextSusut > now()->format('Y-m') ? 'opacity:.5;cursor:not-allowed' : '' }}" type="submit" @disabled($nextSusut > now()->format('Y-m'))>Proses Penyusutan Bulanan</button>
</form>
@if($nextSusut > now()->format('Y-m'))<p class="pembukuan-aset-detail-catatan">Periode berikutnya belum tiba: {{ $labelSusut($nextSusut) }}.</p>@endif
@else<p class="pembukuan-aset-detail-catatan">Penyusutan tidak tersedia atau masa manfaat telah selesai.</p>@endif
<h2 style="margin-top:18px">Riwayat Penyusutan</h2>
<div class="pembukuan-aset-table-wrapper"><table class="pembukuan-aset-table"><thead><tr><th>Periode</th><th>Beban (Rp)</th><th>Akumulasi (Rp)</th><th>Nilai Buku (Rp)</th><th>Nomor Transaksi</th></tr></thead><tbody>
@forelse($riwayatSusut as $r)<tr><td>{{ $labelSusut($r->periode) }}</td><td class="pembukuan-aset-nominal">{{ $formatSusut($r->nominal) }}</td><td class="pembukuan-aset-nominal">{{ $formatSusut($r->akumulasi) }}</td><td class="pembukuan-aset-nominal">{{ $formatSusut($r->nilai_buku) }}</td><td>{{ $nomorSusut[$r->transaksi_id] ?? '—' }}</td></tr>@empty<tr><td colspan="5">Belum ada penyusutan.</td></tr>@endforelse
</tbody></table></div></section>
