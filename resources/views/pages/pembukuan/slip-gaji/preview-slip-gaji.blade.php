@extends('layouts.app')

@section('title', 'Preview Slip Gaji')
@section('page-title', 'Preview Slip Gaji')

@section('content')
<div class="page-header">
    <h1>Preview Slip Gaji</h1>
    <p>Periksa rincian slip gaji sebelum dicetak.</p>
</div>

<div class="pembukuan-akun" data-slip-page="preview"
     data-slip-nomor="{{ $nomor }}"
     data-index-url="{{ route('pembukuan.slip-gaji.index') }}">

    <div class="slip-page-panel">
        <div class="slip-page-header">
            <div>
                <h3>Preview Dokumen</h3>
                <p>Slip gaji karyawan kantor Notaris & PPAT.</p>
            </div>
        </div>

        <div id="areaCetakSlip">
            <div class="slip-preview" id="kontenPreviewSlip">
                <div style="text-align:center;padding:40px;">
                    Memuat data slip gaji...
                </div>
            </div>
        </div>

        <div class="slip-form-actions">
            <button type="button" class="btn-tambah-akun slip-btn-secondary" id="btnKembaliDaftar">
                Kembali ke Daftar
            </button>
            <button type="button" class="btn-tambah-akun" id="btnCetakPreview">
                Cetak Slip Gaji
            </button>
        </div>
    </div>
</div>
@endsection