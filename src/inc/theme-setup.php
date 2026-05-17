<?php
/**
 * 主题设置模块
 *
 * 包含主题初始化、excerpt 设置、随机跳转和自动页面创建。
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
 * 主题初始化设置.
 *
 * @since 0.1.0
 */
function kmax_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'kmax' ),
		)
	);

	// 注册自定义图片尺寸.
	add_image_size( 'kmax-card', 400, 300, true );
	add_image_size( 'kmax-sidebar', 150, 150, true );
}
add_action( 'after_setup_theme', 'kmax_setup' );

/**
 * 随机文章跳转功能.
 *
 * @since 0.1.0
 */
function kmax_random_post_redirect(): void {
	if ( ! isset( $_GET['kmax_random'] ) ) {
		return;
	}

	// Verify nonce for security.
	if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_key( $_GET['_wpnonce'] ), 'kmax_random' ) ) {
		wp_safe_redirect( home_url( '/' ) );
		if ( ! defined( 'KMAX_TESTING' ) || ! KMAX_TESTING ) {
			exit;
		} return;
	}

	$random = get_posts(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 1,
			'orderby'             => 'rand',
			'ignore_sticky_posts' => true,
			'fields'              => 'ids',
		)
	);

	if ( ! empty( $random ) ) {
		wp_safe_redirect( get_permalink( $random[0] ) );
		if ( ! defined( 'KMAX_TESTING' ) || ! KMAX_TESTING ) {
			exit;
		} return;
	}

	wp_safe_redirect( home_url( '/' ) );
	if ( ! defined( 'KMAX_TESTING' ) || ! KMAX_TESTING ) {
		exit; }
}
add_action( 'template_redirect', 'kmax_random_post_redirect' );

/**
 * 设置 excerpt 长度.
 *
 * @since 0.1.0
 *
 * @return int Excerpt 字数.
 */
function kmax_excerpt_length(): int {
	return 62;
}
add_filter( 'excerpt_length', 'kmax_excerpt_length' );

/**
 * 设置 excerpt 后缀.
 *
 * @since 0.1.0
 *
 * @return string Excerpt 后缀字符串.
 */
function kmax_excerpt_more(): string {
	return '...';
}
add_filter( 'excerpt_more', 'kmax_excerpt_more' );

/**
 * 自动创建归档页面并添加到导航菜单.
 *
 * @since 0.2.0
 */
function kmax_auto_setup_archive_pages(): void {
	$pages = array(
		array(
			'title'    => '全部文章',
			'template' => 'template-articles.php',
			'slug'     => 'articles',
		),
		array(
			'title'    => '全部分类',
			'template' => 'template-categories.php',
			'slug'     => 'categories',
		),
		array(
			'title'    => '全部标签',
			'template' => 'template-tags.php',
			'slug'     => 'tags',
		),
	);

	$page_ids = array();

	foreach ( $pages as $page ) {
		$existing = get_posts(
			array(
				'name'        => $page['slug'],
				'post_type'   => 'page',
				'post_status' => 'any',
				'numberposts' => 1,
			)
		);
		if ( $existing ) {
			$page_ids[] = (int) $existing[0]->ID;
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_title'   => $page['title'],
				'post_name'    => $page['slug'],
				'post_content' => '',
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'meta_input'   => array( '_wp_page_template' => $page['template'] ),
			)
		);

		if ( ! is_wp_error( $page_id ) ) {
			$page_ids[] = $page_id;
		}
	}

	$menu_name     = 'Primary Menu';
	$existing_menu = wp_get_nav_menu_object( $menu_name );

	if ( $existing_menu ) {
		$menu_id = (int) $existing_menu->term_id;
	} elseif ( ! empty( $page_ids ) ) {
		$menu_id = wp_create_nav_menu( $menu_name );
		if ( is_wp_error( $menu_id ) || ! $menu_id ) {
			return;
		}
	} else {
		return;
	}

	foreach ( $page_ids as $page_id ) {
		$menu_items     = wp_get_nav_menu_items( $menu_id );
		$already_exists = false;
		foreach ( $menu_items as $item ) {
			if ( $page_id === (int) $item->object_id && 'page' === $item->object ) {
				$already_exists = true;
				break;
			}
		}
		if ( $already_exists ) {
			continue;
		}
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-object-id' => $page_id,
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-title'     => get_the_title( $page_id ),
			)
		);
	}

	// 只在 primary 位置没有绑定时才设置，避免覆盖用户已有的自定义菜单.
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	if ( empty( $locations['primary'] ) ) {
		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}
}
add_action( 'after_switch_theme', 'kmax_auto_setup_archive_pages' );

/**
 * 注册 Widget 区域.
 *
 * @since 0.3.18
 */
function kmax_widgets_init(): void {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'kmax' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Widget 将追加在默认侧边栏内容之后，不会替换默认内容。', 'kmax' ),
			'before_widget' => '<section class="widget-card widget-pad">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer Navigation', 'kmax' ),
			'id'            => 'footer-nav',
			'description'   => esc_html__( 'Add navigation links for the footer.', 'kmax' ),
			'before_widget' => '<div class="footer-links">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer Links', 'kmax' ),
			'id'            => 'footer-links',
			'description'   => esc_html__( 'Add友情链接 for the footer.', 'kmax' ),
			'before_widget' => '<div class="footer-links">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="footer-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'kmax_widgets_init' );

/**
 * 隐藏 Wordfence 防火墙规则更新失败的后台通知
 *
 * @since 0.4.6
 */
function kmax_hide_wordfence_waf_notice() {
	$screen = get_current_screen();
	if ( ! $screen || 'toplevel_page_wordfence' !== $screen->id ) {
		return;
	}
	echo '<script>
	document.addEventListener("DOMContentLoaded", function() {
		function hideWfNotice() {
			document.querySelectorAll(".wf-notice, [class*=notice]").forEach(function(el) {
				if (el.textContent.indexOf("最后一次规则更新不成功") !== -1 ||
					el.textContent.indexOf("last rule update was unsuccessful") !== -1) {
					el.style.display = "none";
				}
			});
		}
		hideWfNotice();
		setTimeout(hideWfNotice, 3000);
	});
	</script>';
}
add_action( 'admin_footer', 'kmax_hide_wordfence_waf_notice' );
