<?php
/**
 * 前台用户系统 - 认证与访问控制
 *
 * 职责：
 *  - 限制非管理员访问 /wp-admin（放行 admin-ajax.php）
 *  - 隐藏非管理员的前台 admin bar
 *  - 登录后根据用户角色决定跳转目标（管理员走后台，普通用户走用户中心）
 *  - 退出后统一回到登录页并附带成功提示
 *
 * 钩子在 bootstrap.php 中统一注册，本文件仅定义回调函数.
 *
 * @package KMAX
 * @since 0.4.0
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 判断当前请求是否应被 admin 访问限制放行.
 *
 * 放行条件：
 *  - 正在执行 Ajax 请求（DOING_AJAX）—— 前台很多功能依赖 admin-ajax.php.
 *  - 当前用户具有 `manage_options` 能力（真正管理员）.
 *
 * @since 0.4.0
 *
 * @return bool 是否放行.
 */
function kmax_user_system_should_bypass_admin_guard(): bool {
	if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) {
		return true;
	}

	if ( defined( 'DOING_CRON' ) && DOING_CRON ) {
		return true;
	}

	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return true;
	}

	return kmax_user_system_is_admin();
}

/**
 * 拦截非管理员对 /wp-admin 的访问.
 *
 * 挂在 `admin_init`；如果当前用户既不是管理员、也不是 Ajax/Cron/REST 请求，
 * 则重定向到前台用户中心，并附加 `admin_restricted` 提示码.
 *
 * @since 0.4.0
 */
function kmax_user_system_restrict_admin_access(): void {
	if ( kmax_user_system_should_bypass_admin_guard() ) {
		return;
	}

	$redirect_to = kmax_user_system_get_page_url( 'kmax_user_center' );

	wp_safe_redirect( $redirect_to );
	exit;
}

/**
 * 隐藏非管理员的前台 admin bar.
 *
 * 挂在 `after_setup_theme`，比 `show_admin_bar` 默认注册时机更早.
 *
 * @since 0.4.0
 */
function kmax_user_system_hide_admin_bar_for_non_admins(): void {
	if ( kmax_user_system_is_admin() ) {
		return;
	}

	if ( function_exists( 'show_admin_bar' ) ) {
		show_admin_bar( false );
	}
}

/**
 * 登录成功后根据用户角色决定跳转目标.
 *
 * 挂在 `login_redirect`；不接管管理员（让他们走 WP 默认 /wp-admin），
 * 仅重写普通用户的跳转，使其回到前台用户中心.
 *
 * 若 `$user` 不是 WP_User（比如登录失败），原样返回，避免影响错误展示.
 *
 * @since 0.4.0
 *
 * @param string           $redirect_to           原定跳转地址.
 * @param string           $requested_redirect_to 用户表单提交的 redirect_to 参数.
 * @param WP_User|WP_Error $user                  当前认证对象.
 * @return string 最终跳转地址.
 */
function kmax_user_system_login_redirect( $redirect_to, $requested_redirect_to, $user ) {
	if ( ! ( $user instanceof WP_User ) ) {
		return $redirect_to;
	}

	if ( kmax_user_system_is_admin( (int) $user->ID ) ) {
		return $redirect_to;
	}

	// 尊重用户/插件显式指定的跳转目标（只要不是后台）.
	if ( '' !== $requested_redirect_to && false === strpos( $requested_redirect_to, '/wp-admin' ) ) {
		return $requested_redirect_to;
	}

	return kmax_user_system_get_page_url( 'kmax_user_center' );
}

/**
 * 退出登录后跳转到前台登录页，并附带成功提示.
 *
 * 挂在 `wp_logout`，使用 `kmax_user_system_redirect()` 完成重定向 + 提示.
 * 仅在退出流程触发，不会影响其它路径.
 *
 * @since 0.4.0
 */
function kmax_user_system_after_logout(): void {
	$url = kmax_user_system_get_page_url( 'kmax_user_login' );
	kmax_user_system_redirect( $url, 'logout_success' );
}
