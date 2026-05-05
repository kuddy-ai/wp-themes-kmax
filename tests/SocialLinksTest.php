<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * Tests for social-links module functions.
 *
 * Note: sanitize_key is stubbed in bootstrap.php and cannot be mocked by Brain\Monkey.
 * Tests rely on the stub implementation.
 *
 * @covers kmax_sanitize_social_links
 * @covers kmax_social_links
 * @covers kmax_render_social_links
 */
class SocialLinksTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        \Brain\Monkey\setUp();

        // Stub WordPress functions - sanitize_key is already stubbed in bootstrap.php.
        Functions\when('esc_url_raw')->alias(function ($url) {
            return filter_var($url, FILTER_SANITIZE_URL) ?: '';
        });
        Functions\when('esc_url')->alias(function ($url) {
            return $url;
        });
        Functions\when('esc_attr')->alias('htmlspecialchars');
        Functions\when('esc_html')->alias('htmlspecialchars');
        Functions\when('esc_attr__')->alias(function ($text, $domain) {
            return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        });
    }

    protected function tearDown(): void
    {
        \Brain\Monkey\tearDown();
        parent::tearDown();
    }

    // kmax_sanitize_social_links

    public function test_sanitize_social_links_returns_empty_array_for_empty_input(): void
    {
        $this->assertSame([], kmax_sanitize_social_links(null));
        $this->assertSame([], kmax_sanitize_social_links(''));
        $this->assertSame([], kmax_sanitize_social_links([]));
    }

    public function test_sanitize_social_links_returns_empty_array_for_invalid_json(): void
    {
        $this->assertSame([], kmax_sanitize_social_links('not valid json'));
        $this->assertSame([], kmax_sanitize_social_links('{invalid}'));
    }

    public function test_sanitize_social_links_filters_entries_without_icon_or_url(): void
    {
        $input = json_encode([
            ['icon' => 'github', 'url' => 'https://github.com/user'],
            ['icon' => '', 'url' => 'https://twitter.com/user'],
            ['icon' => 'twitter', 'url' => ''],
            ['url' => 'https://example.com'],
        ]);

        $result = kmax_sanitize_social_links($input);
        $this->assertCount(1, $result);
        $this->assertSame('github', $result[0]['icon']);
        $this->assertSame('https://github.com/user', $result[0]['url']);
    }

    public function test_sanitize_social_links_sanitizes_icon_key(): void
    {
        // Uses the stubbed sanitize_key from bootstrap.php.
        $input = json_encode([
            ['icon' => 'GitHub-Dev', 'url' => 'https://github.com/user'],
        ]);

        $result = kmax_sanitize_social_links($input);
        $this->assertSame('github-dev', $result[0]['icon']);
    }

    public function test_sanitize_social_links_handles_multiple_valid_entries(): void
    {
        $input = json_encode([
            ['icon' => 'github', 'url' => 'https://github.com/user'],
            ['icon' => 'twitter', 'url' => 'https://twitter.com/user'],
            ['icon' => 'email', 'url' => 'mailto:test@example.com'],
        ]);

        $result = kmax_sanitize_social_links($input);
        $this->assertCount(3, $result);
        $this->assertSame('github', $result[0]['icon']);
        $this->assertSame('twitter', $result[1]['icon']);
        $this->assertSame('email', $result[2]['icon']);
    }

    public function test_sanitize_social_links_sanitizes_urls(): void
    {
        $input = json_encode([
            ['icon' => 'github', 'url' => 'https://github.com/user?tab=repo'],
        ]);

        $result = kmax_sanitize_social_links($input);
        $this->assertSame('https://github.com/user?tab=repo', $result[0]['url']);
    }

    // kmax_social_links

    public function test_social_links_returns_empty_array_when_theme_mod_is_empty(): void
    {
        Functions\when('get_theme_mod')->justReturn([]);
        $this->assertSame([], kmax_social_links());
    }

    public function test_social_links_filters_invalid_entries(): void
    {
        Functions\when('get_theme_mod')->justReturn([
            ['icon' => 'github', 'url' => 'https://github.com/user'],
            ['icon' => '', 'url' => 'https://twitter.com'],
        ]);

        $result = kmax_social_links();
        $this->assertCount(1, $result);
        $this->assertSame('github', $result[0]['icon']);
        $this->assertSame('https://github.com/user', $result[0]['url']);
        $this->assertSame('https://api.iconify.design/simple-icons/github.svg', $result[0]['icon_url']);
    }

    public function test_social_links_handles_non_array_theme_mod(): void
    {
        Functions\when('get_theme_mod')->justReturn('not an array');
        $this->assertSame([], kmax_social_links());
    }

    public function test_social_links_generates_icon_url(): void
    {
        Functions\when('get_theme_mod')->justReturn([
            ['icon' => 'github', 'url' => 'https://github.com/user'],
        ]);

        $result = kmax_social_links();
        $this->assertSame('https://api.iconify.design/simple-icons/github.svg', $result[0]['icon_url']);
    }

    // kmax_render_social_links

    public function test_render_social_links_outputs_nothing_when_empty(): void
    {
        Functions\when('get_theme_mod')->justReturn([]);

        // Should output nothing when no links.
        ob_start();
        kmax_render_social_links();
        $output = ob_get_clean();

        $this->assertSame('', $output);
    }

    public function test_render_social_links_outputs_wrapper_div(): void
    {
        Functions\when('get_theme_mod')->justReturn([
            ['icon' => 'github', 'url' => 'https://github.com/user'],
        ]);

        ob_start();
        kmax_render_social_links('social-links', 'icon');
        $output = ob_get_clean();

        $this->assertStringContainsString('<div class="social-links"', $output);
        $this->assertStringContainsString('aria-label', $output);
    }

    public function test_render_social_links_outputs_icon_style_links(): void
    {
        Functions\when('get_theme_mod')->justReturn([
            ['icon' => 'github', 'url' => 'https://github.com/user'],
            ['icon' => 'twitter', 'url' => 'https://twitter.com/user'],
        ]);

        ob_start();
        kmax_render_social_links('social', 'icon');
        $output = ob_get_clean();

        // Should contain iconify spans.
        $this->assertStringContainsString('data-icon="simple-icons:github"', $output);
        $this->assertStringContainsString('data-icon="simple-icons:twitter"', $output);
        $this->assertStringContainsString('target=', $output);
    }

    public function test_render_social_links_outputs_text_style_links(): void
    {
        Functions\when('get_theme_mod')->justReturn([
            ['icon' => 'github', 'url' => 'https://github.com/user'],
        ]);

        ob_start();
        kmax_render_social_links('social', 'text');
        $output = ob_get_clean();

        // Text style shows icon name as link text.
        $this->assertStringContainsString('>github<', $output);
        $this->assertStringNotContainsString('data-icon', $output);
    }

    public function test_render_social_links_email_has_no_target(): void
    {
        Functions\when('get_theme_mod')->justReturn([
            ['icon' => 'email', 'url' => 'mailto:test@example.com'],
        ]);

        ob_start();
        kmax_render_social_links('social', 'icon');
        $output = ob_get_clean();

        // Email links should NOT have target="_blank".
        $this->assertStringContainsString('href="mailto:test@example.com"', $output);
        $this->assertStringNotContainsString('target="_blank"', $output);
    }

    public function test_render_social_links_closes_wrapper_div(): void
    {
        Functions\when('get_theme_mod')->justReturn([
            ['icon' => 'github', 'url' => 'https://github.com/user'],
        ]);

        ob_start();
        kmax_render_social_links('social');
        $output = ob_get_clean();

        $this->assertStringContainsString('</div>', $output);
    }
}
