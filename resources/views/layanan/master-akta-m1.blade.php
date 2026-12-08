@extends('layouts.app')
@section('page-title', $dokumen ? $docs[$dokumen] : $title)
@section('content')
<div class="layanan-page{{ $dokumen === 'minuta' && ($entry['akta'] || ((int)$layananId === 92 && $entry['category'] === 24 && $entry['code'] === 'PT-PMDN-001')) ? ' m2-akta-page' : '' }}">
    <div class="layanan-header">
        <a href="{{ url($entry['back']) }}">&larr; Kembali</a>
        <h1>{{ $dokumen ? $docs[$dokumen] : $title }}</h1>
        <p>{{ $dokumen === 'minuta' ? 'Formulir Draft Akta' : 'Master Dokumen Layanan' }}</p>
        @if($dokumen === 'minuta')
            <p><a class="en-btn en-btn-outline" href="{{ route('layanan.akta-drafts.index',['layanan_id'=>$layananId]) }}">Daftar Draft {{ $title }}</a></p>
        @endif
    </div>
    @if(!$entry['akta'])
        <p>Layanan administratif. Tidak memerlukan Minuta Akta, Salinan Akta dan Sidik Jari.</p>
    @elseif($dokumen === 'minuta' && (int)$layananId === 92 && $entry['category'] === 24 && $entry['code'] === 'PT-PMDN-001')
        @include('layanan.master-minuta-pt-pmdn')
    @elseif($dokumen === 'minuta')
        @include('layanan.components.form-akta-style')
        @include('layanan.components.akta-shared.dynamic-outline', ['descriptor' => $descriptor])
    @elseif($dokumen)
        <p>Dokumen operasional akan dikembangkan di Menu Proses.</p>
    @else
        <div class="layanan-grid">
            @foreach(['minuta' => 'Master Draft '.$docs['minuta']] as $key => $label)
                <a class="layanan-card" href="{{ route('layanan.master-akta-m1', [$layananId, $key]) }}">
                    <div class="layanan-icon">&#128196;</div>
                    <h3>{{ $label }}</h3>
                    <p>{{ $descriptor['form_ready'] ? 'Formulir tersedia' : 'Struktur formulir tersedia; pengisian belum aktif' }}</p>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection