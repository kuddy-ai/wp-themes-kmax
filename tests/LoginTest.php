<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * Tests for the KMAX login page customization module.
 *
 * Hook registrations (add_action/add_filter) are stubbed in bootstrap.php
 * and cannot be asserted directly; these tests exercise the callbacks that
 * would be fired by those hooks.
 *
 * @covers kmax_login_is_enabled
 * @covers kmax_login_background_url
 * @covers kmax_login_footer_text
 * @covers kmax_login_enqueue_styles
 * @covers kmax_login_header_url
 * @covers kmax_login_header_text
 * @covers kmax_login_body_class
 * @covers kmax_login_render_footer_text
 */
class LoginTest extends TestCase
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

    /**
     * Convenience builder for the get_theme_mod stub used across this suite.
     *
     * @param array<string, mixed> $overrides Setting-name => value overrides.
     */
    private function stubThemeMods(array $overrides = []): void
    {
        $defaults = [
            'login_enable'           => true,
            'login_background_image' => '',
            'login_footer_text'      => '',
            'theme_style'            => 'default',
        ];
        $values = array_merge($defaults, $overrides);

        Functions\when('get_theme_mod')->alias(function ($key, $default = null) use ($values) {
            return array_key_exists($key, $values) ? $values[$key] : $default;
        });
    }

    // kmax_login_is_enabled

    public function test_login_is_enabled_by_default(): void
    {
        $this->stubThemeMods();
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });

        $this->assertTrue(kmax_login_is_enabled());
    }

    public function test_login_is_disabled_when_theme_mod_is_false(): void
    {
        $this->stubThemeMods(['login_enable' => false]);
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });

        $this->assertFalse(kmax_login_is_enabled());
    }

    public function test_login_enabled_respects_kmax_login_enabled_filter(): void
    {
        $this->stubThemeMods(['login_enable' => true]);
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return 'kmax_login_enabled' === $hook ? false : $value;
        });

        $this->assertFalse(kmax_login_is_enabled());
    }

    // kmax_login_background_url

    public function test_login_background_url_returns_trimmed_string(): void
    {
        $this->stubThemeMods(['login_background_image' => '  https://example.com/bg.jpg  ']);
        $this->assertSame('https://example.com/bg.jpg', kmax_login_background_url());
    }

    public function test_login_background_url_returns_empty_by_default(): void
    {
        $this->stubThemeMods();
        $this->assertSame('', kmax_login_background_url());
    }

    // kmax_login_footer_text

    public function test_login_footer_text_returns_configured_value(): void
    {
        $this->stubThemeMods(['login_footer_text' => '© 2026 <a href="/">回到首页</a>']);
        $this->assertSame('© 2026 <a href="/">回到首页</a>', kmax_login_footer_text());
    }

    public function test_login_footer_text_returns_empty_by_default(): void
    {
        $this->stubThemeMods();
        $this->assertSame('', kmax_login_footer_text());
    }

    // kmax_login_enqueue_styles

    public function test_login_enqueue_styles_skips_when_disabled(): void
    {
        $this->stubThemeMods(['login_enable' => false]);
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });

        $called = false;
        Functions\when('wp_enqueue_style')->alias(function () use (&$called) {
            $called = true;
        });
        Functions\when('wp_add_inline_style')->justReturn(true);
        Functions\when('wp_get_theme')->justReturn(new class {
            public function get(string $p): string {
                return '0.4.0';
            }
        });
        Functions\when('get_template_directory_uri')->justReturn('https://example.com/wp-content/themes/kmax');
        Functions\when('esc_url')->alias(fn($u) => $u);
        Functions\when('esc_url_raw')->alias(fn($u) => $u);

        kmax_login_enqueue_styles();

        $this->assertFalse($called);
    }

    public function test_login_enqueue_styles_registers_style_handle(): void
    {
        $this->stubThemeMods();
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });
        Functions\when('wp_get_theme')->justReturn(new class {
            public function get(string $p): string {
                return '0.4.0';
            }
        });
        Functions\when('get_template_directory_uri')->justReturn('https://example.com/wp-content/themes/kmax');
        Functions\when('esc_url')->alias(fn($u) => $u);
        Functions\when('esc_url_raw')->alias(fn($u) => $u);

        $captured = null;
        Functions\when('wp_enqueue_style')->alias(function ($handle, $src, $deps, $version) use (&$captured) {
            $captured = compact('handle', 'src', 'deps', 'version');
        });
        Functions\when('wp_add_inline_style')->justReturn(true);

        kmax_login_enqueue_styles();

        $this->assertSame('kmax-login', $captured['handle']);
        $this->assertSame(
            'https://example.com/wp-content/themes/kmax/assets/css/login.css',
            $captured['src']
        );
        $this->assertSame(['login'], $captured['deps']);
        $this->assertSame('0.4.0', $captured['version']);
    }

    public function test_login_enqueue_styles_injects_logo_inline_css(): void
    {
        $this->stubThemeMods();
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });
        Functions\when('wp_get_theme')->justReturn(new class {
            public function get(string $p): string {
                return '0.4.0';
            }
        });
        Functions\when('get_template_directory_uri')->justReturn('https://example.com/wp-content/themes/kmax');
        Functions\when('esc_url')->alias(fn($u) => $u);
        Functions\when('esc_url_raw')->alias(fn($u) => $u);
        Functions\when('wp_enqueue_style')->justReturn(true);

        $inline_captured = null;
        Functions\when('wp_add_inline_style')->alias(function ($handle, $css) use (&$inline_captured) {
            $inline_captured = compact('handle', 'css');
        });

        kmax_login_enqueue_styles();

        $this->assertSame('kmax-login', $inline_captured['handle']);
        $this->assertStringContainsString('/assets/logo.png', $inline_captured['css']);
        $this->assertStringContainsString('.login h1 a', $inline_captured['css']);
        // No custom background configured, so no --kmax-login-bg var should appear.
        $this->assertStringNotContainsString('--kmax-login-bg', $inline_captured['css']);
    }

    public function test_login_enqueue_styles_adds_custom_background_variable(): void
    {
        $this->stubThemeMods(['login_background_image' => 'https://cdn.example.com/hero.jpg']);
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });
        Functions\when('wp_get_theme')->justReturn(new class {
            public function get(string $p): string {
                return '0.4.0';
            }
        });
        Functions\when('get_template_directory_uri')->justReturn('https://example.com/wp-content/themes/kmax');
        Functions\when('esc_url')->alias(fn($u) => $u);
        Functions\when('esc_url_raw')->alias(fn($u) => $u);
        Functions\when('wp_enqueue_style')->justReturn(true);

        $inline_captured = null;
        Functions\when('wp_add_inline_style')->alias(function ($handle, $css) use (&$inline_captured) {
            $inline_captured = $css;
        });

        kmax_login_enqueue_styles();

        $this->assertStringContainsString('--kmax-login-bg', $inline_captured);
        $this->assertStringContainsString('https://cdn.example.com/hero.jpg', $inline_captured);
    }

    // kmax_login_header_url / kmax_login_header_text

    public function test_login_header_url_points_to_home_when_enabled(): void
    {
        $this->stubThemeMods();
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });
        Functions\when('home_url')->justReturn('https://my-site.com/');

        $this->assertSame(
            'https://my-site.com/',
            kmax_login_header_url('https://wordpress.org/')
        );
    }

    public function test_login_header_url_is_unchanged_when_disabled(): void
    {
        $this->stubThemeMods(['login_enable' => false]);
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });

        $this->assertSame(
            'https://wordpress.org/',
            kmax_login_header_url('https://wordpress.org/')
        );
    }

    public function test_login_header_text_returns_site_name_when_enabled(): void
    {
        $this->stubThemeMods();
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });
        Functions\when('get_bloginfo')->justReturn('My KMAX Blog');

        $this->assertSame('My KMAX Blog', kmax_login_header_text('Powered by WordPress'));
    }

    public function test_login_header_text_is_unchanged_when_disabled(): void
    {
        $this->stubThemeMods(['login_enable' => false]);
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });

        $this->assertSame(
            'Powered by WordPress',
            kmax_login_header_text('Powered by WordPress')
        );
    }

    // kmax_login_body_class

    public function test_login_body_class_adds_kmax_marker_when_enabled(): void
    {
        $this->stubThemeMods();
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });

        $classes = kmax_login_body_class(['login']);

        $this->assertContains('kmax-login', $classes);
        $this->assertNotContains('theme-purple', $classes);
        $this->assertNotContains('kmax-login-has-custom-bg', $classes);
    }

    public function test_login_body_class_adds_theme_purple_when_style_is_style2(): void
    {
        $this->stubThemeMods(['theme_style' => 'style2']);
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });

        $classes = kmax_login_body_class(['login']);

        $this->assertContains('kmax-login', $classes);
        $this->assertContains('theme-purple', $classes);
    }

    public function test_login_body_class_adds_custom_bg_flag_when_image_configured(): void
    {
        $this->stubThemeMods(['login_background_image' => 'https://cdn.example.com/hero.jpg']);
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });

        $classes = kmax_login_body_class(['login']);

        $this->assertContains('kmax-login-has-custom-bg', $classes);
    }

    public function test_login_body_class_unchanged_when_disabled(): void
    {
        $this->stubThemeMods(['login_enable' => false]);
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });

        $classes = kmax_login_body_class(['login']);

        $this->assertSame(['login'], $classes);
    }

    // kmax_login_render_footer_text

    public function test_render_footer_text_outputs_configured_markup(): void
    {
        $this->stubThemeMods(['login_footer_text' => '© 2026 <a href="/">回到首页</a>']);
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });
        Functions\when('wp_kses_post')->alias(fn($text) => $text);

        ob_start();
        kmax_login_render_footer_text();
        $output = ob_get_clean();

        $this->assertStringContainsString('class="kmax-login-footer"', $output);
        $this->assertStringContainsString('© 2026 <a href="/">回到首页</a>', $output);
    }

    public function test_render_footer_text_outputs_nothing_when_empty(): void
    {
        $this->stubThemeMods();
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });
        Functions\when('wp_kses_post')->alias(fn($text) => $text);

        ob_start();
        kmax_login_render_footer_text();
        $output = ob_get_clean();

        $this->assertSame('', $output);
    }

    public function test_render_footer_text_outputs_nothing_when_disabled(): void
    {
        $this->stubThemeMods([
            'login_enable'      => false,
            'login_footer_text' => '不应该输出',
        ]);
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return $value;
        });
        Functions\when('wp_kses_post')->alias(fn($text) => $text);

        ob_start();
        kmax_login_render_footer_text();
        $output = ob_get_clean();

        $this->assertSame('', $output);
    }
}
