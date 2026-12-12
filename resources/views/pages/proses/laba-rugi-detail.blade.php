@php
    $lrOrderId = filter_var(
        request()->query('order_id'),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    abort_unless($lrOrderId, 404);

    $lrOrder = \App\Models\OrderPekerjaan::query()
        ->where('dibuat_oleh', auth()->user()->name)
        ->with('rincian')
        ->findOrFail($lrOrderId);

    $lrExpenses = \Illuminate\Support\Facades\DB::table('pembukuan_transaksi')
        ->where('jenis_transaksi', 'pengeluaran')
        ->where('status', 'aktif')
        ->whereNull('transaksi_asal_id')
        ->where('user_id', auth()->id())
        ->whereIn('order_rincian_id', $lrOrder->rincian->pluck('id'))
        ->orderBy('id')
        ->get()
        ->groupBy('order_rincian_id');

    $lrRows = $lrOrder->rincian->sortBy('urutan')->values()
        ->map(function ($item) use ($lrExpenses) {
            $expenses = $lrExpenses->get($item->id, collect());
            $cost = (string) $item->jumlah;
            $expense = $expenses->reduce(
                fn($sum, $row) => bcadd($sum, (string) $row->total_nominal, 2),
                '0.00'
            );

            return [
                'uraian' => $item->uraian_layanan,
                'biaya' => $cost,
                'pengeluaran' => $expense,
                'keterangan' => $expenses->map(
                    fn($row) => $row->keterangan ?: $row->uraian
                )->filter()->implode('; '),
                'hasil' => bcsub($cost, $expense, 2),
            ];
        });

    $lrBiaya = $lrRows->reduce(
        fn($sum, $row) => bcadd($sum, $row['biaya'], 2), '0.00'
    );
    $lrPengeluaran = $lrRows->reduce(
        fn($sum, $row) => bcadd($sum, $row['pengeluaran'], 2), '0.00'
    );
    $lrHasil = bcsub($lrBiaya, $lrPengeluaran, 2);

    $lrFormat = fn($value) => number_format((float) $value, 0, ',', '.');

    $lrIdentity = [
        'Nomor Order' => $lrOrder->nomor_order,
        'Tanggal Order' => $lrOrder->tanggal_order?->format('d-m-Y'),
        'Nama Klien' => $lrOrder->nama_klien,
        'Nomor Invoice' => null,
        'Jumlah Pekerjaan' => $lrRows->count(),
        'Status Pekerjaan' => ucfirst($lrOrder->status),
    ];
@endphp
<style>
#m911d{color:#1e2945;font-size:14px}#m911d *{box-sizing:border-box}#m911d h2{font-size:23px;font-weight:700;margin:0}#m911d h3{font-size:18px;font-weight:700;margin:0 0 14px}#m911d p{color:#64748b;margin:6px 0}#m911d .heading{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}#m911d .back{background:#64748b;color:white;border-radius:7px;padding:10px 15px;text-decoration:none;font-weight:600}#m911d .back:hover{background:#475569}#m911d .back:focus-visible{outline:2px solid #293653;outline-offset:3px}#m911d .panel,#m911d .tile{background:white;border:1px solid #dce2eb;border-radius:12px;padding:18px}#m911d .panel{margin:16px 0}#m911d .identity,#m911d .cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}#m911d dt{color:#64748b;font-size:12px}#m911d dd{margin:6px 0 0;font-weight:600}#m911d .scroll{overflow-x:auto}#m911d table{width:100%;min-width:760px;border-collapse:collapse}#m911d th,#m911d td{padding:12px;border-bottom:1px solid #e2e8f0;text-align:left}#m911d th,#m911d tfoot{background:#f1f5f9;font-weight:700}#m911d th{white-space:nowrap;font-size:12px}#m911d .num{text-align:right;font-variant-numeric:tabular-nums}#m911d .empty{text-align:center;padding:32px;color:#64748b}#m911d .value{font-size:26px;font-weight:700;margin-top:10px}#m911d .profit{color:#15803d}#m911d .loss{color:#b8323d}@media(max-width:760px){#m911d .identity,#m911d .cards{grid-template-columns:1fr}}
</style>
<section id="m911d" aria-labelledby="m911d-title">
<div class="heading"><div><h2 id="m911d-title">Detail Laba/Rugi Pekerjaan</h2><p>Informasi laba/rugi setiap pekerjaan dalam Order.</p></div><a class="back" href="{{ route('proses.index', ['panel' => 'laba-rugi']) }}">&#8592; Kembali</a></div>
<div class="panel"><h3>Identitas Order</h3><dl class="identity">
@foreach($lrIdentity as $label => $value)
<div><dt>{{ $label }}</dt><dd>{{ $value ?? '—' }}</dd></div>
@endforeach
</dl></div>
<div class="panel"><h3>Rincian Laba/Rugi Pekerjaan</h3><div class="scroll"><table><thead><tr><th scope="col">No</th><th scope="col">Uraian</th><th scope="col" class="num">Biaya (Rp)</th><th scope="col" class="num">Pengeluaran</th><th scope="col">Keterangan</th><th scope="col" class="num">Laba/Rugi (Rp)</th></tr></thead><tbody>@forelse($lrRows as $row)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $row['uraian'] }}</td>
    <td class="num">{{ $lrFormat($row['biaya']) }}</td>
    <td class="num">{{ $lrFormat($row['pengeluaran']) }}</td>
    <td>{{ $row['keterangan'] ?: '—' }}</td>
    <td class="num {{ bccomp($row['hasil'], '0', 2) < 0 ? 'loss' : 'profit' }}">
        {{ $lrFormat($row['hasil']) }}
    </td>
</tr>
@empty
<tr><td colspan="6" class="empty">Tidak ada rincian pekerjaan.</td></tr>
@endforelse</tbody><tfoot><tr><th colspan="2" scope="row">TOTAL</th><td class="num">{{ $lrFormat($lrBiaya) }}</td>
<td class="num">{{ $lrFormat($lrPengeluaran) }}</td>
<td></td>
<td class="num">{{ $lrFormat($lrHasil) }}</td></tr></tfoot></table></div></div>
<div class="cards">
@foreach([
    'Total Biaya (Rp)' => $lrBiaya,
    'Total Pengeluaran (Rp)' => $lrPengeluaran,
    'Total Laba/Rugi (Rp)' => $lrHasil
] as $label => $value)
<div class="tile">
    <div>{{ $label }}</div>
    <div class="value {{ $loop->last ? (bccomp($value, '0', 2) < 0 ? 'loss' : 'profit') : '' }}">
        {{ $lrFormat($value) }}
    </div>
</div>
@endforeach
</div><p>Informasi pekerjaan berdasarkan biaya Order dan pengeluaran terkait yang aktif.</p>
</section>