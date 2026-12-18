<?php

namespace Tests\Feature;

use Tests\TestCase;

class PwaTest extends TestCase
{
    public function test_both_home_pages_leave_installation_to_the_browser(): void
    {
        foreach (['index', 'pembeli.dashboard_pembeli'] as $view) {
            $this->view($view)
                ->assertDontSee('id="installApp"', false)
                ->assertDontSee('Pasang NEXAKUN')
                ->assertDontSee('id="installHelp"', false)
                ->assertSee('rel="manifest" href="/manifest.webmanifest"', false)
                ->assertSee('href="/images/pwa/icon-192x192.png"', false)
                ->assertSee('href="/images/pwa/apple-touch-icon.png"', false);
        }
    }

    public function test_public_pages_link_to_the_installable_app(): void
    {
        foreach (['/', '/index', '/about', '/contact'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('rel="manifest" href="/manifest.webmanifest"', false)
                ->assertSee('href="/images/pwa/apple-touch-icon.png"', false)
                ->assertSee('src="/js/pwa.js?v=3"', false);
        }

        foreach (['js/pwa.js', 'sw.js', 'offline.html'] as $file) {
            $this->assertFileExists(public_path($file));
        }
    }

    public function test_manifest_icons_match_their_declared_dimensions(): void
    {
        $manifest = json_decode(file_get_contents(public_path('manifest.webmanifest')), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('/', $manifest['start_url']);
        $this->assertSame('/', $manifest['scope']);
        $this->assertSame('standalone', $manifest['display']);

        $sizes = array_column($manifest['icons'], 'sizes');
        $this->assertContains('192x192', $sizes);
        $this->assertContains('512x512', $sizes);

        $icons = $manifest['icons'];
        $icons[] = ['src' => '/images/pwa/apple-touch-icon.png', 'sizes' => '180x180', 'type' => 'image/png'];
        foreach ($icons as $icon) {
            $this->assertStringStartsWith('/images/pwa/', $icon['src']);
            $path = public_path(ltrim($icon['src'], '/'));
            $this->assertFileExists($path);
            $info = getimagesize($path);
            $this->assertSame($icon['sizes'], "{$info[0]}x{$info[1]}");
            $this->assertSame($icon['type'], $info['mime']);
        }
    }

    public function test_install_and_offline_icons_use_the_same_public_url(): void
    {
        $manifest = json_decode(file_get_contents(public_path('manifest.webmanifest')), true, 512, JSON_THROW_ON_ERROR);
        $url = collect($manifest['icons'])->firstWhere('sizes', '192x192')['src'];
        $this->get('/')->assertSee('href="'.$url.'"', false);
        $this->assertStringContainsString($url, file_get_contents(public_path('sw.js')));
        $this->assertStringContainsString($url, file_get_contents(public_path('offline.html')));
        $this->assertSame(IMAGETYPE_ICO, getimagesize(public_path('favicon.ico'))[2]);
    }
}
