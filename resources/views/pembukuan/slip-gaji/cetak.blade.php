<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Slip Gaji {{ $r->nomor_slip }}</title>
@include('pembukuan.slip-gaji.dokumen-style')
</head><body class="slip-document-page">
<nav class="print-tools"><a href="{{ route('pembukuan.slip-gaji.show',$r->id) }}">Kembali ke Detail</a><a href="{{ route('pembukuan.slip-gaji.pdf',$r->id) }}">Unduh PDF</a><button type="button" id="printSlip">Cetak Slip Gaji</button></nav>
@if(!$profile || blank($profile->nama_lengkap) || blank($profile->alamat_kantor))<p class="print-tools">Profil kantor belum lengkap. Lengkapi Input Data Notaris &amp; PPAT sebelum menerbitkan dokumen.</p>@endif
@include('pembukuan.slip-gaji.dokumen')
<script>document.getElementById('printSlip').addEventListener('click',function(){window.print();}); window.addEventListener('load',function(){window.print();},{once:true});</script>
</body></html>
