<?php
/**
 * 前台用户系统 - 模块引导
 *
 * 加载同目录下各子模块，并集中注册所有钩子与 shortcode。
 * functions.php 只需 require 本文件即可启用整个用户系统。
 *
 * @package KMAX
 * @since 0.4.0
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/handlers.php';
require_once __DIR__ . '/shortcodes.php';

/**
 * 注册用户系统的所有钩子与 shortcode.
 *
 * 单站点运行时由 `after_setup_theme` 触发；
 * 设置 `KMAX_TESTING` 常量时跳过，便于单元测试独立调用各回调.
 *
 * @since 0.4.0
 */
function kmax_user_system_bootstrap(): void {
	// Shortcodes.
	add_shortcode( 'kmax_user_login', 'kmax_user_system_render_login' );
	add_shortcode( 'kmax_user_register', 'kmax_user_system_render_register' );
	add_shortcode( 'kmax_user_center', 'kmax_user_system_render_center' );
	add_shortcode( 'kmax_user_profile', 'kmax_user_system_render_profile' );
	add_shortcode( 'kmax_user_password', 'kmax_user_system_render_password' );

	// Admin access control & admin bar.
	add_action( 'admin_init', 'kmax_user_system_restrict_admin_access' );
	add_action( 'after_setup_theme', 'kmax_user_system_hide_admin_bar_for_non_admins' );
	add_filter( 'login_redirect', 'kmax_user_system_login_redirect', 10, 3 );
	add_action( 'wp_logout', 'kmax_user_system_after_logout' );

	// Form handlers (admin-post.php endpoints).
	// Register & login are only for logged-out users (nopriv variant).
	add_action( 'admin_post_nopriv_kmax_register', 'kmax_user_system_handle_register' );
	add_action( 'admin_post_nopriv_kmax_login', 'kmax_user_system_handle_login' );
	// Profile & password changes require login (priv variant only).
	add_action( 'admin_post_kmax_profile_update', 'kmax_user_system_handle_profile_update' );
	add_action( 'admin_post_kmax_password_change', 'kmax_user_system_handle_password_change' );

	// Flush page URL cache when a page is saved, so slug changes take effect immediately.
	add_action( 'save_post_page', 'kmax_user_system_flush_url_cache' );
	add_action( 'deleted_post', 'kmax_user_system_flush_url_cache' );

	// Conditionally enqueue stylesheet only on pages that use one of our shortcodes.
	add_action( 'wp_enqueue_scripts', 'kmax_user_system_maybe_enqueue_styles' );
}

/**
 * 按需加载用户系统样式表.
 *
 * 由 shortcode 渲染函数在 GLOBALS 中设置 `kmax_user_system_active` 标记，
 * 本函数在 `wp_enqueue_scripts` 钩子里检查；
 * 若当前页面 post_content 命中任一用户系统 shortcode，
 * 或者该页面已经被任一渲染函数标记激活，则加载 `assets/css/user-system.css`.
 *
 * @since 0.4.0
 */
function kmax_user_system_maybe_enqueue_styles(): void {
	$needed = ! empty( $GLOBALS['kmax_user_system_active'] );

	if ( ! $needed && is_singular() ) {
		$post = get_post();
		if ( $post instanceof WP_Post ) {
			$shortcodes = array_keys( kmax_user_system_default_slugs() );
			foreach ( $shortcodes as $code ) {
				if ( has_shortcode( (string) $post->post_content, $code ) ) {
					$needed = true;
					break;
				}
			}
		}
	}

	if ( ! $needed ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style(
		'kmax-user-system',
		get_template_directory_uri() . '/assets/css/user-system.css',
		array(),
		$version
	);
}

// 单元测试时不自动注册（Brain\Monkey 需要测试自己控制钩子注入）.
if ( ! defined( 'KMAX_TESTING' ) || ! KMAX_TESTING ) {
	add_action( 'after_setup_theme', 'kmax_user_system_bootstrap', 5 );
}
