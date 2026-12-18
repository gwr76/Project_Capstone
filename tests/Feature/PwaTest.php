<?php

namespace Tests\Feature;

use Tests\TestCase;

class PwaTest extends TestCase
{
    public function test_install_button_is_available_on_both_home_pages(): void
    {
        foreach (['index', 'pembeli.dashboard_pembeli'] as $view) {
            $this->view($view)
                ->assertSee('id="installApp"', false)
                ->assertSee('Pasang NEXAKUN')
                ->assertSee('id="installHelp"', false)
                ->assertSee('href="/icons/icon-192x192.png"', false)
                ->assertSee('href="/icons/apple-touch-icon.png"', false);
        }
    }

    public function test_public_pages_link_to_the_installable_app(): void
    {
        foreach (['/', '/index', '/about', '/contact'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('rel="manifest" href="/manifest.webmanifest"', false)
                ->assertSee('href="/icons/apple-touch-icon.png"', false)
                ->assertSee('src="/js/pwa.js"', false);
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
        $icons[] = ['src' => '/icons/apple-touch-icon.png', 'sizes' => '180x180', 'type' => 'image/png'];
        foreach ($icons as $icon) {
            $path = public_path(ltrim($icon['src'], '/'));
            $this->assertFileExists($path);
            $info = getimagesize($path);
            $this->assertSame($icon['sizes'], "{$info[0]}x{$info[1]}");
            $this->assertSame($icon['type'], $info['mime']);
        }
    }
}
