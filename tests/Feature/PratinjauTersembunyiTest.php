<?php

namespace Tests\Feature;

use Tests\TestCase;

class PratinjauTersembunyiTest extends TestCase
{
    public function test_halaman_tersembunyi_bisa_dibuka_dengan_noindex(): void
    {
        $response = $this->get(route('pratinjau.tersembunyi'));

        $response->assertOk();
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
        $response->assertSee('<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">', false);
    }

    public function test_halaman_tersembunyi_tidak_ada_di_sitemap(): void
    {
        $path = parse_url(route('pratinjau.tersembunyi'), PHP_URL_PATH);

        $this->get('/sitemap.xml')->assertDontSee($path, false);
    }

    public function test_halaman_sample_002_bisa_dibuka_dengan_noindex(): void
    {
        $response = $this->get(route('pratinjau.tersembunyi.002'));

        $response->assertOk();
        $response->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive, nosnippet');
    }
}
