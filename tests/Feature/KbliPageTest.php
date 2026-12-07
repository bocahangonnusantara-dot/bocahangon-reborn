<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class KbliPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(new User([
            'name' => 'KBLI Tester',
            'email' => 'kbli@example.test',
        ]));
    }

    public function test_kbli_overview_renders_the_category_catalogue(): void
    {
        $this->get('/kbli')
            ->assertOk()
            ->assertSee('Pencarian KBLI')
            ->assertSee('22')
            ->assertSee('kategori usaha')
            ->assertSee('Pertanian, Kehutanan, dan Perikanan');
    }

    public function test_kbli_category_search_renders_matching_codes(): void
    {
        $this->get('/kbli?kategori=A&q=01111')
            ->assertOk()
            ->assertSee('Kategori A')
            ->assertSee('Daftar kegiatan usaha')
            ->assertSee('PERTANIAN JAGUNG')
            ->assertSee('01111')
            ->assertSee('data-kbli-description=', false)
            ->assertDontSee('class="kbli-row-description"', false);
    }

    public function test_kbli_category_header_is_dynamic_and_has_no_breadcrumb(): void
    {
        $this->get('/kbli?kategori=A')
            ->assertOk()
            ->assertSee('class="kbli-category-row kbli-category-overview" data-kbli-category-letter="a"', false)
            ->assertSee('Kategori A')
            ->assertSee('Pertanian, Kehutanan, dan Perikanan')
            ->assertSee('data-kbli-result-count>122</strong>', false)
            ->assertSee('122 kode terdaftar')
            ->assertDontSee('Semua kategori');

        $this->get('/kbli?kategori=B')
            ->assertOk()
            ->assertSee('class="kbli-category-row kbli-category-overview" data-kbli-category-letter="b"', false)
            ->assertSee('Kategori B')
            ->assertSee('Pertambangan dan Penggalian')
            ->assertSee('kode KBLI')
            ->assertDontSee('Semua kategori');

        $this->get('/kbli?kategori=C')
            ->assertOk()
            ->assertSee('class="kbli-category-row kbli-category-overview" data-kbli-category-letter="c"', false)
            ->assertSee('Kategori C')
            ->assertSee('Industri')
            ->assertSee('Total kode KBLI')
            ->assertDontSee('Semua kategori');
    }

    public function test_kbli_global_code_search_uses_the_selected_scope(): void
    {
        $this->get('/kbli?q=01111&search_scope=code')
            ->assertOk()
            ->assertSee('Kode KBLI ditemukan')
            ->assertSee('PERTANIAN JAGUNG')
            ->assertSee('01111');
    }

    public function test_kbli_category_scope_filters_the_overview(): void
    {
        $this->get('/kbli?q=Pertanian&search_scope=category')
            ->assertOk()
            ->assertSee('Pertanian, Kehutanan, dan Perikanan')
            ->assertSee('data-kbli-category-count>1</strong>', false);
    }

    public function test_kbli_code_detail_renders_the_selected_record(): void
    {
        $this->get('/kbli?kode=01111')
            ->assertOk()
            ->assertSee('PERTANIAN JAGUNG')
            ->assertSee('KBLI 2025')
            ->assertSee('01111')
            ->assertSee('Struktur klasifikasi')
            ->assertSee('Kelompok ini mencakup')
            ->assertSee('Direktori resmi OSS')
            ->assertSee('Publikasi KBLI 2025 BPS');
    }

    public function test_kbli_long_detail_preserves_included_and_excluded_points(): void
    {
        $this->get('/kbli?kode=35111')
            ->assertOk()
            ->assertSee('PEMBANGKITAN TENAGA LISTRIK DARI SUMBER ENERGI TIDAK TERBARUKAN YANG MENGHASILKAN EMISI')
            ->assertSee('Kelompok ini mencakup')
            ->assertSee('aktivitas penjualan unit karbon (carbon credit)')
            ->assertSee('Kelompok ini tidak mencakup')
            ->assertSee('lihat kelompok 35112')
            ->assertSee('Kategori D');
    }

    public function test_kbli_detail_without_exclusions_keeps_only_available_sections(): void
    {
        $this->get('/kbli?kode=01112')
            ->assertOk()
            ->assertSee('PERTANIAN SEREALIA SELAIN PADI DAN JAGUNG')
            ->assertSee('Kelompok ini mencakup')
            ->assertDontSee('Kelompok ini tidak mencakup');
    }

    public function test_kbli_sequence_is_stable_and_resets_per_category(): void
    {
        $this->get('/kbli?kategori=A')
            ->assertOk()
            ->assertSee('data-kbli-sequence="1"', false)
            ->assertSee('data-kbli-sequence="2"', false)
            ->assertSee('data-kbli-sequence="3"', false)
            ->assertSee('data-kbli-sequence="4"', false);

        $this->get('/kbli?kategori=A&q=Kedelai&search_scope=title')
            ->assertOk()
            ->assertSee('data-kbli-sequence="3"', false)
            ->assertSee('PERTANIAN KEDELAI');

        $this->get('/kbli?q=3&search_scope=code')
            ->assertOk()
            ->assertSee('data-kbli-sequence="3"', false)
            ->assertSee('PERTANIAN KEDELAI');

        $this->get('/kbli?kategori=B')
            ->assertOk()
            ->assertSee('data-kbli-sequence="1"', false)
            ->assertSee('05101');

        $this->get('/kbli?kode=05101')
            ->assertOk()
            ->assertSee('Nomor urut 1')
            ->assertSee('KBLI 2025')
            ->assertSee('05101');

        $this->get('/kbli?kode=01113')
            ->assertOk()
            ->assertSee('Nomor urut 3')
            ->assertSee('Kode 01113');
    }
}