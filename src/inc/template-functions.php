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
