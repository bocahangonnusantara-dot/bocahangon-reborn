<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LinkInstansiDirectoryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(new User([
            'name' => 'Link Instansi Tester',
            'email' => 'link-instansi@example.test',
        ]));
    }

    public function test_link_instansi_page_shows_all_six_official_services(): void
    {
        $this->get('/link-instansi')
            ->assertOk()
            ->assertSee('AHU Online')
            ->assertSee('ATR/BPN')
            ->assertSee('BHUMI ATR/BPN')
            ->assertSee('DJP Online')
            ->assertSee('JDIH Kementerian Hukum')
            ->assertSee('OSS Indonesia')
            ->assertSee('6 tautan ditemukan')
            ->assertSee('href="https://ahu.go.id/"', false)
            ->assertSee('target="_blank"', false)
            ->assertSee('rel="noopener noreferrer"', false);
    }

    public function test_link_instansi_search_filters_by_name_category_and_description(): void
    {
        $this->get('/link-instansi?q=Pertanahan')
            ->assertOk()
            ->assertSee('ATR/BPN')
            ->assertSee('BHUMI ATR/BPN')
            ->assertSee('2 tautan ditemukan')
            ->assertDontSee('DJP Online');
    }
}
