<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * Tests for WordPress-dependent helper functions that require mocking.
 *
 * @covers kmax_category_label
 * @covers kmax_post_category_tone
 * @covers kmax_thumb_word
 * @covers kmax_primary_menu
 * @covers kmax_category_counts
 * @covers kmax_page_link_by_template
 */
class HelpersWordPressTest extends TestCase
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

    // kmax_category_label

    public function test_category_label_returns_first_category_name(): void
    {
        $category = new \stdClass();
        $category->name = '后端开发';
        Functions\when('get_the_category')->justReturn([$category]);
        Functions\when('get_the_ID')->justReturn(42);
        $this->assertSame('后端开发', kmax_category_label(42));
    }

    public function test_category_label_uses_current_post_id_when_zero(): void
    {
        $category = new \stdClass();
        $category->name = '前端开发';
        Functions\when('get_the_category')->justReturn([$category]);
        Functions\when('get_the_ID')->justReturn(99);
        $this->assertSame('前端开发', kmax_category_label(0));
    }

    public function test_category_label_returns_default_when_no_categories(): void
    {
        Functions\when('get_the_category')->justReturn([]);
        Functions\when('get_the_ID')->justReturn(1);
        $this->assertSame('技术', kmax_category_label(1));
    }

    // kmax_post_category_tone

    public function test_post_category_tone_returns_correct_tone(): void
    {
        $category = new \stdClass();
        $category->name = '数据库';
        Functions\when('get_the_category')->justReturn([$category]);
        Functions\when('get_the_ID')->justReturn(1);
        $this->assertSame('orange', kmax_post_category_tone(1));
    }

    // kmax_thumb_word

    public function test_thumb_word_returns_cover_keyword_when_set(): void
    {
        Functions\when('get_post_meta')->justReturn('CustomWord');
        $this->assertSame('CustomWord', kmax_thumb_word(1));
    }

    /**
     * @dataProvider thumbWordProvider
     */
    public function test_thumb_word_matches_keywords_in_title(string $title, string $expected): void
    {
        Functions\when('get_post_meta')->justReturn('');
        Functions\when('get_the_title')->justReturn($title);
        Functions\when('get_the_ID')->justReturn(1);
        $this->assertSame($expected, kmax_thumb_word(1));
    }

    public static function thumbWordProvider(): array
    {
        return [
            ['Django 教程', 'django'],
            ['MySQL 性能优化', 'MySQL'],
            ['Redis 缓存策略', 'redis'],
            ['Python 入门', 'Python'],
            ['CentOS 7 部署', 'Linux'],
            ['centOS 安装指南', 'Linux'],
            ['PHP 8 新特性', 'PHP'],
            ['微信支付接入', 'API'],
            ['Hello World', 'WEB'],
        ];
    }

    // kmax_category_counts

    public function test_category_counts_returns_top_categories(): void
    {
        Functions\when('get_categories')->justReturn([
            ['name' => '后端开发', 'count' => 50],
            ['name' => '前端开发', 'count' => 30],
        ]);
        $result = kmax_category_counts();
        $this->assertCount(2, $result);
        $this->assertSame('后端开发', $result[0]['name']);
    }

    // kmax_page_link_by_template

    public function test_page_link_by_template_returns_page_permalink(): void
    {
        // Set up mock posts for WP_Query.
        $GLOBALS['kmax_test_query_posts'] = array( 10 );

        Functions\when('wp_cache_get')->justReturn(false);  // Cache miss triggers query.
        Functions\when('get_permalink')->justReturn('https://example.com/articles');
        Functions\when('wp_cache_set')->justReturn(true);

        $this->assertSame('https://example.com/articles', kmax_page_link_by_template('template-articles.php'));

        unset($GLOBALS['kmax_test_query_posts']);
    }

    public function test_page_link_by_template_returns_fallback_when_no_page(): void
    {
        // Empty posts for WP_Query.
        $GLOBALS['kmax_test_query_posts'] = array();

        Functions\when('wp_cache_get')->justReturn(false);
        Functions\when('wp_cache_set')->justReturn(true);

        $this->assertSame('https://fallback.com/', kmax_page_link_by_template('missing.php', 'https://fallback.com/'));

        unset($GLOBALS['kmax_test_query_posts']);
    }

    public function test_page_link_by_template_returns_home_when_no_page_and_no_fallback(): void
    {
        // Empty posts for WP_Query.
        $GLOBALS['kmax_test_query_posts'] = array();

        Functions\when('wp_cache_get')->justReturn(false);
        Functions\when('home_url')->justReturn('https://example.com/');
        Functions\when('wp_cache_set')->justReturn(true);

        $this->assertSame('https://example.com/', kmax_page_link_by_template('missing.php'));

        unset($GLOBALS['kmax_test_query_posts']);
    }

    // kmax_primary_menu

    public function test_primary_menu_calls_wp_nav_menu(): void
    {
        $called_with = null;
        Functions\when('wp_nav_menu')->alias(function ($args) use (&$called_with) {
            $called_with = $args;
        });
        kmax_primary_menu();
        $this->assertSame('primary', $called_with['theme_location']);
        $this->assertFalse($called_with['container']);
        $this->assertSame('', $called_with['menu_class']);
    }
}
