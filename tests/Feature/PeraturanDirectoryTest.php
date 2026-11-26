<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class PeraturanDirectoryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(new User([
            'name' => 'Peraturan Tester',
            'email' => 'peraturan@example.test',
        ]));
    }

    public function test_peraturan_page_shows_all_five_reference_sources(): void
    {
        $this->get('/peraturan')
            ->assertOk()
            ->assertSee('JDIH Nasional')
            ->assertSee('JDIH Kementerian Hukum')
            ->assertSee('JDIH DPR RI')
            ->assertSee('Database Peraturan BPK')
            ->assertSee('Peraturan.go.id')
            ->assertSee('5 tautan ditemukan')
            ->assertSee('href="https://jdihn.go.id/"', false);
    }

    public function test_peraturan_search_filters_the_reference_list(): void
    {
        $this->get('/peraturan?q=Kementerian')
            ->assertOk()
            ->assertSee('JDIH Kementerian Hukum')
            ->assertSee('1 tautan ditemukan')
            ->assertDontSee('Database Peraturan BPK')
            ->assertDontSee('JDIH DPR RI');
    }
}
