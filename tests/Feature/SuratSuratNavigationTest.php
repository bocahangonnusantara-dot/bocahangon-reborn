<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SuratSuratNavigationTest extends TestCase
{
    public function test_index_links_to_all_ten_main_categories(): void
    {
        $this->withoutVite();
        $this->actingAs(User::factory()->make());

        $categories = [
            'surat-surat.surat-kuasa',
            'surat-surat.surat-pernyataan',
            'surat-surat.covernote',
            'surat-surat.sidik-jari',
            'surat-surat.surat-keluar',
            'surat-surat.surat-masuk',
            'surat-surat.surat-tugas',
            'surat-surat.permohonan-kerjasama',
            'surat-surat.permohonan-buka-blokir',
            'surat-surat.surat-penawaran',
        ];

        $response = $this->get(route('surat-surat.index'))
            ->assertOk()
            ->assertSee('Surat-Surat');

        foreach ($categories as $routeName) {
            $this->assertTrue(Route::has($routeName), "Missing route: {$routeName}");
            $response->assertSee(route($routeName), false);
        }

        $this->assertSame(10, substr_count($response->getContent(), 'surat-surat-category-card'));
    }

    public function test_all_surat_surat_routes_render_successfully(): void
    {
        $this->withoutVite();
        $this->actingAs(User::factory()->make());

        $routes = collect(Route::getRoutes())
            ->filter(fn ($route) => str_starts_with((string) $route->getName(), 'surat-surat.'))
            ->values();

        $this->assertCount(83, $routes);

        foreach ($routes as $route) {
            $this->get('/' . ltrim($route->uri(), '/'))
                ->assertOk();
        }
    }
}
