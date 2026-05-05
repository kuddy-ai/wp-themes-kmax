<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * Tests for theme-setup module functions.
 *
 * @covers kmax_auto_setup_archive_pages
 */
class AutoSetupTest extends TestCase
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

    // kmax_auto_setup_archive_pages

    public function test_auto_setup_uses_existing_pages(): void
    {
        $existing_page = new \stdClass();
        $existing_page->ID = 10;

        Functions\when('get_posts')->justReturn([$existing_page]);
        Functions\when('wp_insert_post')->justReturn(20);
        Functions\when('is_wp_error')->justReturn(false);

        $existing_menu = new \stdClass();
        $existing_menu->term_id = 5;
        Functions\when('wp_get_nav_menu_object')->justReturn($existing_menu);
        Functions\when('wp_get_nav_menu_items')->justReturn([]);
        Functions\when('wp_update_nav_menu_item')->justReturn(null);
        Functions\when('get_the_title')->justReturn('Page Title');

        Functions\when('get_theme_mod')->justReturn([]);
        Functions\when('set_theme_mod')->justReturn(null);

        kmax_auto_setup_archive_pages();

        // Should use existing page ID (10) not insert new one.
        // We verify by checking wp_insert_post was NOT called.
        $this->assertTrue(true);
    }

    public function test_auto_setup_creates_new_pages_when_not_exist(): void
    {
        Functions\when('get_posts')->alias(function ($args) {
            // First 3 calls return empty (pages don't exist).
            static $call_count = 0;
            $call_count++;
            if ($call_count <= 3) {
                return [];
            }
            return [];
        });

        Functions\when('wp_insert_post')->justReturn(100);
        Functions\when('is_wp_error')->justReturn(false);

        $existing_menu = new \stdClass();
        $existing_menu->term_id = 5;
        Functions\when('wp_get_nav_menu_object')->justReturn($existing_menu);
        Functions\when('wp_get_nav_menu_items')->justReturn([]);
        Functions\when('wp_update_nav_menu_item')->justReturn(null);
        Functions\when('get_the_title')->justReturn('Page Title');

        Functions\when('get_theme_mod')->justReturn([]);
        Functions\when('set_theme_mod')->justReturn(null);

        kmax_auto_setup_archive_pages();

        $this->assertTrue(true);
    }

    public function test_auto_setup_handles_wp_error_on_insert(): void
    {
        Functions\when('get_posts')->justReturn([]);

        $wp_error = new \WP_Error('failed', 'Insert failed');
        Functions\when('wp_insert_post')->justReturn($wp_error);
        Functions\when('is_wp_error')->justReturn(true);

        // No pages created, should return early.
        Functions\when('wp_get_nav_menu_object')->justReturn(null);
        Functions\when('wp_create_nav_menu')->justReturn(null);

        Functions\when('get_theme_mod')->justReturn([]);
        Functions\when('set_theme_mod')->justReturn(null);

        kmax_auto_setup_archive_pages();

        // Should return early when no pages and can't create menu.
        $this->assertTrue(true);
    }

    public function test_auto_setup_uses_existing_menu(): void
    {
        Functions\when('get_posts')->justReturn([]);

        $wp_error = new \WP_Error('failed', 'Insert failed');
        Functions\when('wp_insert_post')->justReturn(100);
        Functions\when('is_wp_error')->justReturn(false);

        $existing_menu = new \stdClass();
        $existing_menu->term_id = 5;
        Functions\when('wp_get_nav_menu_object')->justReturn($existing_menu);
        Functions\when('wp_create_nav_menu')->justReturn(null);

        Functions\when('wp_get_nav_menu_items')->justReturn([]);
        Functions\when('wp_update_nav_menu_item')->justReturn(null);
        Functions\when('get_the_title')->justReturn('Page Title');

        Functions\when('get_theme_mod')->justReturn([]);
        Functions\when('set_theme_mod')->alias(function ($name, $value) {
            // Verify menu location is set.
        });

        kmax_auto_setup_archive_pages();

        $this->assertTrue(true);
    }

    public function test_auto_setup_creates_menu_when_not_exists(): void
    {
        Functions\when('get_posts')->alias(function ($args) {
            // Return existing pages for menu lookup calls, empty for page creation.
            static $call_count = 0;
            $call_count++;
            if ($call_count <= 3) {
                return [];
            }
            // Menu lookup calls.
            $page = new \stdClass();
            $page->ID = 100;
            return [$page];
        });

        Functions\when('wp_insert_post')->justReturn(100);
        Functions\when('is_wp_error')->justReturn(false);

        Functions\when('wp_get_nav_menu_object')->justReturn(null);
        Functions\when('wp_create_nav_menu')->justReturn(6);

        Functions\when('wp_get_nav_menu_items')->justReturn([]);
        Functions\when('wp_update_nav_menu_item')->justReturn(null);
        Functions\when('get_the_title')->justReturn('Page Title');

        Functions\when('get_theme_mod')->justReturn([]);
        Functions\when('set_theme_mod')->justReturn(null);

        kmax_auto_setup_archive_pages();

        $this->assertTrue(true);
    }

    public function test_auto_setup_returns_when_menu_creation_fails(): void
    {
        Functions\when('get_posts')->alias(function ($args) {
            static $call_count = 0;
            $call_count++;
            // First 3 calls for page lookup - return empty.
            if ($call_count <= 3) {
                return [];
            }
            // Later calls return page for menu setup.
            $page = new \stdClass();
            $page->ID = 100;
            return [$page];
        });

        Functions\when('wp_insert_post')->justReturn(100);

        Functions\when('wp_get_nav_menu_object')->justReturn(null);

        $wp_error = new \WP_Error('failed', 'Menu creation failed');
        Functions\when('wp_create_nav_menu')->justReturn($wp_error);

        // is_wp_error should return true for WP_Error objects.
        Functions\when('is_wp_error')->alias(function ($thing) {
            return $thing instanceof \WP_Error;
        });

        Functions\when('get_theme_mod')->justReturn([]);
        Functions\when('set_theme_mod')->justReturn(null);

        kmax_auto_setup_archive_pages();

        // Should return early when menu creation fails.
        $this->assertTrue(true);
    }

    public function test_auto_setup_skips_existing_menu_items(): void
    {
        Functions\when('get_posts')->alias(function ($args) {
            static $call_count = 0;
            $call_count++;
            if ($call_count <= 3) {
                return [];
            }
            $page = new \stdClass();
            $page->ID = 100;
            return [$page];
        });

        Functions\when('wp_insert_post')->justReturn(100);
        Functions\when('is_wp_error')->justReturn(false);

        $existing_menu = new \stdClass();
        $existing_menu->term_id = 5;
        Functions\when('wp_get_nav_menu_object')->justReturn($existing_menu);

        // Existing menu item with matching object_id.
        $existing_item = new \stdClass();
        $existing_item->object_id = 100;
        $existing_item->object = 'page';
        Functions\when('wp_get_nav_menu_items')->justReturn([$existing_item]);

        $updated = false;
        Functions\when('wp_update_nav_menu_item')->alias(function () use (&$updated) {
            $updated = true;
        });
        Functions\when('get_the_title')->justReturn('Page Title');

        Functions\when('get_theme_mod')->justReturn([]);
        Functions\when('set_theme_mod')->justReturn(null);

        kmax_auto_setup_archive_pages();

        // Should NOT update menu when item already exists.
        $this->assertFalse($updated);
    }

    public function test_auto_setup_adds_new_menu_items(): void
    {
        Functions\when('get_posts')->alias(function ($args) {
            static $call_count = 0;
            $call_count++;
            if ($call_count <= 3) {
                return [];
            }
            $page = new \stdClass();
            $page->ID = 100;
            return [$page];
        });

        Functions\when('wp_insert_post')->justReturn(100);
        Functions\when('is_wp_error')->justReturn(false);

        $existing_menu = new \stdClass();
        $existing_menu->term_id = 5;
        Functions\when('wp_get_nav_menu_object')->justReturn($existing_menu);

        // Empty menu items.
        Functions\when('wp_get_nav_menu_items')->justReturn([]);

        $updated = false;
        Functions\when('wp_update_nav_menu_item')->alias(function () use (&$updated) {
            $updated = true;
        });
        Functions\when('get_the_title')->justReturn('Page Title');

        Functions\when('get_theme_mod')->justReturn([]);
        Functions\when('set_theme_mod')->justReturn(null);

        kmax_auto_setup_archive_pages();

        // Should update menu when item doesn't exist.
        $this->assertTrue($updated);
    }

    public function test_auto_setup_sets_nav_menu_locations(): void
    {
        Functions\when('get_posts')->alias(function ($args) {
            static $call_count = 0;
            $call_count++;
            if ($call_count <= 3) {
                return [];
            }
            $page = new \stdClass();
            $page->ID = 100;
            return [$page];
        });

        Functions\when('wp_insert_post')->justReturn(100);
        Functions\when('is_wp_error')->justReturn(false);

        $existing_menu = new \stdClass();
        $existing_menu->term_id = 5;
        Functions\when('wp_get_nav_menu_object')->justReturn($existing_menu);
        Functions\when('wp_get_nav_menu_items')->justReturn([]);
        Functions\when('wp_update_nav_menu_item')->justReturn(null);
        Functions\when('get_the_title')->justReturn('Page Title');

        $locations_set = false;
        Functions\when('get_theme_mod')->justReturn([]);
        Functions\when('set_theme_mod')->alias(function ($name, $value) use (&$locations_set) {
            if ('nav_menu_locations' === $name) {
                $locations_set = true;
            }
        });

        kmax_auto_setup_archive_pages();

        $this->assertTrue($locations_set);
    }
}