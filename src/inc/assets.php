<?php
/**
 * 资源加载模块
 *
 * 注册和加载主题的 CSS、JavaScript 和外部资源。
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
 * 注册和加载主题的前端资源.
 *
 * @since 0.1.0
 */
function kmax_assets(): void {
	wp_enqueue_style( 'kmax-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script(
		'kmax-cover-tone',
		get_template_directory_uri() . '/assets/js/kmax.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);

	wp_enqueue_script(
		'iconify',
		'https://code.iconify.design/3/3.1.1/iconify.min.js',
		array(),
		'3.1.1',
		true
	);
	add_filter(
		'script_loader_tag',
		static function ( $tag, $handle ) {
			if ( 'iconify' === $handle ) {
				return str_replace(
					" src='",
					" integrity='sha384-Ok2uDHnWhbSMsjjXrs20mYHBe3BLztRYQuPMBhyLnjPNH7OqWdv/c8Bmv54yhfKR' crossorigin='anonymous' src='",
					$tag
				);
			}
			return $tag;
		},
		10,
		2
	);
}
add_action( 'wp_enqueue_scripts', 'kmax_assets' );

/**
 * 添加资源预加载提示.
 *
 * @since 0.3.20
 */
function kmax_preload_resources(): void {
	// Iconify CDN preconnect.
	echo '<link rel="preconnect" href="https://code.iconify.design">';
	echo '<link rel="dns-prefetch" href="https://code.iconify.design">';
}
add_action( 'wp_head', 'kmax_preload_resources', 1 );
