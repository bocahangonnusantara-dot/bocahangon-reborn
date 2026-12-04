<?php

namespace App\Http\Controllers;

use App\Services\Tenancy\ClientCorporateTenant;
use App\Services\Tenancy\ClientIndividualTenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReferensiKlienController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:perorangan,badan_hukum',
        ]);

        $jenis = $validated['jenis'];

        $tenantId = $jenis === 'perorangan'
            ? app(ClientIndividualTenant::class)->resolve()
            : app(ClientCorporateTenant::class)->resolve();

        /* =========================================
           SUMBER DATA KLIEN
        ========================================= */

        $tabel = $jenis === 'perorangan'
            ? 'client_individuals'
            : 'klien_badan_hukums';

        $kolomKontak = $jenis === 'perorangan'
            ? 'no_hp'
            : 'no_telp';


        /* =========================================
           AMBIL DATA KLIEN DAN WILAYAH
        ========================================= */

        $daftarKlien = DB::table($tabel . ' as k')->where('k.tenant_id', $tenantId)

            ->leftJoin(
                'provinces as p',
                'k.province_id',
                '=',
                'p.id'
            )

            ->leftJoin(
                'regencies as r',
                'k.regency_id',
                '=',
                'r.id'
            )

            ->leftJoin(
                'districts as d',
                'k.district_id',
                '=',
                'd.id'
            )

            ->leftJoin(
                'villages as v',
                'k.village_id',
                '=',
                'v.id'
            )

            ->select([
                'k.id',
                'k.nama',
                'k.' . $kolomKontak . ' as kontak',
                'k.email',
                'k.jalan',
                'k.rt',
                'k.rw',
                'k.kode_pos',
                'p.name as provinsi',
                'r.name as kabupaten',
                'd.name as kecamatan',
                'v.name as kelurahan',
            ])

            ->orderBy('k.nama')
            ->orderBy('k.id')
            ->get();


        /* =========================================
           SUSUN IDENTITAS DAN ALAMAT LENGKAP
        ========================================= */

        $data = $daftarKlien->map(function ($klien) {

            $alamat = [];

            if (filled($klien->jalan)) {
                $alamat[] = $klien->jalan;
            }

            $rtRw = [];

            if (filled($klien->rt)) {
                $rtRw[] = 'RT ' . $klien->rt;
            }

            if (filled($klien->rw)) {
                $rtRw[] = 'RW ' . $klien->rw;
            }

            if (!empty($rtRw)) {
                $alamat[] = implode(' / ', $rtRw);
            }

            if (filled($klien->kelurahan)) {
                $alamat[] = 'Desa/Kel. ' . $klien->kelurahan;
            }

            if (filled($klien->kecamatan)) {
                $alamat[] = 'Kec. ' . $klien->kecamatan;
            }

            if (filled($klien->kabupaten)) {
                $alamat[] = $klien->kabupaten;
            }

            if (filled($klien->provinsi)) {
                $alamat[] = $klien->provinsi;
            }

            if (filled($klien->kode_pos)) {
                $alamat[] = $klien->kode_pos;
            }

            return [
                'id' => $klien->id,
                'nama' => $klien->nama,
                'kontak' => $klien->kontak ?? '',
                'email' => $klien->email ?? '',
                'alamat' => implode(', ', $alamat),
            ];

        });

        return response()->json($data);
    }
}