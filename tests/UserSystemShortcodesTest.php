<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * @covers kmax_user_system_render_login
 * @covers kmax_user_system_render_register
 * @covers kmax_user_system_render_center
 * @covers kmax_user_system_render_profile
 * @covers kmax_user_system_render_password
 * @covers kmax_user_system_render_nav
 */
class UserSystemShortcodesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        \Brain\Monkey\setUp();
        $_GET = [];

        // Stub shared wordpress helpers so shortcodes render freely.
        Functions\when('admin_url')->justReturn('https://example.com/wp-admin/admin-post.php');
        Functions\when('apply_filters')->alias(fn($hook, $value) => $value);
        Functions\when('esc_attr')->alias(fn($v) => htmlspecialchars((string) $v, ENT_QUOTES));
        Functions\when('esc_attr__')->alias(fn($v, $domain = 'default') => htmlspecialchars((string) $v, ENT_QUOTES));
        Functions\when('esc_attr_e')->alias(function ($v) { echo htmlspecialchars((string) $v, ENT_QUOTES); });
        Functions\when('esc_html')->alias(fn($v) => htmlspecialchars((string) $v));
        Functions\when('esc_html__')->alias(fn($v, $domain = 'default') => htmlspecialchars((string) $v));
        Functions\when('esc_html_e')->alias(function ($v) { echo htmlspecialchars((string) $v); });
        Functions\when('esc_textarea')->alias(fn($v) => htmlspecialchars((string) $v));
        Functions\when('esc_url')->alias(fn($v) => (string) $v);
        Functions\when('wp_cache_get')->justReturn(false);
        Functions\when('wp_cache_set')->justReturn(true);
        Functions\when('get_page_by_path')->justReturn(null);
        Functions\when('get_posts')->justReturn([]);
        Functions\when('home_url')->justReturn('https://example.com/');
        Functions\when('add_query_arg')->alias(function ($arg_or_array, $url = null) {
            $base = $url ?? '';
            $args = is_array($arg_or_array) ? $arg_or_array : [$arg_or_array => ''];
            $joined = http_build_query($args);
            $separator = false === strpos($base, '?') ? '?' : '&';
            return $base . $separator . $joined;
        });
        Functions\when('wp_nonce_field')->alias(function ($action = -1, $name = '_wpnonce') {
            echo '<input type="hidden" name="' . htmlspecialchars((string) $name, ENT_QUOTES) . '" value="test" />';
        });
        Functions\when('wp_logout_url')->alias(fn($redirect = '') => 'https://example.com/logout?nonce=x');
    }

    protected function tearDown(): void
    {
        \Brain\Monkey\tearDown();
        unset($GLOBALS['kmax_user_system_active']);
        $_GET = [];
        parent::tearDown();
    }

    // ---------- login form ----------

    public function test_login_shortcode_shows_form_for_guests(): void
    {
        Functions\when('is_user_logged_in')->justReturn(false);

        $html = kmax_user_system_render_login();

        $this->assertStringContainsString('name="action" value="kmax_login"', $html);
        $this->assertStringContainsString('name="_kmax_login_nonce"', $html);
        $this->assertStringContainsString('name="kmax_login"', $html);
        $this->assertStringContainsString('name="kmax_password"', $html);
        $this->assertStringContainsString('name="kmax_remember"', $html);
        $this->assertStringContainsString('立即注册', $html);
    }

    public function test_login_shortcode_shows_logged_in_notice(): void
    {
        Functions\when('is_user_logged_in')->justReturn(true);

        $html = kmax_user_system_render_login();

        $this->assertStringNotContainsString('name="kmax_password"', $html);
        $this->assertStringContainsString('进入用户中心', $html);
    }

    // ---------- register form ----------

    public function test_register_shortcode_shows_form_for_guests(): void
    {
        Functions\when('is_user_logged_in')->justReturn(false);

        $html = kmax_user_system_render_register();

        $this->assertStringContainsString('name="action" value="kmax_register"', $html);
        $this->assertStringContainsString('name="_kmax_register_nonce"', $html);
        $this->assertStringContainsString('name="kmax_username"', $html);
        $this->assertStringContainsString('name="kmax_email"', $html);
        $this->assertStringContainsString('name="kmax_password"', $html);
        $this->assertStringContainsString('name="kmax_password_confirm"', $html);
    }

    public function test_register_shortcode_blocks_already_logged_users(): void
    {
        Functions\when('is_user_logged_in')->justReturn(true);

        $html = kmax_user_system_render_register();
        $this->assertStringNotContainsString('name="kmax_username"', $html);
    }

    // ---------- user center ----------

    public function test_center_requires_login(): void
    {
        Functions\when('is_user_logged_in')->justReturn(false);

        $html = kmax_user_system_render_center();
        $this->assertStringContainsString('请先登录', $html);
    }

    public function test_center_displays_user_info_and_subscriber_label(): void
    {
        Functions\when('is_user_logged_in')->justReturn(true);
        Functions\when('get_option')->justReturn('Y-m-d');
        Functions\when('mysql2date')->alias(function ($format, $date) {
            return substr($date, 0, 10);
        });

        $user                 = new WP_User();
        $user->ID             = 5;
        $user->user_login     = 'bob';
        $user->display_name   = 'Bobby';
        $user->user_email     = 'bob@example.com';
        $user->user_registered = '2024-05-01 10:00:00';
        $user->roles          = ['subscriber'];
        Functions\when('wp_get_current_user')->justReturn($user);

        $html = kmax_user_system_render_center();

        $this->assertStringContainsString('bob', $html);
        $this->assertStringContainsString('Bobby', $html);
        $this->assertStringContainsString('bob@example.com', $html);
        $this->assertStringContainsString('2024-05-01', $html);
        $this->assertStringContainsString('普通用户', $html);
    }

    // ---------- profile ----------

    public function test_profile_form_has_all_whitelisted_fields(): void
    {
        Functions\when('is_user_logged_in')->justReturn(true);
        Functions\when('get_user_meta')->alias(function ($id, $key) {
            $meta = ['first_name' => 'F', 'last_name' => 'L', 'description' => 'Bio'];
            return $meta[$key] ?? '';
        });

        $user              = new WP_User();
        $user->ID          = 5;
        $user->display_name = 'Me';
        $user->user_email  = 'me@example.com';
        Functions\when('wp_get_current_user')->justReturn($user);

        $html = kmax_user_system_render_profile();

        $this->assertStringContainsString('name="action" value="kmax_profile_update"', $html);
        $this->assertStringContainsString('name="kmax_display_name"', $html);
        $this->assertStringContainsString('name="kmax_first_name"', $html);
        $this->assertStringContainsString('name="kmax_last_name"', $html);
        $this->assertStringContainsString('name="kmax_email"', $html);
        $this->assertStringContainsString('name="kmax_description"', $html);

        // MUST NOT expose user_login or role modification.
        $this->assertStringNotContainsString('name="user_login"', $html);
        $this->assertStringNotContainsString('name="kmax_role"', $html);
        $this->assertStringNotContainsString('name="role"', $html);
    }

    public function test_profile_requires_login_for_display(): void
    {
        Functions\when('is_user_logged_in')->justReturn(false);

        $html = kmax_user_system_render_profile();
        $this->assertStringContainsString('请先登录', $html);
    }

    // ---------- password ----------

    public function test_password_form_has_three_fields(): void
    {
        Functions\when('is_user_logged_in')->justReturn(true);

        $html = kmax_user_system_render_password();

        $this->assertStringContainsString('name="action" value="kmax_password_change"', $html);
        $this->assertStringContainsString('name="kmax_current_password"', $html);
        $this->assertStringContainsString('name="kmax_new_password"', $html);
        $this->assertStringContainsString('name="kmax_new_password_confirm"', $html);
    }

    public function test_password_form_requires_login(): void
    {
        Functions\when('is_user_logged_in')->justReturn(false);

        $html = kmax_user_system_render_password();
        $this->assertStringContainsString('请先登录', $html);
    }

    // ---------- nav ----------

    public function test_nav_marks_active_item_and_includes_logout(): void
    {
        $html = kmax_user_system_render_nav('profile');

        $this->assertStringContainsString('is-active', $html);
        $this->assertStringContainsString('修改资料', $html);
        $this->assertStringContainsString('修改密码', $html);
        $this->assertStringContainsString('退出登录', $html);
        $this->assertStringContainsString('https://example.com/logout', $html);
    }
}
