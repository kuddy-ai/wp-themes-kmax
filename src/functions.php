<?php
/**
 * KMAX 主题入口文件
 *
 * 加载主题所需的所有模块文件。
 *
 * @package KMAX
 * @since 0.1.0
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/theme-setup.php';
require get_template_directory() . '/inc/assets.php';
require get_template_directory() . '/inc/class-kmax-social-repeater-control.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/social-links.php';
require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/avatars.php';
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/block-patterns.php';
require get_template_directory() . '/inc/login.php';
require get_template_directory() . '/inc/user-system/bootstrap.php';
require get_template_directory() . '/inc/ai-friendly.php';
