<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * @covers kmax_user_system_default_slugs
 * @covers kmax_user_system_is_admin
 * @covers kmax_user_system_role_label
 * @covers kmax_user_system_notice_map
 * @covers kmax_user_system_get_notice
 * @covers kmax_user_system_render_notice
 */
class UserSystemHelpersTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        \Brain\Monkey\setUp();
        $_GET = [];

        // WP helpers used by render_notice & role_label-related code paths.
        Functions\when('wp_unslash')->alias(fn($v) => $v);
        Functions\when('esc_attr')->alias(fn($v) => htmlspecialchars((string) $v, ENT_QUOTES));
        Functions\when('esc_html')->alias(fn($v) => htmlspecialchars((string) $v));
    }

    protected function tearDown(): void
    {
        \Brain\Monkey\tearDown();
        $_GET = [];
        parent::tearDown();
    }

    // ---------- default_slugs ----------

    public function test_default_slugs_returns_all_five_shortcodes(): void
    {
        $slugs = kmax_user_system_default_slugs();

        $expected = ['kmax_user_login', 'kmax_user_register', 'kmax_user_center', 'kmax_user_profile', 'kmax_user_password'];
        foreach ($expected as $code) {
            $this->assertArrayHasKey($code, $slugs, "Missing slug for $code");
            $this->assertNotEmpty($slugs[$code]);
        }
    }

    // ---------- is_admin ----------

    public function test_is_admin_uses_current_user_can_for_self(): void
    {
        Functions\when('current_user_can')->alias(function ($cap) {
            return 'manage_options' === $cap;
        });

        $this->assertTrue(kmax_user_system_is_admin());
    }

    public function test_is_admin_uses_user_can_for_specific_user(): void
    {
        Functions\when('current_user_can')->justReturn(false);
        Functions\when('user_can')->alias(function ($user_id, $cap) {
            return 42 === $user_id && 'manage_options' === $cap;
        });

        $this->assertTrue(kmax_user_system_is_admin(42));
        $this->assertFalse(kmax_user_system_is_admin(7));
    }

    // ---------- role_label ----------

    public function test_role_label_maps_subscriber_to_chinese(): void
    {
        $this->assertSame('普通用户', kmax_user_system_role_label('subscriber'));
        $this->assertSame('管理员', kmax_user_system_role_label('administrator'));
        $this->assertSame('作者', kmax_user_system_role_label('author'));
    }

    public function test_role_label_falls_back_for_unknown_role(): void
    {
        Functions\when('translate_user_role')->alias(fn($role) => $role);
        $this->assertSame('Custom_role', kmax_user_system_role_label('custom_role'));
    }

    // ---------- notice_map ----------

    public function test_notice_map_has_all_declared_codes(): void
    {
        Functions\when('apply_filters')->alias(fn($hook, $value) => $value);

        $map = kmax_user_system_notice_map();

        $required = [
            'invalid_nonce',
            'register_success', 'register_bad_email', 'register_pass_mismatch',
            'register_user_exists', 'register_email_exists',
            'login_empty_field', 'login_failed', 'logout_success',
            'profile_saved', 'profile_email_taken',
            'password_changed', 'password_wrong_current',
        ];
        foreach ($required as $code) {
            $this->assertArrayHasKey($code, $map, "Missing notice: $code");
            $this->assertArrayHasKey('type', $map[$code]);
            $this->assertArrayHasKey('message', $map[$code]);
            $this->assertContains($map[$code]['type'], ['success', 'error', 'info']);
        }
    }

    public function test_notice_map_is_filterable(): void
    {
        Functions\when('apply_filters')->alias(function ($hook, $value) {
            if ('kmax_user_system_notices' === $hook) {
                $value['custom_code'] = ['type' => 'info', 'message' => '自定义消息'];
            }
            return $value;
        });

        $map = kmax_user_system_notice_map();
        $this->assertArrayHasKey('custom_code', $map);
        $this->assertSame('自定义消息', $map['custom_code']['message']);
    }

    // ---------- get_notice ----------

    public function test_get_notice_returns_entry_for_known_code(): void
    {
        Functions\when('apply_filters')->alias(fn($hook, $value) => $value);

        $notice = kmax_user_system_get_notice('login_failed');
        $this->assertNotNull($notice);
        $this->assertSame('error', $notice['type']);
        $this->assertStringContainsString('账号或密码', $notice['message']);
    }

    public function test_get_notice_returns_null_for_unknown_code(): void
    {
        Functions\when('apply_filters')->alias(fn($hook, $value) => $value);

        $this->assertNull(kmax_user_system_get_notice('definitely_not_a_real_code'));
    }

    // ---------- render_notice ----------

    public function test_render_notice_returns_empty_when_no_query_arg(): void
    {
        $this->assertSame('', kmax_user_system_render_notice());
    }

    public function test_render_notice_outputs_html_for_known_code(): void
    {
        Functions\when('apply_filters')->alias(fn($hook, $value) => $value);
        $_GET['kmax_notice'] = 'register_success';

        $html = kmax_user_system_render_notice();

        $this->assertStringContainsString('kmax-us-notice', $html);
        $this->assertStringContainsString('kmax-us-notice--success', $html);
        $this->assertStringContainsString('注册成功', $html);
    }

    public function test_render_notice_returns_empty_for_unknown_code(): void
    {
        Functions\when('apply_filters')->alias(fn($hook, $value) => $value);
        $_GET['kmax_notice'] = 'garbage';

        $this->assertSame('', kmax_user_system_render_notice());
    }

    public function test_render_notice_sanitizes_notice_code(): void
    {
        // Injection attempt: notice code with HTML should be stripped by sanitize_key,
        // then fall through notice_map lookup and return empty.
        Functions\when('apply_filters')->alias(fn($hook, $value) => $value);
        $_GET['kmax_notice'] = '<script>alert(1)</script>';

        $html = kmax_user_system_render_notice();
        $this->assertSame('', $html);
    }
}
