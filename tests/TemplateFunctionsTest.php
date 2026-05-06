<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * @covers kmax_estimate_reading_minutes
 * @covers kmax_get_char_count
 * @covers kmax_add_heading_ids
 * @covers kmax_get_random_post_url
 * @covers kmax_get_site_uptime_days
 * @covers kmax_safe_term_count
 * @covers kmax_password_form
 */
class TemplateFunctionsTest extends TestCase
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

    // kmax_estimate_reading_minutes

    public function test_estimate_reading_minutes_returns_1_for_empty_content(): void
    {
        $this->assertSame(1, kmax_estimate_reading_minutes(''));
    }

    public function test_estimate_reading_minutes_returns_1_for_short_content(): void
    {
        $this->assertSame(1, kmax_estimate_reading_minutes('短文本'));
    }

    public function test_estimate_reading_minutes_calculates_correctly(): void
    {
        // 500 字 = 1 分钟
        $content = str_repeat('x', 500);
        $this->assertSame(1, kmax_estimate_reading_minutes($content));

        // 501 字 = 2 分钟（向上取整）
        $content = str_repeat('x', 501);
        $this->assertSame(2, kmax_estimate_reading_minutes($content));

        // 1000 字 = 2 分钟
        $content = str_repeat('x', 1000);
        $this->assertSame(2, kmax_estimate_reading_minutes($content));
    }

    public function test_estimate_reading_minutes_handles_mb_strlen(): void
    {
        // 多字节字符测试
        $content = str_repeat('中', 500); // 500 个中文字符
        $this->assertSame(1, kmax_estimate_reading_minutes($content));
    }

    // kmax_get_char_count

    public function test_get_char_count_returns_zero_for_empty_content(): void
    {
        $this->assertSame(0, kmax_get_char_count(''));
    }

    public function test_get_char_count_counts_ascii_correctly(): void
    {
        $this->assertSame(5, kmax_get_char_count('hello'));
    }

    public function test_get_char_count_counts_multibyte_correctly(): void
    {
        // 4 个中文字符（使用 mb_strlen）
        $this->assertSame(4, kmax_get_char_count('中文测试'));
    }

    // kmax_add_heading_ids

    public function test_add_heading_ids_adds_id_to_h2(): void
    {
        Functions\when('sanitize_title')->alias(function ($text) {
            return strtolower(preg_replace('/\s+/', '-', trim($text)));
        });
        Functions\when('wp_strip_all_tags')->alias('strip_tags');
        Functions\when('esc_attr')->alias(function ($text) {
            return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        });

        $content = '<h2>Test Title</h2>';
        $result = kmax_add_heading_ids($content);
        $this->assertSame('<h2 id="test-title">Test Title</h2>', $result);
    }

    public function test_add_heading_ids_adds_id_to_h3(): void
    {
        Functions\when('sanitize_title')->alias(function ($text) {
            return strtolower(preg_replace('/\s+/', '-', trim($text)));
        });
        Functions\when('wp_strip_all_tags')->alias('strip_tags');
        Functions\when('esc_attr')->alias(function ($text) {
            return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        });

        $content = '<h3>Sub Title</h3>';
        $result = kmax_add_heading_ids($content);
        $this->assertSame('<h3 id="sub-title">Sub Title</h3>', $result);
    }

    public function test_add_heading_ids_preserves_existing_id(): void
    {
        $content = '<h2 id="custom-id">Title</h2>';
        $result = kmax_add_heading_ids($content);
        $this->assertSame($content, $result);
    }

    public function test_add_heading_ids_handles_multiple_headings(): void
    {
        Functions\when('sanitize_title')->alias(function ($text) {
            return strtolower(preg_replace('/\s+/', '-', trim($text)));
        });
        Functions\when('wp_strip_all_tags')->alias('strip_tags');
        Functions\when('esc_attr')->alias(function ($text) {
            return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        });

        $content = '<h2>First</h2><h3>Second</h3>';
        $result = kmax_add_heading_ids($content);
        $this->assertSame('<h2 id="first">First</h2><h3 id="second">Second</h3>', $result);
    }

    public function test_add_heading_ids_preserves_other_attributes(): void
    {
        Functions\when('sanitize_title')->alias(function ($text) {
            return strtolower($text);
        });
        Functions\when('wp_strip_all_tags')->alias('strip_tags');
        Functions\when('esc_attr')->alias(function ($text) {
            return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        });

        $content = '<h2 class="title">Test</h2>';
        $result = kmax_add_heading_ids($content);
        $this->assertSame('<h2 class="title" id="test">Test</h2>', $result);
    }

    public function test_add_heading_ids_handles_special_chars(): void
    {
        Functions\when('sanitize_title')->alias(function ($text) {
            return strtolower(preg_replace('/[^a-z0-9-]+/', '-', $text));
        });
        Functions\when('wp_strip_all_tags')->alias('strip_tags');
        Functions\when('esc_attr')->alias(function ($text) {
            return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        });

        $content = '<h2>Test & Demo</h2>';
        $result = kmax_add_heading_ids($content);
        $this->assertStringContainsString('id=', $result);
    }

    public function test_add_heading_ids_does_not_modify_non_headings(): void
    {
        $content = '<p>Paragraph</p><div>Div</div>';
        $result = kmax_add_heading_ids($content);
        $this->assertSame($content, $result);
    }

    // kmax_get_random_post_url

    public function test_get_random_post_url_returns_url_with_params(): void
    {
        Functions\when('wp_create_nonce')->justReturn('abc123');
        Functions\when('home_url')->justReturn('https://example.com');
        Functions\when('add_query_arg')->alias(function ($args, $url) {
            return $url . '?kmax_random=1&_wpnonce=abc123';
        });
        Functions\when('esc_url')->alias(function ($url) {
            return $url;
        });

        $url = kmax_get_random_post_url();
        $this->assertStringContainsString('kmax_random=1', $url);
        $this->assertStringContainsString('_wpnonce', $url);
    }

    // kmax_get_site_uptime_days

    public function test_get_site_uptime_days_returns_number_when_posts_exist(): void
    {
        Functions\when('wp_cache_get')->justReturn('2025-01-01 00:00:00');
        $result = kmax_get_site_uptime_days();
        $this->assertMatchesRegularExpression('/^\d+$/', $result);
    }

    public function test_get_site_uptime_days_returns_unknown_when_no_posts(): void
    {
        Functions\when('wp_cache_get')->justReturn(false);
        Functions\when('get_posts')->justReturn([]);
        Functions\when('wp_cache_set')->justReturn(true);

        $result = kmax_get_site_uptime_days();
        $this->assertSame('???', $result);
    }

    public function test_get_site_uptime_days_caches_result(): void
    {
        $cached = '2025-01-01 00:00:00';
        Functions\when('wp_cache_get')->justReturn($cached);

        $result = kmax_get_site_uptime_days();
        $this->assertMatchesRegularExpression('/^\d+$/', $result);
    }

    // kmax_safe_term_count

    public function test_safe_term_count_returns_int_on_success(): void
    {
        Functions\when('wp_count_terms')->justReturn(42);
        Functions\when('is_wp_error')->justReturn(false);

        $this->assertSame(42, kmax_safe_term_count('category'));
    }

    public function test_safe_term_count_returns_zero_on_error(): void
    {
        $error = new WP_Error('test', 'Test error');
        Functions\when('wp_count_terms')->justReturn($error);
        Functions\when('is_wp_error')->justReturn(true);

        $this->assertSame(0, kmax_safe_term_count('category'));
    }

    // kmax_password_form

    private function setupPasswordFormMocks(): void
    {
        Functions\when('get_the_ID')->justReturn(123);
        Functions\when('site_url')->justReturn('https://example.com/wp-login.php?action=postpass');
        Functions\when('esc_url')->alias(function ($url) { return $url; });
        Functions\when('esc_html__')->alias(function ($text, $domain = 'default') { return $text; });
        Functions\when('esc_attr')->alias(function ($text) { return $text; });
        Functions\when('esc_attr__')->alias(function ($text, $domain = 'default') { return $text; });
    }

    public function test_password_form_outputs_form_element(): void
    {
        $this->setupPasswordFormMocks();

        $output = kmax_password_form();
        $this->assertStringContainsString('<form', $output);
        $this->assertStringContainsString('post-password-form', $output);
    }

    public function test_password_form_contains_password_input(): void
    {
        $this->setupPasswordFormMocks();

        $output = kmax_password_form();
        $this->assertStringContainsString('type="password"', $output);
        $this->assertStringContainsString('name="post_password"', $output);
    }

    public function test_password_form_contains_iconify_icon(): void
    {
        $this->setupPasswordFormMocks();

        $output = kmax_password_form();
        $this->assertStringContainsString('iconify', $output);
        $this->assertStringContainsString('solar:lock-keyhole-linear', $output);
    }

    public function test_password_form_contains_submit_button(): void
    {
        $this->setupPasswordFormMocks();

        $output = kmax_password_form();
        $this->assertStringContainsString('button', $output);
        $this->assertStringContainsString('type="submit"', $output);
    }
}