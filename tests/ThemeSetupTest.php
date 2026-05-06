<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * Tests for theme-setup module functions.
 *
 * @covers kmax_excerpt_length
 * @covers kmax_excerpt_more
 * @covers kmax_setup
 * @covers kmax_random_post_redirect
 */
class ThemeSetupTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        \Brain\Monkey\setUp();

        // Mock WordPress i18n function.
        Functions\when('__')->alias(function ($text, $domain = 'default') {
            return $text;
        });
    }

    protected function tearDown(): void
    {
        \Brain\Monkey\tearDown();
        parent::tearDown();
    }

    // kmax_excerpt_length

    public function test_excerpt_length_returns_62(): void
    {
        $this->assertSame(62, kmax_excerpt_length());
    }

    // kmax_excerpt_more

    public function test_excerpt_more_returns_ellipsis(): void
    {
        $this->assertSame('...', kmax_excerpt_more());
    }

    // kmax_setup

    public function test_setup_adds_title_tag_support(): void
    {
        $supports_added = [];
        Functions\when('add_theme_support')->alias(function ($feature, $args = null) use (&$supports_added) {
            $supports_added[$feature] = $args;
        });
        Functions\when('register_nav_menus')->alias(function () {});

        kmax_setup();

        $this->assertArrayHasKey('title-tag', $supports_added);
    }

    public function test_setup_adds_post_thumbnails_support(): void
    {
        $supports_added = [];
        Functions\when('add_theme_support')->alias(function ($feature, $args = null) use (&$supports_added) {
            $supports_added[$feature] = $args;
        });
        Functions\when('register_nav_menus')->alias(function () {});

        kmax_setup();

        $this->assertArrayHasKey('post-thumbnails', $supports_added);
    }

    public function test_setup_adds_automatic_feed_links_support(): void
    {
        $supports_added = [];
        Functions\when('add_theme_support')->alias(function ($feature, $args = null) use (&$supports_added) {
            $supports_added[$feature] = $args;
        });
        Functions\when('register_nav_menus')->alias(function () {});

        kmax_setup();

        $this->assertArrayHasKey('automatic-feed-links', $supports_added);
    }

    public function test_setup_adds_html5_support_with_correct_features(): void
    {
        $supports_added = [];
        Functions\when('add_theme_support')->alias(function ($feature, $args = null) use (&$supports_added) {
            $supports_added[$feature] = $args;
        });
        Functions\when('register_nav_menus')->alias(function () {});

        kmax_setup();

        $this->assertArrayHasKey('html5', $supports_added);
        $html5_features = $supports_added['html5'];
        $this->assertContains('search-form', $html5_features);
        $this->assertContains('comment-form', $html5_features);
        $this->assertContains('comment-list', $html5_features);
        $this->assertContains('gallery', $html5_features);
        $this->assertContains('caption', $html5_features);
        $this->assertContains('style', $html5_features);
        $this->assertContains('script', $html5_features);
    }

    public function test_setup_registers_primary_menu(): void
    {
        $menus_registered = [];
        Functions\when('add_theme_support')->alias(function () {});
        Functions\when('register_nav_menus')->alias(function ($menus) use (&$menus_registered) {
            $menus_registered = $menus;
        });

        kmax_setup();

        $this->assertArrayHasKey('primary', $menus_registered);
        $this->assertSame('Primary Navigation', $menus_registered['primary']);
    }

    // kmax_random_post_redirect

    public function test_random_post_redirect_returns_early_when_no_query_param(): void
    {
        unset($_GET['kmax_random']);

        kmax_random_post_redirect();
        $this->assertTrue(true);
    }

    public function test_random_post_redirect_redirects_to_home_on_invalid_nonce(): void
    {
        $_GET['kmax_random'] = '1';
        $_GET['_wpnonce'] = 'invalid_nonce';

        $redirected = false;
        Functions\when('wp_verify_nonce')->justReturn(false);
        Functions\when('wp_safe_redirect')->alias(function ($url) use (&$redirected) {
            $redirected = $url;
        });
        Functions\when('home_url')->justReturn('https://example.com/');

        kmax_random_post_redirect();
        $this->assertSame('https://example.com/', $redirected);

        unset($_GET['kmax_random'], $_GET['_wpnonce']);
    }

    public function test_random_post_redirect_redirects_to_random_post(): void
    {
        $_GET['kmax_random'] = '1';
        $_GET['_wpnonce'] = 'valid_nonce';

        $redirected = false;
        Functions\when('wp_verify_nonce')->justReturn(true);
        Functions\when('get_posts')->justReturn([42]);
        Functions\when('get_permalink')->justReturn('https://example.com/post/42');
        Functions\when('wp_safe_redirect')->alias(function ($url) use (&$redirected) {
            $redirected = $url;
        });

        kmax_random_post_redirect();
        $this->assertSame('https://example.com/post/42', $redirected);

        unset($_GET['kmax_random'], $_GET['_wpnonce']);
    }

    public function test_random_post_redirect_redirects_to_home_when_no_posts(): void
    {
        $_GET['kmax_random'] = '1';
        $_GET['_wpnonce'] = 'valid_nonce';

        $redirected = false;
        Functions\when('wp_verify_nonce')->justReturn(true);
        Functions\when('get_posts')->justReturn([]);
        Functions\when('home_url')->justReturn('https://example.com/');
        Functions\when('wp_safe_redirect')->alias(function ($url) use (&$redirected) {
            $redirected = $url;
        });

        kmax_random_post_redirect();
        $this->assertSame('https://example.com/', $redirected);

        unset($_GET['kmax_random'], $_GET['_wpnonce']);
    }
}
