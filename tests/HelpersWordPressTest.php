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
 * @covers kmax_render_menu
 * @covers kmax_clear_page_link_cache
 * @covers kmax_detect_technology_tone
 * @covers kmax_get_technology_keywords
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
        Functions\when('get_the_tags')->justReturn(false);
        Functions\when('get_the_title')->justReturn('通用标题');
        $this->assertSame('orange', kmax_post_category_tone(1));
    }

    public function test_post_category_tone_returns_php_tone_from_tag(): void
    {
        $tag = new \stdClass();
        $tag->name = 'PHP';
        Functions\when('get_the_category')->justReturn([]);
        Functions\when('get_the_ID')->justReturn(1);
        Functions\when('get_the_tags')->justReturn([$tag]);
        $this->assertSame('php', kmax_post_category_tone(1));
    }

    public function test_post_category_tone_returns_python_tone_from_title(): void
    {
        Functions\when('get_the_category')->justReturn([]);
        Functions\when('get_the_ID')->justReturn(1);
        Functions\when('get_the_tags')->justReturn(false);
        Functions\when('get_the_title')->justReturn('Python 入门教程');
        $this->assertSame('python', kmax_post_category_tone(1));
    }

    // kmax_thumb_word

    public function test_thumb_word_returns_cover_keyword_when_set(): void
    {
        Functions\when('get_post_meta')->justReturn('CustomWord');
        Functions\when('get_the_ID')->justReturn(1);
        $this->assertSame('CustomWord', kmax_thumb_word(1));
    }

    public function test_thumb_word_returns_tag_name_when_tag_matches_keyword(): void
    {
        $tag = new \stdClass();
        $tag->name = 'PHP';
        Functions\when('get_post_meta')->justReturn('');
        Functions\when('get_the_tags')->justReturn([$tag]);
        Functions\when('get_the_ID')->justReturn(1);
        $this->assertSame('PHP', kmax_thumb_word(1));
    }

    public function test_thumb_word_returns_first_tag_when_no_keyword_match(): void
    {
        $tag = new \stdClass();
        $tag->name = '自定义标签';
        Functions\when('get_post_meta')->justReturn('');
        Functions\when('get_the_tags')->justReturn([$tag]);
        Functions\when('get_the_ID')->justReturn(1);
        $this->assertSame('自定义标签', kmax_thumb_word(1));
    }

    /**
     * @dataProvider thumbWordProvider
     */
    public function test_thumb_word_matches_keywords_in_title(string $title, string $expected): void
    {
        Functions\when('get_post_meta')->justReturn('');
        Functions\when('get_the_tags')->justReturn(false);  // No tags.
        Functions\when('get_the_title')->justReturn($title);
        Functions\when('get_the_ID')->justReturn(1);
        Functions\when('get_the_category')->justReturn([]);  // No categories.
        $this->assertSame($expected, kmax_thumb_word(1));
    }

    public function test_thumb_word_returns_category_when_no_tags_and_no_title_match(): void
    {
        $category = new \stdClass();
        $category->name = '后端开发';
        Functions\when('get_post_meta')->justReturn('');
        Functions\when('get_the_tags')->justReturn(false);
        Functions\when('get_the_title')->justReturn('Hello World');
        Functions\when('get_the_ID')->justReturn(1);
        Functions\when('get_the_category')->justReturn([$category]);
        $this->assertSame('后端开发', kmax_thumb_word(1));
    }

    public function test_thumb_word_returns_technology_when_nothing_found(): void
    {
        Functions\when('get_post_meta')->justReturn('');
        Functions\when('get_the_tags')->justReturn(false);
        Functions\when('get_the_title')->justReturn('Hello World');
        Functions\when('get_the_ID')->justReturn(1);
        Functions\when('get_the_category')->justReturn([]);
        $this->assertSame('技术', kmax_thumb_word(1));
    }

    public function test_thumb_word_returns_empty_when_meta_is_whitespace(): void
    {
        Functions\when('get_post_meta')->justReturn('   ');
        Functions\when('get_the_tags')->justReturn(false);
        Functions\when('get_the_title')->justReturn('Some Title');
        Functions\when('get_the_ID')->justReturn(1);
        Functions\when('get_the_category')->justReturn([]);
        // Whitespace keyword is trimmed and treated as empty, falls back to title.
        $this->assertSame('技术', kmax_thumb_word(1));
    }

    public function test_thumb_word_handles_non_string_meta(): void
    {
        Functions\when('get_post_meta')->justReturn(null);
        Functions\when('get_the_tags')->justReturn(false);
        Functions\when('get_the_title')->justReturn('Some Title');
        Functions\when('get_the_ID')->justReturn(1);
        Functions\when('get_the_category')->justReturn([]);
        // Non-string meta falls back to title keywords.
        $this->assertSame('技术', kmax_thumb_word(1));
    }

    public static function thumbWordProvider(): array
    {
        return [
            ['Django 教程', 'Django'],
            ['MySQL 性能优化', 'MySQL'],
            ['Redis 缓存策略', 'Redis'],
            ['Python 入门', 'Python'],
            ['CentOS 7 部署', 'Linux'],
            ['centOS 安装指南', 'Linux'],
            ['PHP 8 新特性', 'PHP'],
            ['微信支付接入', '微信'],
            ['Hello World', '技术'],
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

    public function test_page_link_by_template_returns_cached_link(): void
    {
        // Cache hit - should return cached value without query.
        Functions\when('wp_cache_get')->justReturn('https://cached.example.com/articles');

        $this->assertSame('https://cached.example.com/articles', kmax_page_link_by_template('template-articles.php'));
    }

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

    // kmax_render_menu

    public function test_render_menu_outputs_message_when_menu_id_empty(): void
    {
        Functions\when('esc_attr')->alias('htmlspecialchars');

        $this->expectOutputString('<div class="test-class"><span class="muted">请在 外观 → 自定义 中选择菜单。</span></div>');
        kmax_render_menu(0, 'test-class');
    }

    public function test_render_menu_outputs_message_when_menu_not_found(): void
    {
        Functions\when('wp_get_nav_menus')->justReturn([]);
        Functions\when('esc_attr')->alias('htmlspecialchars');

        $this->expectOutputString('<div class="test-class"><span class="muted">所选菜单不存在，请重新选择。</span></div>');
        kmax_render_menu(999, 'test-class');
    }

    public function test_render_menu_calls_wp_nav_menu_when_menu_exists(): void
    {
        $menu = new \stdClass();
        $menu->term_id = 5;

        $called = false;
        Functions\when('wp_get_nav_menus')->justReturn([$menu]);
        Functions\when('wp_nav_menu')->alias(function ($args) use (&$called) {
            $called = true;
            echo 'Menu output';
        });
        Functions\when('esc_attr')->alias('htmlspecialchars');

        $this->expectOutputString('Menu output');
        kmax_render_menu(5, 'test-class');
        $this->assertTrue($called);
    }

    // kmax_clear_page_link_cache

    public function test_clear_page_link_cache_skips_non_page_post_type(): void
    {
        Functions\when('get_post_type')->justReturn('post');

        kmax_clear_page_link_cache(42);
        // Early return for non-page - no error means success.
        $this->assertTrue(true);
    }

    public function test_clear_page_link_cache_deletes_cache_for_page(): void
    {
        Functions\when('get_post_type')->justReturn('page');
        Functions\when('get_post_meta')->justReturn('template-articles.php');

        $cache_deleted = false;
        Functions\when('wp_cache_delete')->alias(function ($key, $group) use (&$cache_deleted) {
            $cache_deleted = true;
        });

        kmax_clear_page_link_cache(42);
        $this->assertTrue($cache_deleted);
    }

    public function test_clear_page_link_cache_skips_when_no_template(): void
    {
        Functions\when('get_post_type')->justReturn('page');
        Functions\when('get_post_meta')->justReturn('');

        $cache_deleted = false;
        Functions\when('wp_cache_delete')->alias(function () use (&$cache_deleted) {
            $cache_deleted = true;
        });

        kmax_clear_page_link_cache(42);
        // Should not call wp_cache_delete when template is empty.
        $this->assertFalse($cache_deleted);
    }
}