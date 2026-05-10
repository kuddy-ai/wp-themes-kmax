<?php
/**
 * 前台用户系统 - 辅助函数
 *
 * 包含页面 URL 解析、角色判断、提示文案映射等公共工具函数。
 * 本模块不注册任何钩子，仅提供供其它模块调用的纯函数。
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
 * 用户系统 shortcode 到推荐页面 slug 的映射.
 *
 * 用户在 WordPress 后台新建页面时推荐使用下列 slug；若实际 slug 不同，
 * 会自动回退到站点首页再拼接 query string 的方式，不会报错.
 *
 * @since 0.4.0
 *
 * @return array<string, string> shortcode 名 => 推荐页面 slug.
 */
function kmax_user_system_default_slugs(): array {
	return array(
		'kmax_user_login'    => 'login',
		'kmax_user_register' => 'register',
		'kmax_user_center'   => 'user-center',
		'kmax_user_profile'  => 'user-profile',
		'kmax_user_password' => 'change-password',
	);
}

/**
 * 获取挂载了指定 shortcode 的页面 URL.
 *
 * 查找顺序：
 *  1. `kmax_user_system_page_url_{shortcode}` 过滤器（返回非空字符串即接管）.
 *  2. 根据推荐 slug 查找存在的已发布页面.
 *  3. 扫描所有已发布页面，命中 post_content 包含对应 shortcode 的第一条.
 *  4. 回退：站点首页拼接 `?kmax_user=<shortcode>` 查询字符串.
 *
 * 结果缓存在对象缓存中，避免每次页面加载都扫描.
 *
 * @since 0.4.0
 *
 * @param string $shortcode shortcode 名（如 'kmax_user_login'）.
 * @return string 可用的页面 URL.
 */
function kmax_user_system_get_page_url( string $shortcode ): string {
	$slugs = kmax_user_system_default_slugs();
	if ( ! isset( $slugs[ $shortcode ] ) ) {
		return home_url( '/' );
	}

	/**
	 * 过滤用户系统页面 URL，便于站点强制指定地址.
	 *
	 * @since 0.4.0
	 *
	 * @param string $url       当前 URL（初始为空字符串）.
	 * @param string $shortcode shortcode 名.
	 */
	$override = apply_filters( "kmax_user_system_page_url_{$shortcode}", '', $shortcode );
	if ( is_string( $override ) && '' !== trim( $override ) ) {
		return $override;
	}

	$cache_key = 'kmax_user_system_url_' . $shortcode;
	$cached    = wp_cache_get( $cache_key, 'kmax' );
	if ( is_string( $cached ) && '' !== $cached ) {
		return $cached;
	}

	// 2. 推荐 slug.
	$page = get_page_by_path( $slugs[ $shortcode ] );
	if ( $page && 'publish' === $page->post_status ) {
		$url = get_permalink( $page );
		wp_cache_set( $cache_key, $url, 'kmax', 12 * HOUR_IN_SECONDS );
		return $url;
	}

	// 3. 扫描已发布页面，匹配 post_content 中的 shortcode.
	$matches = get_posts(
		array(
			'post_type'        => 'page',
			'post_status'      => 'publish',
			'posts_per_page'   => 1,
			's'                => '[' . $shortcode,
			'fields'           => 'ids',
			'suppress_filters' => true,
			'no_found_rows'    => true,
		)
	);

	if ( ! empty( $matches ) ) {
		$url = get_permalink( (int) $matches[0] );
		wp_cache_set( $cache_key, $url, 'kmax', 12 * HOUR_IN_SECONDS );
		return $url;
	}

	// 4. 回退：首页 + query.
	$fallback = add_query_arg( 'kmax_user', $shortcode, home_url( '/' ) );
	wp_cache_set( $cache_key, $fallback, 'kmax', 15 * MINUTE_IN_SECONDS );
	return $fallback;
}

/**
 * 清除用户系统页面 URL 缓存.
 *
 * 页面保存时应调用，确保用户新建/重命名 slug 后立即生效.
 *
 * @since 0.4.0
 */
function kmax_user_system_flush_url_cache(): void {
	foreach ( array_keys( kmax_user_system_default_slugs() ) as $shortcode ) {
		wp_cache_delete( 'kmax_user_system_url_' . $shortcode, 'kmax' );
	}
}

/**
 * 判断用户是否为站点管理员.
 *
 * 单站点下使用 `manage_options` 能力；多站点自动识别超级管理员.
 *
 * @since 0.4.0
 *
 * @param int $user_id 可选用户 ID，默认当前用户.
 * @return bool 是否为管理员.
 */
function kmax_user_system_is_admin( int $user_id = 0 ): bool {
	if ( 0 === $user_id ) {
		return current_user_can( 'manage_options' );
	}

	return user_can( $user_id, 'manage_options' );
}

/**
 * 将 WordPress 角色字符串映射为前台展示用的中文名称.
 *
 * 只针对本主题可能出现的几种角色做友好翻译，
 * 其它角色直接返回 `translate_user_role()` 结果.
 *
 * @since 0.4.0
 *
 * @param string $role 角色 slug（如 'subscriber'）.
 * @return string 展示名称.
 */
function kmax_user_system_role_label( string $role ): string {
	$map = array(
		'subscriber'    => '普通用户',
		'contributor'   => '投稿者',
		'author'        => '作者',
		'editor'        => '编辑',
		'administrator' => '管理员',
	);

	if ( isset( $map[ $role ] ) ) {
		return $map[ $role ];
	}

	if ( function_exists( 'translate_user_role' ) ) {
		return translate_user_role( ucfirst( $role ) );
	}

	return ucfirst( $role );
}

/**
 * 用户系统提示码到提示文案的映射.
 *
 * 全部提示走 query string 传递，避免使用 transient；码值稳定、可被过滤器扩展.
 *
 * @since 0.4.0
 *
 * @return array<string, array{type: string, message: string}> 提示码 => { type, message }.
 */
function kmax_user_system_notice_map(): array {
	$map = array(
		// 通用.
		'invalid_nonce'          => array(
			'type'    => 'error',
			'message' => '请求已过期，请重新提交表单。',
		),
		'already_logged_in'      => array(
			'type'    => 'info',
			'message' => '你已经登录。',
		),

		// 注册.
		'register_success'       => array(
			'type'    => 'success',
			'message' => '注册成功，欢迎回来！',
		),
		'register_empty_field'   => array(
			'type'    => 'error',
			'message' => '请填写所有必填字段。',
		),
		'register_bad_email'     => array(
			'type'    => 'error',
			'message' => '邮箱格式不正确。',
		),
		'register_short_pass'    => array(
			'type'    => 'error',
			'message' => '密码至少需要 8 位。',
		),
		'register_pass_mismatch' => array(
			'type'    => 'error',
			'message' => '两次输入的密码不一致。',
		),
		'register_user_exists'   => array(
			'type'    => 'error',
			'message' => '该用户名已被注册，请换一个试试。',
		),
		'register_email_exists'  => array(
			'type'    => 'error',
			'message' => '该邮箱已被注册。',
		),
		'register_failed'        => array(
			'type'    => 'error',
			'message' => '注册失败，请稍后再试。',
		),

		// 登录.
		'login_empty_field'      => array(
			'type'    => 'error',
			'message' => '请填写账号和密码。',
		),
		'login_failed'           => array(
			'type'    => 'error',
			'message' => '账号或密码不正确。',
		),
		'logout_success'         => array(
			'type'    => 'success',
			'message' => '已安全退出登录。',
		),

		// 资料.
		'profile_saved'          => array(
			'type'    => 'success',
			'message' => '资料已更新。',
		),
		'profile_bad_email'      => array(
			'type'    => 'error',
			'message' => '邮箱格式不正确。',
		),
		'profile_email_taken'    => array(
			'type'    => 'error',
			'message' => '该邮箱已被其他用户使用。',
		),
		'profile_failed'         => array(
			'type'    => 'error',
			'message' => '资料保存失败，请稍后再试。',
		),

		// 修改密码.
		'password_changed'       => array(
			'type'    => 'success',
			'message' => '密码已更新。',
		),
		'password_wrong_current' => array(
			'type'    => 'error',
			'message' => '当前密码不正确。',
		),
		'password_mismatch'      => array(
			'type'    => 'error',
			'message' => '两次输入的新密码不一致。',
		),
		'password_too_short'     => array(
			'type'    => 'error',
			'message' => '新密码至少需要 8 位。',
		),
		'password_empty'         => array(
			'type'    => 'error',
			'message' => '请填写所有密码字段。',
		),
	);

	/**
	 * 过滤用户系统提示码到文案的映射，便于自定义文案.
	 *
	 * @since 0.4.0
	 *
	 * @param array<string, array{type: string, message: string}> $map 默认映射.
	 */
	return apply_filters( 'kmax_user_system_notices', $map );
}

/**
 * 获取单个提示码对应的消息体.
 *
 * @since 0.4.0
 *
 * @param string $code 提示码.
 * @return array{type: string, message: string}|null 消息体；未知提示码返回 null.
 */
function kmax_user_system_get_notice( string $code ): ?array {
	$map = kmax_user_system_notice_map();

	return $map[ $code ] ?? null;
}

/**
 * 渲染用户系统提示框 HTML.
 *
 * 从 `$_GET['kmax_notice']` 读取提示码，返回安全转义后的 HTML 字符串.
 * 若无提示或提示码未知，返回空字符串.
 *
 * @since 0.4.0
 *
 * @return string 提示 HTML.
 */
function kmax_user_system_render_notice(): string {
	if ( empty( $_GET['kmax_notice'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Notice code is a display-only marker, not a state change; sanitized below.
		return '';
	}

	$code   = sanitize_key( wp_unslash( $_GET['kmax_notice'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- See above.
	$notice = kmax_user_system_get_notice( $code );
	if ( null === $notice ) {
		return '';
	}

	$type  = in_array( $notice['type'], array( 'success', 'error', 'info' ), true ) ? $notice['type'] : 'info';
	$class = 'kmax-us-notice kmax-us-notice--' . $type;

	return sprintf(
		'<div class="%1$s" role="status">%2$s</div>',
		esc_attr( $class ),
		esc_html( $notice['message'] )
	);
}

/**
 * 带提示码重定向到指定 URL.
 *
 * @since 0.4.0
 *
 * @param string $url    目标 URL.
 * @param string $code   提示码（为空则不附加）.
 * @param array  $extra  额外 query 参数.
 */
function kmax_user_system_redirect( string $url, string $code = '', array $extra = array() ): void {
	$args = $extra;
	if ( '' !== $code ) {
		$args['kmax_notice'] = $code;
	}
	$target = $args ? add_query_arg( $args, $url ) : $url;

	wp_safe_redirect( $target );
	exit;
}
