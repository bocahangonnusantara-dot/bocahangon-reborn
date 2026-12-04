<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Slip Gaji {{ $r->nomor_slip }}</title>
@include('pembukuan.slip-gaji.dokumen-style')
<style>@page { margin: 0; }
html { margin: 0; padding: 0; }
body { margin: 15mm !important; padding: 0 !important; }
.slip-paper { display:block; width:auto; margin:0; padding:0; font-family:Helvetica,sans-serif; }</style>
</head><body>@include('pembukuan.slip-gaji.dokumen')</body></html>
