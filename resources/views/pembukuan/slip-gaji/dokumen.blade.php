@php
$rp=fn($v)=>number_format($v,0,',','.');
$terbilang=function(int $n) use (&$terbilang): string {
    $kata=['nol','satu','dua','tiga','empat','lima','enam','tujuh','delapan','sembilan','sepuluh','sebelas'];
    if($n<12) return $kata[$n];
    if($n<20) return $terbilang($n-10).' belas';
    if($n<100) return $terbilang(intdiv($n,10)).' puluh'.($n%10?' '.$terbilang($n%10):'');
    if($n<200) return 'seratus'.($n%100?' '.$terbilang($n%100):'');
    if($n<1000) return $terbilang(intdiv($n,100)).' ratus'.($n%100?' '.$terbilang($n%100):'');
    if($n<2000) return 'seribu'.($n%1000?' '.$terbilang($n%1000):'');
    foreach([1000000000000=>'triliun',1000000000=>'miliar',1000000=>'juta',1000=>'ribu'] as $unit=>$label) {
        if($n >= $unit) return $terbilang(intdiv($n,$unit)).' '.$label.($n%$unit?' '.$terbilang($n%$unit):'');
    }
    return '';
};
@endphp
<article class="slip-paper">
<header class="slip-kop"><h2>NOTARIS &amp; PPAT</h2><h3>{{ $namaNotaris ?: 'Identitas kantor belum tersedia' }}</h3>
@if($profile)<div>{{ $profile->alamat_kantor }} @if($profile->kantor_rt || $profile->kantor_rw) RT {{ $profile->kantor_rt }} / RW {{ $profile->kantor_rw }} @endif</div><div>{{ $wilayahKantor }} {{ $profile->kantor_kode_pos }}</div><div>{{ implode(' | ',array_filter([$profile->telepon_kantor,$profile->email_kantor])) }}</div>@endif
</header>
<h1>SLIP GAJI KARYAWAN</h1>
<table class="slip-ident"><tr><td>Nomor Slip</td><td>: {{ $r->nomor_slip }}</td></tr><tr><td>Nama Karyawan</td><td>: {{ $r->nama_karyawan }}</td></tr><tr><td>Jabatan</td><td>: {{ $r->jabatan ?: '—' }}</td></tr><tr><td>Periode</td><td>: {{ \Carbon\Carbon::create($r->tahun,$r->bulan,1)->locale('id')->translatedFormat('F Y') }}</td></tr><tr><td>Status</td><td>: {{ $r->status==='dibayar'?'Dibayar':($r->status==='belum_dibayar'?'Belum Dibayar':$r->status) }}</td></tr></table>
<div class="slip-payment"><div>GAJI BERSIH (Rp)</div><strong>{{ $rp($r->neto) }}</strong></div>
<p class="slip-words"><strong>Terbilang:</strong> {{ ucfirst($terbilang((int)$r->neto)) }} rupiah</p>
<h4>RINCIAN GAJI</h4>
<table class="slip-lines"><thead><tr><th>Uraian</th><th>Jumlah (Rp)</th></tr></thead><tbody>
@foreach([['A. Penghasilan',$income,$r->bruto],['B. Potongan',$deduction,$r->total_potongan]] as [$heading,$fields,$total])
<tr class="slip-section"><td colspan="2">{{ $heading }}</td></tr>
@foreach($fields as $key=>$label) @if($r->$key>0)<tr><td>{{ $label }}</td><td>{{ $rp($r->$key) }}</td></tr>@endif @endforeach
<tr class="slip-total"><td>Total {{ $loop->first?'Penghasilan':'Potongan' }}</td><td>{{ $rp($total) }}</td></tr>
@endforeach
<tr class="slip-net"><td>GAJI BERSIH</td><td>Rp {{ $rp($r->neto) }}</td></tr></tbody></table>
@if($r->keterangan)<p class="slip-note">Keterangan: {{ $r->keterangan }}</p>@endif
@if($r->status!=='dibayar')<p class="slip-note"><strong>Belum merupakan bukti pembayaran.</strong></p>@endif
<table class="slip-sign"><tr><td>Karyawan</td><td>Notaris &amp; PPAT</td></tr><tr><td class="slip-sign-space"></td><td></td></tr><tr><td>{{ $r->nama_karyawan }}</td><td>{{ $namaNotaris ?: '________________' }}</td></tr></table>
<footer>Dokumen bersifat pribadi dan rahasia.</footer></article>
