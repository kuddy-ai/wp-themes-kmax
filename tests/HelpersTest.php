<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * @covers kmax_style2
 * @covers kmax_category_tone
 * @covers kmax_category_icon
 * @covers kmax_reading_count
 * @covers kmax_get_brand_name
 * @covers kmax_get_brand_description
 * @covers kmax_get_sidebar_bio
 * @covers kmax_get_icp_number
 * @covers kmax_get_visit_count
 */
class HelpersTest extends TestCase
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

    // kmax_style2

    public function test_style2_returns_true_when_theme_mod_is_style2(): void
    {
        Functions\when('get_theme_mod')->justReturn('style2');
        $this->assertTrue(kmax_style2());
    }

    public function test_style2_returns_false_for_default_mod(): void
    {
        Functions\when('get_theme_mod')->justReturn('default');
        $this->assertFalse(kmax_style2());
    }

    // kmax_category_tone

    /**
     * @dataProvider categoryToneProvider
     */
    public function test_category_tone_returns_expected_color(string $name, string $expected): void
    {
        $this->assertSame($expected, kmax_category_tone($name));
    }

    public static function categoryToneProvider(): array
    {
        return [
            ['后端开发', 'green'],
            ['数据库', 'orange'],
            ['云计算', 'blue'],
            ['安全', 'lime'],
            ['开发工具', 'cyan'],
            ['前端开发', 'sky'],
            ['Linux', 'green'],
            ['未知分类', 'green'],
        ];
    }

    // kmax_category_icon

    /**
     * @dataProvider categoryIconProvider
     */
    public function test_category_icon_returns_expected_icon(string $name, string $expected): void
    {
        $this->assertSame($expected, kmax_category_icon($name));
    }

    public static function categoryIconProvider(): array
    {
        return [
            ['后端开发', 'solar:server-square-linear'],
            ['前端框架', 'solar:code-square-linear'],
            ['数据库优化', 'solar:database-linear'],
            ['MySQL 性能', 'solar:database-linear'],
            ['Redis 缓存', 'solar:database-linear'],
            ['云计算', 'solar:cloud-linear'],
            ['安全加固', 'solar:shield-check-linear'],
            ['开发工具', 'solar:widget-linear'],
            ['Linux 教程', 'simple-icons:linux'],
            ['Nginx 配置', 'simple-icons:nginx'],
            ['Docker 部署', 'simple-icons:docker'],
            ['Python 脚本', 'simple-icons:python'],
            ['PHP 8', 'simple-icons:php'],
            ['React 组件', 'simple-icons:react'],
            ['WordPress 插件', 'simple-icons:wordpress'],
            ['教程合集', 'solar:notebook-linear'],
            ['运维指南', 'solar:settings-linear'],
            ['默认分类', 'solar:folder-with-files-linear'],
        ];
    }

    // kmax_reading_count

    /**
     * @dataProvider readingCountProvider
     */
    public function test_reading_count_returns_formatted_number(int $post_id, string $expected): void
    {
        Functions\when('absint')->alias('abs');
        Functions\when('get_the_ID')->justReturn($post_id);
        Functions\when('apply_filters')->justReturn(null);
        Functions\when('get_post_meta')->justReturn('');
        Functions\when('get_theme_mod')->justReturn(true);
        Functions\when('number_format_i18n')->alias(function ($num, $decimals) {
            return number_format($num, $decimals);
        });
        $this->assertSame($expected, kmax_reading_count($post_id));
    }

    public static function readingCountProvider(): array
    {
        return [
            [1, '657'],
            [0, '620'],
            // Test 1000+ formatting (k suffix).
            // num = 620 + (seed * 37) % 900.
            // seed = 20: num = 620 + 740 = 1360 -> 1.4k.
            [20, '1.4k'],
        ];
    }

    public function test_reading_count_respects_kmax_post_views_filter(): void
    {
        Functions\when('absint')->alias('abs');
        Functions\when('get_the_ID')->justReturn(0);
        Functions\when('apply_filters')->alias(function ($hook, $value, $post_id) {
            return 'kmax_post_views' === $hook ? 4321 : $value;
        });
        Functions\when('get_post_meta')->justReturn('');
        Functions\when('get_theme_mod')->justReturn(true);
        Functions\when('number_format_i18n')->alias(function ($num, $decimals) {
            return number_format($num, $decimals);
        });
        $this->assertSame('4.3k', kmax_reading_count(5));
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function test_reading_count_uses_post_views_counter_plugin(): void
    {
        if (! function_exists('pvc_get_post_views')) {
            function pvc_get_post_views($post_id) {
                return 2048;
            }
        }

        Functions\when('absint')->alias('abs');
        Functions\when('get_the_ID')->justReturn(0);
        Functions\when('apply_filters')->justReturn(null);
        Functions\when('get_post_meta')->justReturn('');
        Functions\when('get_theme_mod')->justReturn(true);
        Functions\when('number_format_i18n')->alias(function ($num, $decimals) {
            return number_format($num, $decimals);
        });

        $this->assertSame('2.0k', kmax_reading_count(10));
    }

    public function test_reading_count_uses_postmeta_when_plugin_stores_views(): void
    {
        Functions\when('absint')->alias('abs');
        Functions\when('get_the_ID')->justReturn(0);
        Functions\when('apply_filters')->justReturn(null);
        Functions\when('get_post_meta')->alias(function ($post_id, $meta_key, $single) {
            return 'views' === $meta_key ? '888' : '';
        });
        Functions\when('get_theme_mod')->justReturn(true);
        Functions\when('number_format_i18n')->alias(function ($num, $decimals) {
            return number_format($num, $decimals);
        });

        $this->assertSame('888', kmax_reading_count(11));
    }

    public function test_reading_count_returns_zero_when_demo_disabled(): void
    {
        Functions\when('absint')->alias('abs');
        Functions\when('get_the_ID')->justReturn(0);
        Functions\when('apply_filters')->justReturn(null);
        Functions\when('get_post_meta')->justReturn('');
        Functions\when('get_theme_mod')->justReturn(false);
        Functions\when('number_format_i18n')->alias(function ($num, $decimals) {
            return number_format($num, $decimals);
        });

        $this->assertSame('0', kmax_reading_count(42));
    }

    // kmax_get_brand_name

    public function test_get_brand_name_returns_default(): void
    {
        Functions\when('get_theme_mod')->justReturn('Geek');
        $this->assertSame('Geek', kmax_get_brand_name());
    }

    public function test_get_brand_name_returns_custom(): void
    {
        Functions\when('get_theme_mod')->justReturn('MyBrand');
        $this->assertSame('MyBrand', kmax_get_brand_name());
    }

    // kmax_get_brand_description

    public function test_get_brand_description_returns_default(): void
    {
        Functions\when('get_theme_mod')->justReturn('热爱技术、拥抱开源，构建更好的开发者社区。');
        $this->assertSame('热爱技术、拥抱开源，构建更好的开发者社区。', kmax_get_brand_description());
    }

    // kmax_get_sidebar_bio

    public function test_get_sidebar_bio_returns_default(): void
    {
        Functions\when('get_theme_mod')->justReturn('专注于后端开发、云计算与系统设计，记录技术成长，分享实战经验。');
        $this->assertSame('专注于后端开发、云计算与系统设计，记录技术成长，分享实战经验。', kmax_get_sidebar_bio());
    }

    // kmax_get_icp_number

    public function test_get_icp_number_returns_theme_mod_when_set(): void
    {
        Functions\when('get_theme_mod')->justReturn('京ICP备12345678号');
        Functions\when('get_option')->justReturn('京ICP备00000000号');
        $this->assertSame('京ICP备12345678号', kmax_get_icp_number());
    }

    public function test_get_icp_number_falls_back_to_option(): void
    {
        Functions\when('get_theme_mod')->justReturn('');
        Functions\when('get_option')->justReturn('京ICP备00000000号');
        $this->assertSame('京ICP备00000000号', kmax_get_icp_number());
    }

    public function test_get_icp_number_returns_empty_when_both_unset(): void
    {
        Functions\when('get_theme_mod')->justReturn('');
        Functions\when('get_option')->justReturn('');
        $this->assertSame('', kmax_get_icp_number());
    }

    // kmax_get_visit_count

    public function test_get_visit_count_returns_manual_value(): void
    {
        Functions\when('get_theme_mod')->alias(function ($key, $default = null) {
            return 'visit_count' === $key ? '32.6k' : $default;
        });
        $this->assertSame('32.6k', kmax_get_visit_count());
    }

    public function test_get_visit_count_respects_kmax_site_views_filter(): void
    {
        Functions\when('get_theme_mod')->alias(function ($key, $default = null) {
            return 'enable_demo_views' === $key ? true : '';
        });
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            return 'kmax_site_views' === $hook ? 54321 : $value;
        });
        Functions\when('wp_cache_get')->justReturn(false);
        Functions\when('wp_cache_set')->justReturn(true);
        Functions\when('number_format_i18n')->alias(function ($num, $decimals) {
            return number_format($num, $decimals);
        });
        $this->assertSame('54.3k', kmax_get_visit_count());
    }

    public function test_get_visit_count_sums_real_views_from_postmeta(): void
    {
        Functions\when('get_theme_mod')->alias(function ($key, $default = null) {
            return 'enable_demo_views' === $key ? true : '';
        });
        Functions\when('apply_filters')->justReturn(null);
        Functions\when('wp_cache_get')->justReturn(false);
        Functions\when('wp_cache_set')->justReturn(true);
        Functions\when('get_posts')->justReturn([101, 102, 103]);
        Functions\when('get_post_meta')->alias(function ($post_id, $meta_key, $single) {
            if ('views' !== $meta_key) {
                return '';
            }
            return (string) match ($post_id) {
                101 => 800,
                102 => 1500,
                103 => 4700,
                default => 0,
            };
        });
        Functions\when('number_format_i18n')->alias(function ($num, $decimals) {
            return number_format($num, $decimals);
        });

        $this->assertSame('7.0k', kmax_get_visit_count());
    }

    public function test_get_visit_count_returns_demo_placeholder_when_no_real_data(): void
    {
        Functions\when('get_theme_mod')->alias(function ($key, $default = null) {
            if ('visit_count' === $key) {
                return '';
            }
            return 'enable_demo_views' === $key ? true : $default;
        });
        Functions\when('apply_filters')->justReturn(null);
        Functions\when('wp_cache_get')->justReturn(false);
        Functions\when('wp_cache_set')->justReturn(true);
        Functions\when('get_posts')->justReturn([]);
        Functions\when('wp_count_posts')->justReturn((object) ['publish' => 10]);
        Functions\when('number_format_i18n')->alias(function ($num, $decimals) {
            return number_format($num, $decimals);
        });

        // 10 * 876 + 12800 = 21560 -> 21.6k
        $this->assertSame('21.6k', kmax_get_visit_count());
    }

    public function test_get_visit_count_returns_empty_when_demo_disabled(): void
    {
        Functions\when('get_theme_mod')->alias(function ($key, $default = null) {
            if ('visit_count' === $key) {
                return '';
            }
            return 'enable_demo_views' === $key ? false : $default;
        });
        Functions\when('apply_filters')->justReturn(null);
        Functions\when('wp_cache_get')->justReturn(false);
        Functions\when('wp_cache_set')->justReturn(true);
        Functions\when('get_posts')->justReturn([]);
        Functions\when('number_format_i18n')->alias(function ($num, $decimals) {
            return number_format($num, $decimals);
        });

        $this->assertSame('', kmax_get_visit_count());
    }

    public function test_get_visit_count_uses_cached_total(): void
    {
        Functions\when('get_theme_mod')->alias(function ($key, $default = null) {
            return 'enable_demo_views' === $key ? true : '';
        });
        Functions\when('apply_filters')->justReturn(null);
        // Simulate a cached total from a previous request.
        Functions\when('wp_cache_get')->justReturn(9876);
        Functions\when('get_posts')->alias(function () {
            throw new \LogicException('get_posts should not be called when cache hits');
        });
        Functions\when('number_format_i18n')->alias(function ($num, $decimals) {
            return number_format($num, $decimals);
        });

        $this->assertSame('9.9k', kmax_get_visit_count());
    }

    // kmax_get_theme_version

    public function test_get_theme_version_returns_version_string(): void
    {
        $theme = $this->createMock(\WP_Theme::class);
        $theme->method('get')->with('Version')->willReturn('0.3.66');
        Functions\when('wp_get_theme')->justReturn($theme);
        $this->assertSame('0.3.66', kmax_get_theme_version());
    }

    // kmax_get_popular_posts

    public function test_get_popular_posts_orders_recent_posts_by_supported_views(): void
    {
        $get_posts_args = array();
        Functions\when('get_posts')->alias(function ($args) use (&$get_posts_args) {
            $get_posts_args = $args;
            return array(10, 11, 12, 13, 14, 15);
        });
        Functions\when('absint')->alias('abs');
        Functions\when('apply_filters')->justReturn(null);
        Functions\when('get_post_meta')->alias(function ($post_id, $meta_key) {
            $views = array(
                10 => array('views' => '50'),
                11 => array('post_views_count' => '300'),
                12 => array('page_views_count' => '25'),
                13 => array('_post_views' => '200'),
            );

            return $views[$post_id][$meta_key] ?? '';
        });

        $result = kmax_get_popular_posts();

        $this->assertInstanceOf(\WP_Query::class, $result);
        $this->assertSame(-1, $get_posts_args['posts_per_page']);
        $this->assertSame('ids', $get_posts_args['fields']);
        $this->assertSame('date', $get_posts_args['orderby']);
        $this->assertSame('DESC', $get_posts_args['order']);
        $this->assertSame('post__in', $result->query_vars['orderby']);
        $this->assertSame(array(11, 13, 10, 12, 14), $result->query_vars['post__in']);
    }

    public function test_get_popular_posts_falls_back_to_recent_posts_when_no_views_exist(): void
    {
        Functions\when('get_posts')->justReturn(array(21, 22, 23, 24, 25, 26));
        Functions\when('absint')->alias('abs');
        Functions\when('apply_filters')->justReturn(null);
        Functions\when('get_post_meta')->justReturn('');

        $result = kmax_get_popular_posts();

        $this->assertInstanceOf(\WP_Query::class, $result);
        $this->assertSame(array(21, 22, 23, 24, 25), $result->query_vars['post__in']);
        $this->assertSame('post__in', $result->query_vars['orderby']);
    }

    public function test_get_popular_posts_returns_empty_query_when_no_recent_posts_exist(): void
    {
        Functions\when('get_posts')->justReturn(array());

        $result = kmax_get_popular_posts();

        $this->assertInstanceOf(\WP_Query::class, $result);
        $this->assertSame(array(0), $result->query_vars['post__in']);
    }

    public function test_get_post_views_value_reads_supported_sources(): void
    {
        Functions\when('absint')->alias('abs');
        Functions\when('apply_filters')->justReturn(null);
        Functions\when('get_post_meta')->alias(function ($post_id, $meta_key) {
            return 42 === $post_id && 'post_views_count' === $meta_key ? '888' : '';
        });

        $this->assertSame(888, kmax_get_post_views_value(42));
    }
}
