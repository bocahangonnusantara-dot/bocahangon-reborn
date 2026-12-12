@extends('layouts.app')
@php
    $judulForm = match($jenis) {
        'tambah_modal' => 'Tambah Modal',
        'tarik_modal' => 'Tarik Modal',
        'modal_awal' => 'Set Modal Awal',
        default => 'Tambah '.$judul,
    };
@endphp

@section('page-title', $judulForm)
@section('content')
<div class="transaksi-form-page">
 <div class="transaksi-form-header"><div><div class="transaksi-form-breadcrumb">Pembukuan / Transaksi / {{ $judul }}</div><h1>{{ $judulForm }}</h1><p>Nomor transaksi diterbitkan otomatis saat disimpan.</p></div><a class="transaksi-form-btn-kembali" href="{{ route($basis) }}">&larr; Kembali</a></div>
 @if($errors->any())<div class="transaksi-form-error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
 @if($jenis==='modal_awal')<div class="transaksi-form-informasi">Saldo awal hanya dapat dicatat sebelum transaksi pertama. Masukkan seluruh saldo awal dalam satu transaksi.</div>@endif
 <form id="formTransaksiPembukuan" method="POST" action="{{ route($basis.'.store') }}" data-manual="{{ $manual ? '1' : '0' }}">
 @csrf<input type="hidden" name="request_id" value="{{ old('request_id',$requestId) }}">
 <div class="transaksi-form-panel"><div class="transaksi-form-panel-header"><h2>01. Identitas transaksi</h2></div><div class="transaksi-form-grid">
 <div class="transaksi-form-field"><label>Tanggal transaksi</label><input type="date" name="tanggal_transaksi" required max="{{ now()->toDateString() }}" value="{{ old('tanggal_transaksi',now()->toDateString()) }}"></div>
 <div class="transaksi-form-field"><label>{{ $jenis==='pengeluaran' ? 'Nama Pihak / Penerima Pembayaran' : 'Nama pihak' }}</label><input name="nama_pihak" maxlength="255" value="{{ old('nama_pihak') }}"></div>
 <div class="transaksi-form-field"><label>Uraian</label><textarea name="uraian" required maxlength="5000">{{ old('uraian') }}</textarea></div>
 <div class="transaksi-form-field"><label>Nomor referensi</label><input name="nomor_referensi" maxlength="150" value="{{ old('nomor_referensi') }}"></div>
 <div class="transaksi-form-field"><label>Keterangan</label><textarea name="keterangan" maxlength="5000">{{ old('keterangan') }}</textarea></div></div></div>
 @if($jenis==='pengeluaran')
 <div class="transaksi-form-panel" id="lrExpenseLink"><div class="transaksi-form-panel-header"><h2>02. Pengaitan pekerjaan</h2></div>
 <div class="transaksi-form-grid">
 <div class="transaksi-form-field"><label for="lrKind">Jenis pengeluaran</label><select id="lrKind"><option value="general">Pengeluaran umum kantor</option><option value="order" @selected(old('order_rincian_id'))>Pengeluaran terkait Order Pekerjaan</option></select></div>
 <div class="transaksi-form-field" data-lr-field><label for="lrOrder">Nomor Order</label><select id="lrOrder"><option value="">Pilih Order</option>@foreach($pilihanPekerjaan as $order)<option value="{{ $order->id }}" data-client="{{ $order->nama_klien }}">{{ $order->nomor_order }} - {{ $order->nama_klien }}</option>@endforeach</select></div>
 <div class="transaksi-form-field" data-lr-field><label for="lrClient">Nama Klien (otomatis)</label><input id="lrClient" readonly></div>
 <div class="transaksi-form-field" data-lr-field><label for="order_rincian_id">Rincian Pekerjaan</label><select id="order_rincian_id" name="order_rincian_id"><option value="">Pilih rincian pekerjaan</option>
 @foreach($pilihanPekerjaan as $order)
 @foreach($order->rincian->sortBy('urutan')->values() as $detail)
 <option value="{{ $detail->id }}" data-order="{{ $order->id }}" @selected((string)old('order_rincian_id') === (string)$detail->id)>{{ $loop->iteration }}. {{ $detail->uraian_layanan }} - Rp{{ number_format((float)$detail->jumlah, 0, ',', '.') }}</option>
 @endforeach
 @endforeach
 </select></div></div></div>
 <script>
 (() => {
 const root = document.getElementById('lrExpenseLink');
 const kind = root.querySelector('#lrKind'), order = root.querySelector('#lrOrder'), client = root.querySelector('#lrClient'), detail = root.querySelector('#order_rincian_id');
 const options = Array.from(detail.options).slice(1).map(o => o.cloneNode(true));
 const initial = detail.value;
 const initialOption = options.find(o => o.value === initial);
 if (initialOption) order.value = initialOption.dataset.order;
 function refresh(keep = '') {
   const linked = kind.value === 'order';
   root.querySelectorAll('[data-lr-field]').forEach(el => { el.style.display = linked ? '' : 'none'; });
   order.disabled = !linked; order.required = linked;
   if (!linked) order.value = '';
   client.value = linked ? (order.selectedOptions[0]?.dataset.client || '') : '';
   detail.replaceChildren(new Option('Pilih rincian pekerjaan', ''));
   if (linked) options.filter(o => o.dataset.order === order.value).forEach(o => detail.append(o.cloneNode(true)));
   detail.value = keep;
   if (detail.selectedIndex < 0) detail.value = '';
   detail.disabled = !linked; detail.required = linked;
 }
 kind.addEventListener('change', () => refresh());
 order.addEventListener('change', () => refresh());
 refresh(initial);
 })();
 </script>
 @endif
 <div class="transaksi-form-panel"><div class="transaksi-form-panel-header"><h2>{{ $jenis==='pengeluaran' ? '03' : '02' }}. Rincian jurnal</h2></div>
 @if(!$manual)

<div class="transaksi-jurnal-wrapper">

    <div class="trx-jurnal-tetap">

        @foreach(['debit'=>$akunDebit,'kredit'=>$akunKredit] as $sisi=>$opsi)

        <div class="trx-jurnal-tetap-row">

            <div class="trx-jurnal-nomor">
                {{ $loop->iteration }}
            </div>

            <div class="transaksi-form-field">

                <label>
                    {{ match($jenis) {
                        'pemasukan' => $sisi==='debit'
                            ? 'Kas / Bank penerima'
                            : 'Akun pendapatan',
                        'pengeluaran' => $sisi==='debit'
                            ? 'Akun beban'
                            : 'Kas / Bank pembayar',
                        'tambah_modal' => $sisi==='debit'
                            ? 'Kas / Bank penerima'
                            : 'Akun modal',
                        'tarik_modal' => $sisi==='debit'
                            ? 'Akun prive'
                            : 'Kas / Bank pembayar'
                    } }}
                </label>

                <select name="akun_{{ $sisi }}" required>

                    <option value="">Pilih akun</option>

                    @foreach($opsi as $a)
                        <option value="{{ $a->id }}"
                            @selected(old('akun_'.$sisi)==$a->id)>
                            {{ $a->kode_akun }} - {{ $a->nama_akun }}
                        </option>
                    @endforeach

                </select>

            </div>

            <div class="transaksi-form-field">

                <label>Debit (Rp)</label>

                @if($sisi==='debit')

                    <input
                        class="trx-money"
                        inputmode="decimal"
                        required
                        name="nominal"
                        value="{{ old('nominal') }}"
                        placeholder="0">

                @else

                    <input value="0" readonly>

                @endif

            </div>

            <div class="transaksi-form-field">

                <label>Kredit (Rp)</label>

                @if($sisi==='kredit')

                    <input
                        id="trxKreditOtomatis"
                        value="0"
                        readonly>

                @else

                    <input value="0" readonly>

                @endif

            </div>

        </div>

        @endforeach

    </div>

</div>

@else
 <div class="transaksi-jurnal-wrapper"><div id="trxRows">@foreach(old('jurnal',[[],[]]) as $i=>$baris)<div class="trx-line transaksi-jurnal-grid"><div class="transaksi-form-field"><label>Akun</label><select data-key="akun_id" name="jurnal[{{ $i }}][akun_id]" required><option value="">Pilih akun</option>@foreach($akunDebit as $a)<option value="{{ $a->id }}" @selected(($baris['akun_id']??null)==$a->id)>{{ $a->kode_akun }} - {{ $a->nama_akun }}</option>@endforeach</select></div>@foreach(['debit','kredit'] as $sisi)<div class="transaksi-form-field"><label>{{ ucfirst($sisi) }} (Rp)</label><input class="trx-money" data-key="{{ $sisi }}" name="jurnal[{{ $i }}][{{ $sisi }}]" inputmode="decimal" required value="{{ $baris[$sisi]??'0' }}"></div>@endforeach<button type="button" class="transaksi-form-btn-batal trx-remove" title="Hapus baris">Hapus</button></div>@endforeach</div></div>
 <button type="button" id="trxAdd" class="transaksi-form-btn-batal">+ Tambah akun</button>
 @endif
 <div class="transaksi-form-ringkasan"><div><span>Total Debit</span><strong id="trxDebit">Rp 0</strong></div><div><span>Total Kredit</span><strong id="trxKredit">Rp 0</strong></div><div><span>Status jurnal</span><strong id="trxStatus" class="transaksi-jurnal-status">Belum lengkap</strong></div></div></div>
 <div class="transaksi-form-actions"><a class="transaksi-form-btn-batal" href="{{ route($basis) }}">Batal</a><button id="trxSave" class="transaksi-form-btn-simpan" type="submit" disabled>Simpan Transaksi</button></div>
 </form>
</div>
@endsection
