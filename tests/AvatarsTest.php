<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * Tests for avatars module functions.
 *
 * Note: Functions that call other project functions (like kmax_avatar_initial_from_name
 * calling kmax_get_brand_name) cannot be fully tested because Brain\Monkey cannot
 * mock functions that are already defined in the project source files.
 *
 * @covers kmax_avatar_initial_from_name
 * @covers kmax_avatar_name_from_source
 * @covers kmax_default_avatar_markup
 * @covers kmax_filter_default_avatar
 */
class AvatarsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        \Brain\Monkey\setUp();

        // Stub WordPress functions used by avatar functions.
        Functions\when('wp_strip_all_tags')->alias('strip_tags');
        Functions\when('get_bloginfo')->justReturn('TestSite');
        Functions\when('esc_attr')->alias(function ($text) {
            return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
        });
        Functions\when('esc_html')->alias(function ($text) {
            return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
        });
        Functions\when('get_user_by')->justReturn(false);
        Functions\when('is_email')->alias(function ($email) {
            return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
        });
    }

    protected function tearDown(): void
    {
        \Brain\Monkey\tearDown();
        parent::tearDown();
    }

    // kmax_avatar_initial_from_name

    public function test_avatar_initial_from_name_returns_first_character_uppercase(): void
    {
        $this->assertSame('K', kmax_avatar_initial_from_name('kuddy'));
        $this->assertSame('J', kmax_avatar_initial_from_name('John'));
    }

    public function test_avatar_initial_from_name_handles_multibyte_characters(): void
    {
        // Chinese characters should work with mb_substr/mb_strtoupper.
        $this->assertSame('张', kmax_avatar_initial_from_name('张三'));
        $this->assertSame('李', kmax_avatar_initial_from_name('李四'));
    }

    public function test_avatar_initial_from_name_trims_whitespace(): void
    {
        $this->assertSame('J', kmax_avatar_initial_from_name('  John  '));
    }

    public function test_avatar_initial_from_name_returns_uppercase(): void
    {
        // Test that the function always returns uppercase.
        $this->assertSame('A', kmax_avatar_initial_from_name('abc'));
        $this->assertSame('Z', kmax_avatar_initial_from_name('zoo'));
    }

    // kmax_avatar_name_from_source

    public function test_avatar_name_from_wp_comment_object(): void
    {
        // Use the WP_Comment stub from bootstrap.php.
        $comment = new \WP_Comment();
        $comment->comment_author = 'Visitor Name';

        $this->assertSame('Visitor Name', kmax_avatar_name_from_source($comment, 'fallback'));
    }

    public function test_avatar_name_from_wp_user_object(): void
    {
        // Use the WP_User stub from bootstrap.php.
        $user = new \WP_User();
        $user->display_name = 'Admin User';

        $this->assertSame('Admin User', kmax_avatar_name_from_source($user, 'fallback'));
    }

    public function test_avatar_name_from_numeric_user_id_returns_fallback_when_no_user(): void
    {
        Functions\when('get_user_by')->justReturn(false);

        $this->assertSame('fallback', kmax_avatar_name_from_source(42, 'fallback'));
    }

    public function test_avatar_name_from_numeric_user_id_finds_wp_user(): void
    {
        $user = new \WP_User();
        $user->display_name = 'Test User';

        Functions\when('get_user_by')->justReturn($user);

        $this->assertSame('Test User', kmax_avatar_name_from_source(42, 'fallback'));
    }

    public function test_avatar_name_returns_alt_for_non_email_string(): void
    {
        Functions\when('is_email')->justReturn(false);
        Functions\when('get_user_by')->justReturn(false);

        $this->assertSame('Fallback Name', kmax_avatar_name_from_source('unknown string', 'Fallback Name'));
    }

    public function test_avatar_name_from_valid_email_no_user_returns_prefix(): void
    {
        // For a valid email with no matching user, the function extracts the email prefix.
        Functions\when('get_user_by')->justReturn(false);

        // 'testuser@example.com' → strstr returns 'testuser' before '@'.
        $result = kmax_avatar_name_from_source('testuser@example.com', 'fallback');
        $this->assertSame('testuser', $result);
    }

    // kmax_default_avatar_markup

    public function test_avatar_markup_generates_correct_html_structure(): void
    {
        Functions\when('get_bloginfo')->justReturn('Test Site');

        $html = kmax_default_avatar_markup(96, 'Test Name');

        $this->assertStringContainsString('class="avatar kmax-default-avatar"', $html);
        $this->assertStringContainsString('role="img"', $html);
        $this->assertStringContainsString('aria-label="Test Name"', $html);
    }

    public function test_avatar_markup_calculates_font_size_proportionally(): void
    {
        Functions\when('get_bloginfo')->justReturn('Site');

        // Font size = floor(size * 0.48), minimum 14.
        // 96 * 0.48 = 46.
        $html = kmax_default_avatar_markup(96);
        $this->assertStringContainsString('font-size:46px', $html);

        // 24 * 0.48 = 11.52 → floor = 11, but min is 14.
        $html = kmax_default_avatar_markup(24);
        $this->assertStringContainsString('font-size:14px', $html);
    }

    public function test_avatar_markup_enforces_minimum_size(): void
    {
        Functions\when('get_bloginfo')->justReturn('Site');

        // Minimum size is 24px.
        $html = kmax_default_avatar_markup(10);
        $this->assertStringContainsString('width:24px', $html);
        $this->assertStringContainsString('height:24px', $html);
    }

    public function test_avatar_markup_uses_bloginfo_when_name_empty(): void
    {
        Functions\when('get_bloginfo')->justReturn('My Blog Site');

        $html = kmax_default_avatar_markup(48, '');

        $this->assertStringContainsString('aria-label="My Blog Site"', $html);
    }

    public function test_avatar_markup_contains_initial(): void
    {
        Functions\when('get_bloginfo')->justReturn('Site');

        $html = kmax_default_avatar_markup(48, 'John');
        $this->assertStringContainsString('>J<', $html);
    }

    // kmax_filter_default_avatar

    public function test_filter_default_avatar_returns_original_when_found_avatar(): void
    {
        // When $args['found_avatar'] is true and not a WP_Comment, return original avatar.
        $args = ['found_avatar' => true];

        $result = kmax_filter_default_avatar('<img src="avatar.jpg">', 42, 96, '', 'alt text', $args);

        $this->assertSame('<img src="avatar.jpg">', $result);
    }

    public function test_filter_default_avatar_generates_markup_for_comment(): void
    {
        // WP_Comment objects always get default avatar markup, regardless of found_avatar.
        Functions\when('get_bloginfo')->justReturn('Site');

        $comment = new \WP_Comment();
        $comment->comment_author = 'Commenter';

        $args = ['found_avatar' => true];

        $result = kmax_filter_default_avatar('<img src="avatar.jpg">', $comment, 96, '', 'fallback', $args);

        // Should return custom markup, not the original.
        $this->assertStringContainsString('kmax-default-avatar', $result);
        $this->assertStringContainsString('Commenter', $result);
    }

    public function test_filter_default_avatar_generates_markup_when_not_found(): void
    {
        // When found_avatar is false/empty, generate default avatar.
        Functions\when('get_bloginfo')->justReturn('Site');

        $args = ['found_avatar' => false];

        $result = kmax_filter_default_avatar('<img src="gravatar.jpg">', 42, 96, '', 'Alt Name', $args);

        $this->assertStringContainsString('kmax-default-avatar', $result);
        $this->assertStringContainsString('aria-label="Alt Name"', $result);
    }

    public function test_filter_default_avatar_uses_size_parameter(): void
    {
        Functions\when('get_bloginfo')->justReturn('Site');

        $args = [];

        $result = kmax_filter_default_avatar('', 42, 48, '', 'Test', $args);

        $this->assertStringContainsString('width:48px', $result);
        $this->assertStringContainsString('height:48px', $result);
    }
}
