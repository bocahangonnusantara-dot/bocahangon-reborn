<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><style>
@page { margin: 20mm 10mm 16mm; }
body { font-family: DejaVu Serif, serif; font-size: 9pt; color: #111; }
h1 { font-size: 13pt; text-align: center; margin: 8pt 0 3pt; }
.period { text-align: center; margin-bottom: 10pt; }
.meta { width:100%; margin-bottom: 8pt; }
.meta td { width:50%; vertical-align:top; }
.report { width:100%; border-collapse:collapse; table-layout:fixed; }
.report th, .report td { border:0.5pt solid #222; padding:3pt; overflow-wrap:break-word; vertical-align:top; }
.report th { text-align:center; }
.report thead { display:table-header-group; }
.report tr { page-break-inside:avoid; }
.signature { width:45%; margin-left:55%; text-align:center; margin-top:18pt; page-break-inside:avoid; }
.sign-space { height:45pt; }
.notice { position:fixed; top:-13mm; left:0; right:0; height:8mm; font-size:9pt; text-align:center; font-weight:bold; }
</style></head><body>
<div class="notice">DIAGNOSTIK - BUKAN LAPORAN RESMI</div>
<table class="meta"><tr><td>{{ $identity }}</td><td>{{ $recipient }}</td></tr></table>
<h1>{{ $title }}</h1><div class="period">{{ $period }}</div>
<table class="report"><thead>
@foreach ($headers as $headerRow)
<tr>
@foreach ($headerRow as $cell)
<th colspan="{{ $cell['colspan'] }}" rowspan="{{ $cell['rowspan'] }}">{{ $cell['text'] }}</th>
@endforeach
</tr>
@endforeach
</thead><tbody>
@forelse ($rows as $row)
<tr>
@foreach ($row as $cell)
<td>{{ $cell }}</td>
@endforeach
</tr>
@empty
<tr><td colspan="{{ $columns }}">Tidak ada data diagnostik.</td></tr>
@endforelse
</tbody></table>
@if ($signature !== '')
<div class="signature">{{ $signature }}<div class="sign-space"></div>{{ $signer }}</div>
@endif
</body></html>