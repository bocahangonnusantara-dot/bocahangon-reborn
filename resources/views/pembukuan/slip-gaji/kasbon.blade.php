@php
 $alokasi=old('alokasi',collect($r->alokasi_kasbon??[])->pluck('nominal','piutang_id')->all());
@endphp
<div style="margin-top:16px" id="sgKasbon" data-employee="{{ $r->employee_id??'' }}">
<h3>Rincian Potongan Kasbon</h3>
<p>Isi nominal potongan pada kasbon milik karyawan. Nol berarti tidak dipotong. Saldo baru berkurang saat pembayaran gaji.</p>
@if(isset($r) && $r->kasbon>0 && empty($r->alokasi_kasbon))<p>Potongan lama belum terhubung. Masukkan kembali alokasi kasbon sebelum menyimpan.</p>@endif
<div class="sg-scroll"><table><thead><tr><th>Nomor Piutang</th><th>Tanggal</th><th>Nominal Awal (Rp)</th><th>Sisa (Rp)</th><th>Potongan (Rp)</th></tr></thead><tbody>
@foreach($kasbonList as $p)
<tr data-kasbon-employee="{{ $p['employee_id'] }}" hidden><td>{{ $p['nomor'] }}</td><td>{{ $p['tanggal'] }}</td><td class="sg-num">{{ number_format($p['nominal'],0,',','.') }}</td><td class="sg-num">{{ number_format($p['sisa'],0,',','.') }}</td><td><input disabled data-kasbon-amount data-max="{{ floor($p['sisa']) }}" name="alokasi[{{ $p['id'] }}]" type="text" inputmode="numeric" autocomplete="off" style="text-align:right" value="{{ $alokasi[$p['id']]??0 }}"></td></tr>
@endforeach
</tbody></table></div><p id="sgKasbonEmpty">Tidak ada kasbon tersedia untuk karyawan terpilih.</p>
</div>
