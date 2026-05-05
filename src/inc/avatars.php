<?php
/**
 * 头像模块
 *
 * 包含默认头像的首字母提取、头像名称获取和头像渲染函数。
 *
 * @package KMAX
 * @since 0.3.3
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 从名称中提取首字母.
 *
 * @param string $name 用户名称.
 *
 * @since 0.2.0
 *
 * @return string 首字母（大写）.
 */
function kmax_avatar_initial_from_name( string $name ): string {
	$name = trim( wp_strip_all_tags( $name ) );
	$name = '' !== $name ? $name : trim( (string) get_bloginfo( 'name' ) );
	$name = '' !== $name ? $name : trim( kmax_get_brand_name() );
	$name = '' !== $name ? $name : 'K';

	$initial = function_exists( 'mb_substr' ) ? mb_substr( $name, 0, 1, 'UTF-8' ) : substr( $name, 0, 1 );
	return function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $initial, 'UTF-8' ) : strtoupper( $initial );
}

/**
 * 从头像来源获取用户名称.
 *
 * @param mixed  $id_or_email 用户 ID、邮箱或 WP_Comment/WP_User 对象.
 * @param string $alt         备用名称.
 *
 * @since 0.2.0
 *
 * @return string 用户名称.
 */
function kmax_avatar_name_from_source( $id_or_email, string $alt = '' ): string {
	if ( $id_or_email instanceof WP_Comment ) {
		return (string) $id_or_email->comment_author;
	}

	if ( $id_or_email instanceof WP_User ) {
		return (string) $id_or_email->display_name;
	}

	if ( is_numeric( $id_or_email ) ) {
		$user = get_user_by( 'id', (int) $id_or_email );
		if ( $user instanceof WP_User ) {
			return (string) $user->display_name;
		}
	}

	if ( is_string( $id_or_email ) && is_email( $id_or_email ) ) {
		$user = get_user_by( 'email', $id_or_email );
		if ( $user instanceof WP_User ) {
			return (string) $user->display_name;
		}

		$part = strstr( $id_or_email, '@', true );
			return false !== $part ? $part : $id_or_email;
	}

	return $alt;
}

/**
 * 生成默认头像 HTML 标签.
 *
 * @param int    $size 头像尺寸（像素）.
 * @param string $name 用户名称.
 *
 * @since 0.2.0
 *
 * @return string HTML span 标签.
 */
function kmax_default_avatar_markup( int $size = 96, string $name = '' ): string {
	$size  = max( 24, $size );
	$label = '' !== trim( $name ) ? $name : get_bloginfo( 'name' );

	return sprintf(
		'<span class="avatar kmax-default-avatar" style="width:%1$dpx;height:%1$dpx;font-size:%2$dpx;" role="img" aria-label="%3$s">%4$s</span>',
		$size,
		max( 14, (int) floor( $size * 0.48 ) ),
		esc_attr( $label ),
		esc_html( kmax_avatar_initial_from_name( $label ) )
	);
}

/**
 * 过滤默认头像输出.
 *
 * @param string $avatar      原始头像 HTML.
 * @param mixed  $id_or_email 用户 ID、邮箱或对象.
 * @param int    $size        头像尺寸.
 * @param string $default_val 默认头像 URL.
 * @param string $alt         Alt 文本.
 * @param array  $args        其他参数.
 *
 * @since 0.2.0
 *
 * @return string 过滤后的头像 HTML.
 */
function kmax_filter_default_avatar( $avatar, $id_or_email, $size, $default_val, $alt, $args ) {
	if ( ! ( $id_or_email instanceof WP_Comment ) && ! empty( $args['found_avatar'] ) ) {
		return $avatar;
	}

	return kmax_default_avatar_markup( (int) $size, kmax_avatar_name_from_source( $id_or_email, (string) $alt ) );
}
add_filter( 'get_avatar', 'kmax_filter_default_avatar', 10, 6 );
