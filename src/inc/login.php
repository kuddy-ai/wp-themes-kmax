<?php
/**
 * 登录页定制模块
 *
 * 通过 WordPress 登录相关钩子接管 wp-login.php 的外观与元素：
 *  - 加载 KMAX 风格登录样式表
 *  - 将 Logo 链接指向站点首页，Logo 替代文字改为站点名
 *  - 使用主题 logo.png 作为登录页 Logo 背景
 *  - 根据 Customizer 设置注入 body class、背景图、底部文案
 *
 * 所有钩子通过 `kmax_login_is_enabled()` 集中判断是否启用，
 * 便于在 Customizer 里关闭后完全退出、不影响原生登录页。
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
 * 判断 KMAX 登录页样式是否启用.
 *
 * 默认启用；用户可在「外观 → 自定义 → 登录页面」关闭，
 * 也可通过 `kmax_login_enabled` 过滤器强制切换.
 *
 * @since 0.4.0
 *
 * @return bool 是否启用 KMAX 登录页定制.
 */
function kmax_login_is_enabled(): bool {
	$enabled = (bool) get_theme_mod( 'login_enable', true );

	/**
	 * 过滤登录页 KMAX 样式是否启用.
	 *
	 * @since 0.4.0
	 *
	 * @param bool $enabled 当前是否启用.
	 */
	return (bool) apply_filters( 'kmax_login_enabled', $enabled );
}

/**
 * 获取登录页自定义背景图 URL.
 *
 * @since 0.4.0
 *
 * @return string 背景图 URL，未设置时返回空字符串.
 */
function kmax_login_background_url(): string {
	$url = get_theme_mod( 'login_background_image', '' );

	return is_string( $url ) ? trim( $url ) : '';
}

/**
 * 获取登录页底部自定义文案.
 *
 * @since 0.4.0
 *
 * @return string 底部文案，未设置时返回空字符串.
 */
function kmax_login_footer_text(): string {
	$text = get_theme_mod( 'login_footer_text', '' );

	return is_string( $text ) ? $text : '';
}

/**
 * 注册登录页专属样式表.
 *
 * 通过 login_enqueue_scripts 钩子执行。
 *
 * @since 0.4.0
 */
function kmax_login_enqueue_styles(): void {
	if ( ! kmax_login_is_enabled() ) {
		return;
	}

	$version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'kmax-login',
		get_template_directory_uri() . '/assets/css/login.css',
		array( 'login' ),
		$version
	);

	// 主题 Logo 作为登录页头部图标.
	$logo_url = esc_url( get_template_directory_uri() . '/assets/logo.png' );
	$inline   = sprintf( '.login h1 a{background-image:url(%s);}', $logo_url );

	// 用户上传的登录页背景图.
	$bg_url = kmax_login_background_url();
	if ( '' !== $bg_url ) {
		$inline .= sprintf( 'body.login.kmax-login-has-custom-bg{--kmax-login-bg:url(%s);}', esc_url_raw( $bg_url ) );
	}

	wp_add_inline_style( 'kmax-login', $inline );
}
add_action( 'login_enqueue_scripts', 'kmax_login_enqueue_styles' );

/**
 * 将登录页 Logo 链接指向站点首页.
 *
 * @since 0.4.0
 *
 * @param string $url 默认 URL（wordpress.org）.
 * @return string 过滤后的 URL.
 */
function kmax_login_header_url( string $url ): string {
	return kmax_login_is_enabled() ? home_url( '/' ) : $url;
}
add_filter( 'login_headerurl', 'kmax_login_header_url' );

/**
 * 将登录页 Logo 替代文字改为站点名称.
 *
 * @since 0.4.0
 *
 * @param string $text 默认文本.
 * @return string 过滤后的文本.
 */
function kmax_login_header_text( string $text ): string {
	return kmax_login_is_enabled() ? get_bloginfo( 'name' ) : $text;
}
add_filter( 'login_headertext', 'kmax_login_header_text' );

/**
 * 为登录页 body 注入 KMAX 相关 class.
 *
 * - `kmax-login` 标识主题接管
 * - 当使用赛博紫风格时补充 `theme-purple` class
 * - 存在自定义背景图时补充 `kmax-login-has-custom-bg`
 *
 * @since 0.4.0
 *
 * @param string[] $classes 默认 class 列表.
 * @return string[] 过滤后的 class 列表.
 */
function kmax_login_body_class( array $classes ): array {
	if ( ! kmax_login_is_enabled() ) {
		return $classes;
	}

	$classes[] = 'kmax-login';

	if ( function_exists( 'kmax_style2' ) && kmax_style2() ) {
		$classes[] = 'theme-purple';
	}

	if ( '' !== kmax_login_background_url() ) {
		$classes[] = 'kmax-login-has-custom-bg';
	}

	return $classes;
}
add_filter( 'login_body_class', 'kmax_login_body_class' );

/**
 * 在登录表单下方输出自定义底部文案.
 *
 * 通过 `login_footer` 钩子执行，用户可在 Customizer 中填写基本 HTML
 * （受 wp_kses_post 白名单过滤）.
 *
 * @since 0.4.0
 */
function kmax_login_render_footer_text(): void {
	if ( ! kmax_login_is_enabled() ) {
		return;
	}

	$text = kmax_login_footer_text();
	if ( '' === trim( $text ) ) {
		return;
	}

	echo '<div class="kmax-login-footer">' . wp_kses_post( $text ) . '</div>';
}
add_action( 'login_footer', 'kmax_login_render_footer_text' );
