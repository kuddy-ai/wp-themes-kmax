<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * @covers kmax_user_system_should_bypass_admin_guard
 * @covers kmax_user_system_hide_admin_bar_for_non_admins
 * @covers kmax_user_system_login_redirect
 */
class UserSystemAuthTest extends TestCase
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

    // ---------- should_bypass_admin_guard ----------

    public function test_bypass_for_admin_user(): void
    {
        Functions\when('current_user_can')->justReturn(true);
        $this->assertTrue(kmax_user_system_should_bypass_admin_guard());
    }

    public function test_no_bypass_for_non_admin_normal_request(): void
    {
        Functions\when('current_user_can')->justReturn(false);
        $this->assertFalse(kmax_user_system_should_bypass_admin_guard());
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function test_bypass_during_ajax_request(): void
    {
        if (! defined('DOING_AJAX')) {
            define('DOING_AJAX', true);
        }
        Functions\when('current_user_can')->justReturn(false);

        $this->assertTrue(kmax_user_system_should_bypass_admin_guard());
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function test_bypass_during_rest_request(): void
    {
        if (! defined('REST_REQUEST')) {
            define('REST_REQUEST', true);
        }
        Functions\when('current_user_can')->justReturn(false);

        $this->assertTrue(kmax_user_system_should_bypass_admin_guard());
    }

    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function test_bypass_during_cron(): void
    {
        if (! defined('DOING_CRON')) {
            define('DOING_CRON', true);
        }
        Functions\when('current_user_can')->justReturn(false);

        $this->assertTrue(kmax_user_system_should_bypass_admin_guard());
    }

    // ---------- hide_admin_bar_for_non_admins ----------

    public function test_hides_admin_bar_when_not_admin(): void
    {
        Functions\when('current_user_can')->justReturn(false);

        $captured = null;
        Functions\when('show_admin_bar')->alias(function ($show) use (&$captured) {
            $captured = $show;
        });

        kmax_user_system_hide_admin_bar_for_non_admins();
        $this->assertFalse($captured);
    }

    public function test_does_not_touch_admin_bar_for_admin(): void
    {
        Functions\when('current_user_can')->justReturn(true);

        $called = false;
        Functions\when('show_admin_bar')->alias(function () use (&$called) {
            $called = true;
        });

        kmax_user_system_hide_admin_bar_for_non_admins();
        $this->assertFalse($called, 'show_admin_bar should not be called for admins');
    }

    // ---------- login_redirect ----------

    public function test_login_redirect_keeps_default_for_admin_user(): void
    {
        Functions\when('current_user_can')->justReturn(true);
        Functions\when('user_can')->justReturn(true);

        $user     = new WP_User();
        $user->ID = 1;

        $result = kmax_user_system_login_redirect('/wp-admin/', '', $user);
        $this->assertSame('/wp-admin/', $result);
    }

    public function test_login_redirect_sends_subscriber_to_user_center(): void
    {
        Functions\when('current_user_can')->justReturn(false);
        Functions\when('user_can')->justReturn(false);
        Functions\when('apply_filters')->alias(fn($hook, $value) => $value);
        Functions\when('wp_cache_get')->justReturn('https://example.com/user-center/');
        Functions\when('wp_cache_set')->justReturn(true);

        $user     = new WP_User();
        $user->ID = 42;

        $result = kmax_user_system_login_redirect('/wp-admin/', '', $user);
        $this->assertSame('https://example.com/user-center/', $result);
    }

    public function test_login_redirect_preserves_non_admin_requested_redirect(): void
    {
        Functions\when('current_user_can')->justReturn(false);
        Functions\when('user_can')->justReturn(false);

        $user     = new WP_User();
        $user->ID = 7;

        $result = kmax_user_system_login_redirect(
            '/wp-admin/',
            '/my-articles/',
            $user
        );
        $this->assertSame('/my-articles/', $result);
    }

    public function test_login_redirect_drops_wp_admin_target_for_subscribers(): void
    {
        Functions\when('current_user_can')->justReturn(false);
        Functions\when('user_can')->justReturn(false);
        Functions\when('apply_filters')->alias(fn($hook, $value) => $value);
        Functions\when('wp_cache_get')->justReturn('https://example.com/user-center/');
        Functions\when('wp_cache_set')->justReturn(true);

        $user     = new WP_User();
        $user->ID = 7;

        $result = kmax_user_system_login_redirect(
            '/wp-admin/',
            '/wp-admin/edit.php?post_type=page',
            $user
        );
        $this->assertSame('https://example.com/user-center/', $result);
    }

    public function test_login_redirect_returns_original_on_error(): void
    {
        // When $user is WP_Error (login failed), redirect must not be modified.
        $error = new WP_Error('invalid', 'nope');

        $result = kmax_user_system_login_redirect('/original/', '', $error);
        $this->assertSame('/original/', $result);
    }
}
