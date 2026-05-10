<?php
/**
 * 辅助函数模块
 *
 * 包含分类标签、缩略图关键词、阅读计数和菜单渲染等辅助函数。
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
 * 判断当前主题是否为赛博紫风格。
 *
 * @since 0.1.0
 *
 * @return bool 是否为 style2 风格。
 */
function kmax_style2(): bool {
	return get_theme_mod( 'theme_style', 'default' ) === 'style2';
}

/**
 * 获取文章的首个分类名称。
 *
 * @param int $post_id 文章 ID，默认为当前文章.
 *
 * @since 0.1.0
 *
 * @return string 分类名称，无分类时返回 '技术'.
 */
function kmax_category_label( int $post_id = 0 ): string {
	$actual_id  = 0 !== $post_id ? $post_id : get_the_ID();
	$categories = get_the_category( $actual_id );
	if ( ! empty( $categories ) ) {
		return $categories[0]->name;
	}
	return '技术';
}

/**
 * 获取分类对应的色调名称.
 *
 * @param string $name 分类名称.
 *
 * @since 0.1.0
 *
 * @return string 色调名称（green、orange、blue 等）.
 */
function kmax_category_tone( string $name ): string {
	$map = array(
		'后端开发'  => 'green',
		'数据库'   => 'orange',
		'云计算'   => 'blue',
		'安全'    => 'lime',
		'开发工具'  => 'cyan',
		'前端开发'  => 'sky',
		'Linux' => 'green',
	);

	return $map[ $name ] ?? 'green';
}

/**
 * 获取分类对应的图标名称.
 *
 * @param string $name 分类名称.
 *
 * @since 0.1.0
 *
 * @return string Iconify 图标名称.
 */
function kmax_category_icon( string $name ): string {
	$keywords = array(
		'后端'        => 'solar:server-square-linear',
		'前端'        => 'solar:code-square-linear',
		'数据库'       => 'solar:database-linear',
		'MySQL'     => 'solar:database-linear',
		'Redis'     => 'solar:database-linear',
		'云'         => 'solar:cloud-linear',
		'安全'        => 'solar:shield-check-linear',
		'工具'        => 'solar:widget-linear',
		'Linux'     => 'simple-icons:linux',
		'Nginx'     => 'simple-icons:nginx',
		'Docker'    => 'simple-icons:docker',
		'Python'    => 'simple-icons:python',
		'PHP'       => 'simple-icons:php',
		'React'     => 'simple-icons:react',
		'WordPress' => 'simple-icons:wordpress',
		'教程'        => 'solar:notebook-linear',
		'运维'        => 'solar:settings-linear',
	);

	foreach ( $keywords as $keyword => $icon ) {
		if ( false !== stripos( $name, $keyword ) ) {
			return $icon;
		}
	}

	return 'solar:folder-with-files-linear';
}

/**
 * 获取文章分类对应的色调名称.
 *
 * @param int $post_id 文章 ID，默认为当前文章.
 *
 * @since 0.1.0
 *
 * @return string 色调名称.
 */
function kmax_post_category_tone( int $post_id = 0 ): string {
	return kmax_category_tone( kmax_category_label( $post_id ) );
}

/**
 * 获取文章缩略图的关键词文字.
 *
 * @param int $post_id 文章 ID，默认为当前文章.
 *
 * @since 0.1.0
 *
 * @return string 缩略图关键词.
 */
function kmax_thumb_word( int $post_id = 0 ): string {
	$actual_id = 0 !== $post_id ? $post_id : get_the_ID();
	$keyword   = get_post_meta( $actual_id, '_kmax_cover_keyword', true );
	if ( is_string( $keyword ) && '' !== trim( $keyword ) ) {
		return $keyword;
	}

	$text = get_the_title( $actual_id );
	$map  = array(
		'Django' => 'django',
		'MySQL'  => 'MySQL',
		'Redis'  => 'redis',
		'Python' => 'Python',
		'CentOS' => 'Linux',
		'centOS' => 'Linux',
		'PHP'    => 'PHP',
		'微信'     => 'API',
	);
	foreach ( $map as $needle => $label ) {
		if ( false !== stripos( $text, $needle ) ) {
			return $label;
		}
	}
	return 'WEB';
}

/**
 * 获取文章阅读计数.
 *
 * 查找顺序：
 *  1. `kmax_post_views` 过滤器（供第三方插件或自定义代码直接返回数值，null 表示未接管）.
 *  2. Post Views Counter 插件的 `pvc_get_post_views()` 模板函数.
 *  3. WP-PostViews 插件的 `views` postmeta.
 *  4. 其它常见阅读量 meta key（`post_views_count`、`page_views_count`、`_post_views`）.
 *  5. 如果主题设置 `enable_demo_views` 打开（默认），回退到演示用随机占位值；关闭后返回 '0'.
 *
 * @param int $post_id 文章 ID，默认为当前文章.
 *
 * @since 0.1.0
 *
 * @return string 阅读计数字符串（如 '620' 或 '1.2k'）.
 */
function kmax_reading_count( int $post_id = 0 ): string {
	$post_id = absint( 0 !== $post_id ? $post_id : (int) get_the_ID() );

	/**
	 * 过滤文章阅读计数.
	 *
	 * 返回非 null 的整数值将覆盖主题内置检测，便于接入自定义计数来源.
	 *
	 * @since 0.4.0
	 *
	 * @param int|null $views   阅读计数，默认 null 表示未接管.
	 * @param int      $post_id 文章 ID.
	 */
	$views = apply_filters( 'kmax_post_views', null, $post_id );

	if ( null === $views && function_exists( 'pvc_get_post_views' ) ) {
		$views = (int) pvc_get_post_views( $post_id );
	}

	if ( null === $views ) {
		$meta_keys = array( 'views', 'post_views_count', 'page_views_count', '_post_views' );
		foreach ( $meta_keys as $meta_key ) {
			$meta_value = get_post_meta( $post_id, $meta_key, true );
			if ( '' !== $meta_value && false !== $meta_value ) {
				$views = (int) $meta_value;
				break;
			}
		}
	}

	if ( null === $views ) {
		$enable_demo = (bool) get_theme_mod( 'enable_demo_views', true );
		if ( $enable_demo ) {
			$views = 620 + ( $post_id * 37 ) % 900;
		} else {
			$views = 0;
		}
	}

	$views = max( 0, (int) $views );

	return $views >= 1000 ? number_format_i18n( $views / 1000, 1 ) . 'k' : (string) $views;
}

/**
 * 获取热门分类列表.
 *
 * @since 0.1.0
 *
 * @return array 分类对象数组.
 */
function kmax_category_counts(): array {
	return get_categories(
		array(
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 7,
			'hide_empty' => true,
		)
	);
}

/**
 * 根据模板文件名获取页面链接.
 *
 * @param string $template 模板文件名.
 * @param string $fallback 回退 URL，默认为首页.
 *
 * @since 0.2.0
 *
 * @return string 页面链接或回退 URL.
 */
function kmax_page_link_by_template( string $template, string $fallback = '' ): string {
	$cache_key   = 'kmax_page_link_' . sanitize_key( $template );
	$cached_link = wp_cache_get( $cache_key, 'kmax' );

	if ( false !== $cached_link ) {
		return $cached_link;
	}

	$query = new WP_Query(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Cached query for page template lookup, limited to 1 result.
				array(
					'key'   => '_wp_page_template',
					'value' => $template,
				),
			),
			'fields'         => 'ids',
		)
	);

	$link = ! empty( $query->posts ) ? get_permalink( $query->posts[0] ) : ( '' !== $fallback ? $fallback : home_url( '/' ) );

	wp_cache_set( $cache_key, $link, 'kmax', 12 * HOUR_IN_SECONDS );

	return $link;
}

/**
 * 渲染指定 ID 的导航菜单.
 *
 * @param int    $menu_id    菜单 ID.
 * @param string $menu_class 菜单 CSS 类名.
 *
 * @since 0.1.0
 */
function kmax_render_menu( int $menu_id, string $menu_class = '' ): void {
	if ( empty( $menu_id ) ) {
		echo '<div class="' . esc_attr( $menu_class ) . '"><span class="muted">请在 外观 → 自定义 中选择菜单。</span></div>';
		return;
	}
	$menus = wp_get_nav_menus();
	foreach ( $menus as $menu ) {
		if ( (int) $menu_id === (int) $menu->term_id ) {
			wp_nav_menu(
				array(
					'menu'        => $menu_id,
					'container'   => false,
					'menu_class'  => $menu_class,
					'fallback_cb' => false,
				)
			);
			return;
		}
	}

	echo '<div class="' . esc_attr( $menu_class ) . '"><span class="muted">所选菜单不存在，请重新选择。</span></div>';
}

/**
 * 获取品牌名称设置值.
 *
 * @since 0.1.0
 *
 * @return string 品牌名称.
 */
function kmax_get_brand_name(): string {
	return get_theme_mod( 'brand_name', 'Geek' );
}

/**
 * 获取品牌描述设置值.
 *
 * @since 0.1.0
 *
 * @return string 品牌描述.
 */
function kmax_get_brand_description(): string {
	return get_theme_mod( 'brand_description', '热爱技术、拥抱开源，构建更好的开发者社区。' );
}

/**
 * 获取侧边栏个人简介设置值.
 *
 * @since 0.1.0
 *
 * @return string 个人简介.
 */
function kmax_get_sidebar_bio(): string {
	return get_theme_mod( 'sidebar_bio', '专注于后端开发、云计算与系统设计，记录技术成长，分享实战经验。' );
}

/**
 * 获取访问量设置值.
 *
 * @since 0.3.19
 *
 * @return string 访问量，未设置时返回空字符串.
 */
function kmax_get_visit_count(): string {
	return get_theme_mod( 'visit_count', '' );
}

/**
 * 获取 ICP 备案号.
 *
 * @since 0.1.0
 *
 * @return string ICP 备案号，未设置时返回空字符串.
 */
function kmax_get_icp_number(): string {
	$theme_icp = get_theme_mod( 'icp_number', '' );
	if ( ! empty( $theme_icp ) ) {
		return $theme_icp;
	}

	return get_option( 'zh_cn_l10n_icp_num', '' );
}

/**
 * 清除页面模板链接缓存.
 *
 * @param int $post_id 更新的文章/页面 ID.
 *
 * @since 0.3.5
 */
function kmax_clear_page_link_cache( int $post_id ): void {
	if ( 'page' !== get_post_type( $post_id ) ) {
		return;
	}

	$template = get_post_meta( $post_id, '_wp_page_template', true );
	if ( $template ) {
		wp_cache_delete( 'kmax_page_link_' . sanitize_key( $template ), 'kmax' );
	}
}

// Register hook only in non-testing environment (Brain\Monkey needs Patchwork to run first).
if ( ! defined( 'KMAX_TESTING' ) || ! KMAX_TESTING ) {
	add_action( 'save_post_page', 'kmax_clear_page_link_cache' );
}
