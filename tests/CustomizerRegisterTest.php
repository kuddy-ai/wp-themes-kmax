<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * Tests for customizer module functions.
 *
 * @covers kmax_customize_register
 * @covers kmax_sanitize_theme_style
 */
class CustomizerRegisterTest extends TestCase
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

    // Helper to create a mock WP_Customize_Manager.
    private function createMockCustomizeManager(): object
    {
        return new class {
            public array $sections = [];
            public array $settings = [];
            public array $controls = [];

            public function add_section(string $id, array $args): void {
                $this->sections[$id] = $args;
            }

            public function add_setting(string $id, array $args): void {
                $this->settings[$id] = $args;
            }

            public function add_control(string $id, array $args): void {
                $this->controls[$id] = $args;
            }
        };
    }

    // kmax_customize_register

    public function test_customize_register_adds_style_section(): void
    {
        Functions\when('__')->alias(function ($text, $domain = 'default') {
            return $text;
        });
        Functions\when('wp_get_nav_menus')->justReturn([]);

        $manager = $this->createMockCustomizeManager();

        kmax_customize_register($manager);

        $this->assertArrayHasKey('kmax_style', $manager->sections);
        $this->assertSame('主题风格', $manager->sections['kmax_style']['title']);
        $this->assertSame(30, $manager->sections['kmax_style']['priority']);
    }

    public function test_customize_register_adds_footer_section(): void
    {
        Functions\when('__')->alias(function ($text, $domain = 'default') {
            return $text;
        });
        Functions\when('wp_get_nav_menus')->justReturn([]);

        $manager = $this->createMockCustomizeManager();

        kmax_customize_register($manager);

        $this->assertArrayHasKey('kmax_footer', $manager->sections);
        $this->assertSame('底部信息', $manager->sections['kmax_footer']['title']);
        $this->assertSame(40, $manager->sections['kmax_footer']['priority']);
    }

    public function test_customize_register_adds_social_section(): void
    {
        Functions\when('__')->alias(function ($text, $domain = 'default') {
            return $text;
        });
        Functions\when('wp_get_nav_menus')->justReturn([]);

        $manager = $this->createMockCustomizeManager();

        kmax_customize_register($manager);

        $this->assertArrayHasKey('kmax_social', $manager->sections);
        $this->assertSame('社交链接', $manager->sections['kmax_social']['title']);
        $this->assertSame(35, $manager->sections['kmax_social']['priority']);
    }

    public function test_customize_register_adds_theme_style_setting(): void
    {
        Functions\when('__')->alias(function ($text, $domain = 'default') {
            return $text;
        });
        Functions\when('wp_get_nav_menus')->justReturn([]);

        $manager = $this->createMockCustomizeManager();

        kmax_customize_register($manager);

        $this->assertArrayHasKey('theme_style', $manager->settings);
        $this->assertSame('default', $manager->settings['theme_style']['default']);
        $this->assertSame('refresh', $manager->settings['theme_style']['transport']);
        $this->assertSame('kmax_sanitize_theme_style', $manager->settings['theme_style']['sanitize_callback']);
    }

    public function test_customize_register_adds_brand_name_setting(): void
    {
        Functions\when('__')->alias(function ($text, $domain = 'default') {
            return $text;
        });
        Functions\when('wp_get_nav_menus')->justReturn([]);

        $manager = $this->createMockCustomizeManager();

        kmax_customize_register($manager);

        $this->assertArrayHasKey('brand_name', $manager->settings);
        $this->assertSame('Geek', $manager->settings['brand_name']['default']);
    }

    public function test_customize_register_adds_icp_number_setting(): void
    {
        Functions\when('__')->alias(function ($text, $domain = 'default') {
            return $text;
        });
        Functions\when('wp_get_nav_menus')->justReturn([]);

        $manager = $this->createMockCustomizeManager();

        kmax_customize_register($manager);

        $this->assertArrayHasKey('icp_number', $manager->settings);
        $this->assertSame('', $manager->settings['icp_number']['default']);
    }

    public function test_customize_register_adds_social_links_setting(): void
    {
        Functions\when('__')->alias(function ($text, $domain = 'default') {
            return $text;
        });
        Functions\when('wp_get_nav_menus')->justReturn([]);

        $manager = $this->createMockCustomizeManager();

        kmax_customize_register($manager);

        $this->assertArrayHasKey('social_links', $manager->settings);
        $this->assertSame([], $manager->settings['social_links']['default']);
        $this->assertSame('kmax_sanitize_social_links', $manager->settings['social_links']['sanitize_callback']);
    }

    public function test_customize_register_adds_footer_menu_with_choices(): void
    {
        Functions\when('__')->alias(function ($text, $domain = 'default') {
            return $text;
        });

        $menu1 = new \stdClass();
        $menu1->term_id = 5;
        $menu1->name = 'Footer Menu';
        $menu2 = new \stdClass();
        $menu2->term_id = 10;
        $menu2->name = 'Links Menu';
        Functions\when('wp_get_nav_menus')->justReturn([$menu1, $menu2]);

        $manager = $this->createMockCustomizeManager();

        kmax_customize_register($manager);

        $this->assertArrayHasKey('footer_menu', $manager->settings);
        $this->assertArrayHasKey('footer_menu', $manager->controls);
        // Should have menu choices in the control.
        $this->assertArrayHasKey('', $manager->controls['footer_menu']['choices']);
        $this->assertArrayHasKey(5, $manager->controls['footer_menu']['choices']);
        $this->assertArrayHasKey(10, $manager->controls['footer_menu']['choices']);
    }

    public function test_customize_register_adds_links_menu_setting(): void
    {
        Functions\when('__')->alias(function ($text, $domain = 'default') {
            return $text;
        });
        Functions\when('wp_get_nav_menus')->justReturn([]);

        $manager = $this->createMockCustomizeManager();

        kmax_customize_register($manager);

        $this->assertArrayHasKey('links_menu', $manager->settings);
        $this->assertArrayHasKey('links_menu', $manager->controls);
    }
}