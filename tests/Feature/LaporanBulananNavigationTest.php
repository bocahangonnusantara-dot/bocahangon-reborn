<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LaporanBulananNavigationTest extends TestCase
{
    public function test_all_laporan_bulanan_pages_render(): void
    {
        $this->actingAs(new User([
            'name' => 'Laporan Tester',
            'email' => 'laporan@example.test',
        ]));

        $paths = [
            '/laporan-bulanan',
            '/laporan-bulanan/notaris',
            '/laporan-bulanan/notaris/laporan-bulanan-akta-notaris',
            '/laporan-bulanan/notaris/buku-daftar-akta',
            '/laporan-bulanan/notaris/buku-daftar-cv',
            '/laporan-bulanan/notaris/buku-daftar-pt',
            '/laporan-bulanan/notaris/buku-daftar-yayasan',
            '/laporan-bulanan/notaris/buku-daftar-legalisasi',
            '/laporan-bulanan/notaris/buku-daftar-warmeking',
            '/laporan-bulanan/notaris/buku-daftar-protes',
            '/laporan-bulanan/notaris/copi-collantionne',
            '/laporan-bulanan/notaris/klapper-buku-daftar-akta-notaris',
            '/laporan-bulanan/notaris/klapper-buku-daftar-legalisasi',
            '/laporan-bulanan/notaris/wasiat',
            '/laporan-bulanan/notaris/buku-daftar-keterangan-waris',
            '/laporan-bulanan/ppat',
            '/laporan-bulanan/ppat/buku-daftar-akta-ppat',
            '/laporan-bulanan/ppat/laporan-bulanan-akta-ppat',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_legacy_klapper_route_goes_to_the_notaris_listing(): void
    {
        $this->actingAs(new User([
            'name' => 'Laporan Tester',
            'email' => 'laporan@example.test',
        ]));

        $this->get('/laporan-bulanan/notaris/klapper')
            ->assertRedirect('/laporan-bulanan/notaris');
    }
}
