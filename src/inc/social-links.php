<?php
/**
 * 社交链接模块
 *
 * 包含社交链接数据的清洗、获取和渲染函数。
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
 * 清洗社交链接数据.
 *
 * @param mixed $value 用户输入的值.
 *
 * @since 0.2.0
 *
 * @return array 清洗后的社交链接数组.
 */
function kmax_sanitize_social_links( $value ): array {
	if ( empty( $value ) ) {
		return array();
	}

	$data = json_decode( $value, true );
	if ( ! is_array( $data ) ) {
		return array();
	}

	$sanitized = array();
	foreach ( $data as $item ) {
		if ( empty( $item['icon'] ) || empty( $item['url'] ) ) {
			continue;
		}
		$sanitized[] = array(
			'icon' => sanitize_key( $item['icon'] ),
			'url'  => esc_url_raw( $item['url'] ),
		);
	}

	return $sanitized;
}

/**
 * 获取社交链接设置值.
 *
 * @since 0.2.0
 *
 * @return array 社交链接数组.
 */
function kmax_social_links(): array {
	$links = get_theme_mod( 'social_links', array() );
	if ( ! is_array( $links ) ) {
		return array();
	}

	$result = array();
	foreach ( $links as $link ) {
		$icon = $link['icon'] ?? '';
		$url  = $link['url'] ?? '';

		if ( empty( $icon ) || empty( $url ) ) {
			continue;
		}

		$result[] = array(
			'icon'     => $icon,
			'url'      => esc_url( $url ),
			'icon_url' => 'https://api.iconify.design/simple-icons/' . $icon . '.svg',
		);
	}

	return $result;
}

/**
 * 渲染社交链接 HTML.
 *
 * @param string $wrapper_class 外层容器 CSS 类名.
 * @param string $style         显示样式（'icon' 或 'text'）.
 *
 * @since 0.2.0
 */
function kmax_render_social_links( string $wrapper_class = 'social', string $style = 'icon' ): void {
	$links = kmax_social_links();

	if ( empty( $links ) ) {
		return;
	}

	printf( '<div class="%s" aria-label="%s">', esc_attr( $wrapper_class ), esc_attr__( '社交链接', 'kmax' ) );

	foreach ( $links as $link ) {
		$target = ( 'email' === $link['icon'] ) ? '' : ' target="_blank" rel="noopener"';

		if ( 'text' === $style ) {
			printf(
				'<a href="%s" aria-label="%s"%s>%s</a>',
				esc_url( $link['url'] ),
				esc_attr( $link['icon'] ),
				esc_attr( $target ),
				esc_html( $link['icon'] )
			);
		} else {
			printf(
				'<a href="%s" aria-label="%s"%s><span class="kmax-social-icon iconify" data-icon="simple-icons:%s"></span></a>',
				esc_url( $link['url'] ),
				esc_attr( $link['icon'] ),
				esc_attr( $target ),
				esc_attr( $link['icon'] )
			);
		}
	}

	echo '</div>';
}
