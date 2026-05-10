<?php

declare(strict_types=1);

use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

/**
 * Tests for the form handlers in src/inc/user-system/handlers.php.
 *
 * Strategy: each handler ends with a call to `kmax_user_system_redirect()`
 * which itself calls `exit`. We replace that helper with a function that
 * throws an exception carrying the notice code, so we can assert the
 * redirect target without actually terminating the test.
 *
 * @covers kmax_user_system_handle_register
 * @covers kmax_user_system_handle_login
 * @covers kmax_user_system_handle_profile_update
 * @covers kmax_user_system_handle_password_change
 * @covers kmax_user_system_form_return_url
 * @covers kmax_user_system_post_text
 * @covers kmax_user_system_post_password
 */
class UserSystemHandlersTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        \Brain\Monkey\setUp();
        $_POST = [];

        // add_query_arg is called by kmax_user_system_redirect to append
        // the ?kmax_notice=xxx query; stub it globally so all handlers work.
        Functions\when('add_query_arg')->alias(function ($arg_or_array, $url = null) {
            $base = $url ?? '';
            $args = is_array($arg_or_array) ? $arg_or_array : [$arg_or_array => ''];
            $separator = false === strpos($base, '?') ? '?' : '&';
            return $base . $separator . http_build_query($args);
        });
        Functions\when('wp_unslash')->alias(fn($v) => $v);
        Functions\when('sanitize_text_field')->alias(fn($v) => trim((string) $v));
        Functions\when('sanitize_email')->alias(fn($v) => (string) $v);
        Functions\when('sanitize_textarea_field')->alias(fn($v) => (string) $v);
        Functions\when('esc_url_raw')->alias(fn($v) => (string) $v);
    }

    protected function tearDown(): void
    {
        \Brain\Monkey\tearDown();
        $_POST = [];
        parent::tearDown();
    }

    /**
     * Stub wp_safe_redirect + url resolver so handlers unwind instead of exit.
     *
     * kmax_user_system_redirect() calls wp_safe_redirect then exit. We can't
     * patch our own function (Patchwork redefines WP core stubs only), so we
     * throw from wp_safe_redirect; the exception message carries the final
     * URL including the ?kmax_notice=xxx query the handler appended.
     */
    private function stubRedirectHelperThrows(): void
    {
        Functions\when('wp_safe_redirect')->alias(function ($url) {
            throw new RuntimeException('redirect:' . $url);
        });
    }

    /**
     * Stub the URL resolver inputs so kmax_user_system_get_page_url returns a
     * predictable URL for each shortcode. We cannot patch our own function
     * (Patchwork only allows redefining yet-undefined user functions), so we
     * drive it by stubbing the WP helpers it consults.
     */
    private function stubUrlResolver(): void
    {
        Functions\when('apply_filters')->alias(fn($hook, $value) => $value);
        Functions\when('wp_cache_get')->alias(function ($key) {
            // First call for each shortcode returns from our static map.
            static $map = null;
            if (null === $map) {
                $map = [
                    'kmax_user_system_url_kmax_user_login'    => 'https://example.com/login/',
                    'kmax_user_system_url_kmax_user_register' => 'https://example.com/register/',
                    'kmax_user_system_url_kmax_user_center'   => 'https://example.com/user-center/',
                    'kmax_user_system_url_kmax_user_profile'  => 'https://example.com/user-profile/',
                    'kmax_user_system_url_kmax_user_password' => 'https://example.com/change-password/',
                ];
            }
            return $map[$key] ?? false;
        });
        Functions\when('wp_cache_set')->justReturn(true);
    }

    /**
     * Assert that the handler redirects with an expected notice code in the URL.
     */
    private function assertHandlerNotice(callable $handler, string $expected_code): void
    {
        try {
            $handler();
            $this->fail('Handler should have redirected (thrown)');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString(
                'kmax_notice=' . $expected_code,
                $e->getMessage(),
                'Expected notice code ' . $expected_code . ' in redirect URL, got: ' . $e->getMessage()
            );
        }
    }

    // =======================================================================
    // Register
    // =======================================================================

    public function test_register_rejects_missing_nonce(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('wp_verify_nonce')->justReturn(false);
        Functions\when('home_url')->justReturn('https://example.com/');

        $this->assertHandlerNotice('kmax_user_system_handle_register', 'invalid_nonce');
    }

    public function test_register_rejects_empty_fields(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('home_url')->justReturn('https://example.com/');

        $_POST = [
            '_kmax_register_nonce'  => 'abc',
            'kmax_username'         => '',
            'kmax_email'            => 'x@y.com',
            'kmax_password'         => 'abcdefgh',
            'kmax_password_confirm' => 'abcdefgh',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_register', 'register_empty_field');
    }

    public function test_register_rejects_bad_email(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('is_email')->justReturn(false);
        Functions\when('home_url')->justReturn('https://example.com/');

        $_POST = [
            '_kmax_register_nonce'  => 'abc',
            'kmax_username'         => 'bob',
            'kmax_email'            => 'not-an-email',
            'kmax_password'         => 'abcdefgh',
            'kmax_password_confirm' => 'abcdefgh',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_register', 'register_bad_email');
    }

    public function test_register_rejects_short_password(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('is_email')->justReturn(true);
        Functions\when('home_url')->justReturn('https://example.com/');

        $_POST = [
            '_kmax_register_nonce'  => 'abc',
            'kmax_username'         => 'bob',
            'kmax_email'            => 'b@o.com',
            'kmax_password'         => 'short',
            'kmax_password_confirm' => 'short',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_register', 'register_short_pass');
    }

    public function test_register_rejects_password_mismatch(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('is_email')->justReturn(true);
        Functions\when('home_url')->justReturn('https://example.com/');

        $_POST = [
            '_kmax_register_nonce'  => 'abc',
            'kmax_username'         => 'bob',
            'kmax_email'            => 'b@o.com',
            'kmax_password'         => 'abcdefgh',
            'kmax_password_confirm' => 'differentpw',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_register', 'register_pass_mismatch');
    }

    public function test_register_rejects_duplicate_username(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('is_email')->justReturn(true);
        Functions\when('username_exists')->justReturn(42);
        Functions\when('home_url')->justReturn('https://example.com/');

        $_POST = [
            '_kmax_register_nonce'  => 'abc',
            'kmax_username'         => 'taken',
            'kmax_email'            => 'b@o.com',
            'kmax_password'         => 'abcdefgh',
            'kmax_password_confirm' => 'abcdefgh',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_register', 'register_user_exists');
    }

    public function test_register_rejects_duplicate_email(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('is_email')->justReturn(true);
        Functions\when('username_exists')->justReturn(false);
        Functions\when('email_exists')->justReturn(99);
        Functions\when('home_url')->justReturn('https://example.com/');

        $_POST = [
            '_kmax_register_nonce'  => 'abc',
            'kmax_username'         => 'bob',
            'kmax_email'            => 'taken@example.com',
            'kmax_password'         => 'abcdefgh',
            'kmax_password_confirm' => 'abcdefgh',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_register', 'register_email_exists');
    }

    public function test_register_creates_subscriber_and_auto_logs_in(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('is_email')->justReturn(true);
        Functions\when('username_exists')->justReturn(false);
        Functions\when('email_exists')->justReturn(false);
        Functions\when('is_wp_error')->justReturn(false);
        Functions\when('home_url')->justReturn('https://example.com/');
        Functions\when('do_action')->justReturn(null);

        $inserted_role = null;
        Functions\when('wp_insert_user')->alias(function ($data) use (&$inserted_role) {
            $inserted_role = $data['role'] ?? null;
            return 101;
        });
        $set_current = null;
        Functions\when('wp_set_current_user')->alias(function ($id) use (&$set_current) {
            $set_current = $id;
        });
        $auth_cookie_id = null;
        Functions\when('wp_set_auth_cookie')->alias(function ($id) use (&$auth_cookie_id) {
            $auth_cookie_id = $id;
        });

        $_POST = [
            '_kmax_register_nonce'  => 'abc',
            'kmax_username'         => 'newbie',
            'kmax_email'            => 'new@example.com',
            'kmax_password'         => 'abcdefgh',
            'kmax_password_confirm' => 'abcdefgh',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_register', 'register_success');

        $this->assertSame('subscriber', $inserted_role, 'New user MUST be created with subscriber role');
        $this->assertSame(101, $set_current, 'wp_set_current_user must be called with new id');
        $this->assertSame(101, $auth_cookie_id, 'Auth cookie must be set to enable auto-login');
    }

    // =======================================================================
    // Login
    // =======================================================================

    public function test_login_rejects_missing_credentials(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('home_url')->justReturn('https://example.com/');

        $_POST = [
            '_kmax_login_nonce' => 'abc',
            'kmax_login'        => '',
            'kmax_password'     => '',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_login', 'login_empty_field');
    }

    public function test_login_maps_wp_error_to_login_failed(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('home_url')->justReturn('https://example.com/');
        Functions\when('is_ssl')->justReturn(false);
        Functions\when('wp_signon')->justReturn(new WP_Error('incorrect_password', 'nope'));
        Functions\when('is_wp_error')->alias(fn($v) => $v instanceof WP_Error);

        $_POST = [
            '_kmax_login_nonce' => 'abc',
            'kmax_login'        => 'bob',
            'kmax_password'     => 'wrong',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_login', 'login_failed');
    }

    // =======================================================================
    // Profile
    // =======================================================================

    public function test_profile_requires_login(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('is_user_logged_in')->justReturn(false);
        Functions\when('home_url')->justReturn('https://example.com/');

        // Any notice is fine; important is that the handler redirects (throws).
        try {
            kmax_user_system_handle_profile_update();
            $this->fail('Should have redirected');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('redirect:', $e->getMessage());
        }
    }

    public function test_profile_rejects_invalid_email(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('is_user_logged_in')->justReturn(true);
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('is_email')->justReturn(false);
        Functions\when('home_url')->justReturn('https://example.com/');

        $user             = new WP_User();
        $user->ID         = 5;
        $user->user_email = 'me@example.com';
        Functions\when('wp_get_current_user')->justReturn($user);

        $_POST = [
            '_kmax_profile_nonce' => 'abc',
            'kmax_email'          => 'bad',
            'kmax_display_name'   => 'Me',
            'kmax_description'    => '',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_profile_update', 'profile_bad_email');
    }

    public function test_profile_blocks_email_used_by_other_user(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('is_user_logged_in')->justReturn(true);
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('is_email')->justReturn(true);
        Functions\when('email_exists')->justReturn(999);  // owned by someone else
        Functions\when('home_url')->justReturn('https://example.com/');

        $user             = new WP_User();
        $user->ID         = 5;
        $user->user_email = 'me@example.com';
        Functions\when('wp_get_current_user')->justReturn($user);

        $_POST = [
            '_kmax_profile_nonce' => 'abc',
            'kmax_email'          => 'someone.else@example.com',
            'kmax_display_name'   => 'Me',
            'kmax_description'    => '',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_profile_update', 'profile_email_taken');
    }

    public function test_profile_allows_keeping_same_email(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('is_user_logged_in')->justReturn(true);
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('is_email')->justReturn(true);
        Functions\when('home_url')->justReturn('https://example.com/');
        Functions\when('do_action')->justReturn(null);
        Functions\when('is_wp_error')->justReturn(false);

        $user             = new WP_User();
        $user->ID         = 5;
        $user->user_email = 'me@example.com';
        Functions\when('wp_get_current_user')->justReturn($user);

        $updated_data = null;
        Functions\when('wp_update_user')->alias(function ($data) use (&$updated_data) {
            $updated_data = $data;
            return 5;
        });

        $_POST = [
            '_kmax_profile_nonce' => 'abc',
            'kmax_email'          => 'me@example.com',
            'kmax_display_name'   => 'Renamed',
            'kmax_first_name'     => 'First',
            'kmax_last_name'      => 'Last',
            'kmax_description'    => 'My bio',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_profile_update', 'profile_saved');

        // Whitelist check: only expected keys are updated.
        $this->assertIsArray($updated_data);
        $this->assertArrayNotHasKey('user_login', $updated_data);
        $this->assertArrayNotHasKey('role', $updated_data);
        $this->assertSame(5, $updated_data['ID']);
        $this->assertSame('Renamed', $updated_data['display_name']);
        $this->assertSame('My bio', $updated_data['description']);
    }

    // =======================================================================
    // Password
    // =======================================================================

    public function test_password_rejects_wrong_current(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('is_user_logged_in')->justReturn(true);
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('wp_check_password')->justReturn(false);
        Functions\when('home_url')->justReturn('https://example.com/');

        $user          = new WP_User();
        $user->ID      = 5;
        $user->user_pass = '$hash$';
        Functions\when('wp_get_current_user')->justReturn($user);

        $_POST = [
            '_kmax_password_nonce'      => 'abc',
            'kmax_current_password'     => 'wrong',
            'kmax_new_password'         => 'newpassword123',
            'kmax_new_password_confirm' => 'newpassword123',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_password_change', 'password_wrong_current');
    }

    public function test_password_rejects_short_new(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('is_user_logged_in')->justReturn(true);
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('wp_check_password')->justReturn(true);
        Functions\when('home_url')->justReturn('https://example.com/');

        $user          = new WP_User();
        $user->ID      = 5;
        $user->user_pass = '$hash$';
        Functions\when('wp_get_current_user')->justReturn($user);

        $_POST = [
            '_kmax_password_nonce'      => 'abc',
            'kmax_current_password'     => 'correct!',
            'kmax_new_password'         => 'short',
            'kmax_new_password_confirm' => 'short',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_password_change', 'password_too_short');
    }

    public function test_password_rejects_mismatch(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('is_user_logged_in')->justReturn(true);
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('wp_check_password')->justReturn(true);
        Functions\when('home_url')->justReturn('https://example.com/');

        $user          = new WP_User();
        $user->ID      = 5;
        $user->user_pass = '$hash$';
        Functions\when('wp_get_current_user')->justReturn($user);

        $_POST = [
            '_kmax_password_nonce'      => 'abc',
            'kmax_current_password'     => 'correct!',
            'kmax_new_password'         => 'newpassword123',
            'kmax_new_password_confirm' => 'othernewpassword',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_password_change', 'password_mismatch');
    }

    public function test_password_success_resets_auth_cookie_to_stay_logged_in(): void
    {
        $this->stubRedirectHelperThrows();
        $this->stubUrlResolver();
        Functions\when('is_user_logged_in')->justReturn(true);
        Functions\when('wp_verify_nonce')->justReturn(1);
        Functions\when('wp_check_password')->justReturn(true);
        Functions\when('home_url')->justReturn('https://example.com/');
        Functions\when('do_action')->justReturn(null);

        $user          = new WP_User();
        $user->ID      = 5;
        $user->user_pass = '$hash$';
        Functions\when('wp_get_current_user')->justReturn($user);

        $calls = ['set_password' => 0, 'clear_cookie' => 0, 'set_current' => 0, 'set_cookie' => 0];
        Functions\when('wp_set_password')->alias(function () use (&$calls) { $calls['set_password']++; });
        Functions\when('wp_clear_auth_cookie')->alias(function () use (&$calls) { $calls['clear_cookie']++; });
        Functions\when('wp_set_current_user')->alias(function () use (&$calls) { $calls['set_current']++; });
        Functions\when('wp_set_auth_cookie')->alias(function () use (&$calls) { $calls['set_cookie']++; });

        $_POST = [
            '_kmax_password_nonce'      => 'abc',
            'kmax_current_password'     => 'correct!',
            'kmax_new_password'         => 'brand-new-pass',
            'kmax_new_password_confirm' => 'brand-new-pass',
        ];

        $this->assertHandlerNotice('kmax_user_system_handle_password_change', 'password_changed');

        $this->assertSame(1, $calls['set_password']);
        $this->assertSame(1, $calls['clear_cookie']);
        $this->assertSame(1, $calls['set_current']);
        $this->assertSame(1, $calls['set_cookie'], 'Session must be re-established so user stays logged in');
    }
}
