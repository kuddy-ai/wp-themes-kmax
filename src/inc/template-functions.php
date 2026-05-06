<?php
/**
 * 模板辅助函数模块
 *
 * 包含主导航菜单渲染等模板辅助函数。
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
 * 渲染主导航菜单.
 *
 * @since 0.1.0
 */
function kmax_primary_menu(): void {
	wp_nav_menu(
		array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => '',
			'fallback_cb'    => '__return_empty_string',
		)
	);
}

/**
 * 估算文章阅读时间（分钟）。
 *
 * @since 0.3.5
 *
 * @param string $content 文章内容（纯文本）.
 * @return int 阅读分钟数，最小 1.
 */
function kmax_estimate_reading_minutes( string $content ): int {
	$char_count = kmax_get_char_count( $content );
	return max( 1, (int) ceil( $char_count / 500 ) );
}

/**
 * 获取文章字数统计。
 *
 * @since 0.3.5
 *
 * @param string $content 文章内容（纯文本）.
 * @return int 字符数.
 */
function kmax_get_char_count( string $content ): int {
	return function_exists( 'mb_strlen' )
		? mb_strlen( $content, 'UTF-8' )
		: strlen( $content );
}

/**
 * 为 h2/h3 标题添加 ID 属性（用于 TOC 锚点）。
 *
 * @since 0.3.5
 *
 * @param string $content 文章 HTML 内容.
 * @return string 添加 ID 后的内容.
 */
function kmax_add_heading_ids( string $content ): string {
	return preg_replace_callback(
		'/<h([23])([^>]*)>(.*?)<\/h\1>/is',
		static function ( $m ) {
			if ( preg_match( '/\sid=["\'][^"\']+["\']/', $m[2] ) ) {
				return $m[0];
			}
			$id = sanitize_title( wp_strip_all_tags( $m[3] ) );
			return '<h' . $m[1] . $m[2] . ' id="' . esc_attr( $id ) . '">' . $m[3] . '</h' . $m[1] . '>';
		},
		$content
	);
}

/**
 * 获取随机文章跳转 URL（带 nonce）。
 *
 * @since 0.3.5
 *
 * @return string 随机跳转 URL。
 */
function kmax_get_random_post_url(): string {
	return esc_url(
		add_query_arg(
			array(
				'kmax_random' => '1',
				'_wpnonce'    => wp_create_nonce( 'kmax_random' ),
			),
			home_url( '/' )
		)
	);
}

/**
 * 获取站点运行天数。
 *
 * @since 0.3.5
 *
 * @return string 运行天数，无文章时返回 '???'。
 */
function kmax_get_site_uptime_days(): string {
	$first_post_date = wp_cache_get( 'kmax_first_post_date', 'kmax' );

	if ( false === $first_post_date ) {
		$first_post = get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'orderby'        => 'date',
				'order'          => 'ASC',
				'fields'         => 'post_date',
			)
		);

		$first_post_date = ! empty( $first_post ) ? $first_post[0]->post_date : null;
		wp_cache_set( 'kmax_first_post_date', $first_post_date, 'kmax', DAY_IN_SECONDS );
	}

	if ( $first_post_date ) {
		return (string) ceil( ( time() - strtotime( $first_post_date ) ) / 86400 );
	}

	return '???';
}

/**
 * 安全获取分类/标签数量（处理 WP_Error）。
 *
 * @since 0.3.5
 *
 * @param string $taxonomy 分类法名称（category 或 post_tag）.
 * @return int 数量，错误时返回 0.
 */
function kmax_safe_term_count( string $taxonomy ): int {
	$count = wp_count_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
		)
	);
	return is_wp_error( $count ) ? 0 : (int) $count;
}
