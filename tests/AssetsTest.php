<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * Tests for assets module functions.
 *
 * Note: add_filter is stubbed in bootstrap.php and cannot be mocked.
 * This test exercises the function but doesn't test the filter callback.
 *
 * @covers kmax_assets
 * @covers kmax_preload_resources
 */
class AssetsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        \Brain\Monkey\setUp();
    }

    protected function tearDown(): void
    {
        \Brain\Monkey\tearDown();
        parent::tearDown();
    }

    // Helper to create a mock WP_Theme object.
    private function createMockTheme(string $version): object
    {
        return new class($version) {
            private string $v;
            public function __construct(string $version) {
                $this->v = $version;
            }
            public function get(string $prop): string {
                return 'Version' === $prop ? $this->v : '';
            }
        };
    }

    // kmax_assets

    public function test_assets_calls_wp_enqueue_functions(): void
    {
        $style_called = false;
        $script_called = false;

        Functions\when('get_stylesheet_uri')->justReturn('https://example.com/style.css');
        Functions\when('wp_get_theme')->justReturn($this->createMockTheme('1.0.0'));
        Functions\when('get_template_directory_uri')->justReturn('https://example.com');

        Functions\when('wp_enqueue_style')->alias(function ($handle) use (&$style_called) {
            if ('kmax-style' === $handle) {
                $style_called = true;
            }
        });

        Functions\when('wp_enqueue_script')->alias(function ($handle) use (&$script_called) {
            if ('kmax-cover-tone' === $handle || 'iconify' === $handle) {
                $script_called = true;
            }
        });

        kmax_assets();
        $this->assertTrue($style_called);
        $this->assertTrue($script_called);
    }

    public function test_assets_enqueues_style_with_correct_handle(): void
    {
        Functions\when('get_stylesheet_uri')->justReturn('https://example.com/style.css');
        Functions\when('wp_get_theme')->justReturn($this->createMockTheme('1.0.0'));
        Functions\when('get_template_directory_uri')->justReturn('https://example.com');

        $handle_captured = null;
        Functions\when('wp_enqueue_style')->alias(function ($handle) use (&$handle_captured) {
            $handle_captured = $handle;
        });

        Functions\when('wp_enqueue_script')->justReturn(null);

        kmax_assets();
        $this->assertSame('kmax-style', $handle_captured);
    }

    public function test_assets_enqueues_kmax_js_with_theme_uri(): void
    {
        Functions\when('get_stylesheet_uri')->justReturn('https://example.com/style.css');
        Functions\when('wp_get_theme')->justReturn($this->createMockTheme('1.2.3'));
        Functions\when('get_template_directory_uri')->justReturn('https://mysite.com/wp-content/themes/kmax');

        $kmax_js_args = null;
        Functions\when('wp_enqueue_script')->alias(function ($handle, $src, $deps, $version, $footer) use (&$kmax_js_args) {
            if ('kmax-cover-tone' === $handle) {
                $kmax_js_args = ['src' => $src, 'version' => $version, 'footer' => $footer];
            }
        });

        Functions\when('wp_enqueue_style')->justReturn(null);

        kmax_assets();
        $this->assertSame('https://mysite.com/wp-content/themes/kmax/assets/js/kmax.js', $kmax_js_args['src']);
        $this->assertSame('1.2.3', $kmax_js_args['version']);
        $this->assertTrue($kmax_js_args['footer']);
    }

    public function test_assets_enqueues_iconify_from_cdn(): void
    {
        Functions\when('get_stylesheet_uri')->justReturn('https://example.com/style.css');
        Functions\when('wp_get_theme')->justReturn($this->createMockTheme('1.0.0'));
        Functions\when('get_template_directory_uri')->justReturn('https://example.com');

        $iconify_args = null;
        Functions\when('wp_enqueue_script')->alias(function ($handle, $src, $deps, $version, $footer) use (&$iconify_args) {
            if ('iconify' === $handle) {
                $iconify_args = ['src' => $src, 'version' => $version, 'footer' => $footer];
            }
        });

        Functions\when('wp_enqueue_style')->justReturn(null);

        kmax_assets();
        $this->assertSame('https://code.iconify.design/3/3.1.1/iconify.min.js', $iconify_args['src']);
        $this->assertSame('3.1.1', $iconify_args['version']);
        $this->assertTrue($iconify_args['footer']);
    }

    // kmax_preload_resources

    public function test_preload_resources_outputs_preconnect_link(): void
    {
        ob_start();
        kmax_preload_resources();
        $output = ob_get_clean();

        $this->assertStringContainsString('rel="preconnect"', $output);
        $this->assertStringContainsString('https://code.iconify.design', $output);
    }

    public function test_preload_resources_outputs_dns_prefetch_link(): void
    {
        ob_start();
        kmax_preload_resources();
        $output = ob_get_clean();

        $this->assertStringContainsString('rel="dns-prefetch"', $output);
        $this->assertStringContainsString('https://code.iconify.design', $output);
    }
}