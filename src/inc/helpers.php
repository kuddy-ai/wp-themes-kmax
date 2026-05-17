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
 * 优先根据文章内容识别技术语言配色，其次使用分类配色.
 *
 * @param int $post_id 文章 ID，默认为当前文章.
 *
 * @since 0.1.0
 * @since 0.3.5 新增技术语言配色优先逻辑.
 *
 * @return string 色调名称.
 */
function kmax_post_category_tone( int $post_id = 0 ): string {
	// 优先使用技术语言配色.
	$tech_tone = kmax_detect_technology_tone( $post_id );
	if ( null !== $tech_tone ) {
		return $tech_tone;
	}

	// 回退到分类配色.
	return kmax_category_tone( kmax_category_label( $post_id ) );
}

/**
 * 获取文章缩略图的关键词文字.
 *
 * 优先级：自定义字段 > 标签 > 标题 > 分类名称.
 *
 * @param int $post_id 文章 ID，默认为当前文章.
 *
 * @since 0.1.0
 * @since 0.3.5 新增标签优先提取逻辑.
 *
 * @return string 缩略图关键词.
 */
function kmax_thumb_word( int $post_id = 0 ): string {
	$actual_id = 0 !== $post_id ? $post_id : get_the_ID();

	// 1. 优先使用手动指定的封面关键词.
	$keyword = get_post_meta( $actual_id, '_kmax_cover_keyword', true );
	if ( is_string( $keyword ) && '' !== trim( $keyword ) ) {
		return $keyword;
	}

	$tech_keywords = kmax_get_technology_keywords();

	// 2. 从标签提取技术关键词（优先）.
	$tags = get_the_tags( $actual_id );
	if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
		foreach ( $tags as $tag ) {
			foreach ( $tech_keywords as $needle => $data ) {
				if ( false !== stripos( $tag->name, $needle ) ) {
					return $data['label'];
				}
			}
		}
		// 标签中没有匹配的技术关键词，直接返回首个标签名称.
		return $tags[0]->name;
	}

	// 3. 从标题提取技术关键词.
	$title = get_the_title( $actual_id );
	foreach ( $tech_keywords as $needle => $data ) {
		if ( false !== stripos( $title, $needle ) ) {
			return $data['label'];
		}
	}

	// 4. 默认返回首个分类名称.
	$categories = get_the_category( $actual_id );
	if ( ! empty( $categories ) ) {
		return $categories[0]->name;
	}

	return '技术';
}

/**
 * 获取技术关键词映射表.
 *
 * 包含技术名称、封面文字标签和对应配色.
 *
 * @since 0.3.5
 *
 * @return array 技术关键词映射数组.
 */
function kmax_get_technology_keywords(): array {
	return array(
		// PHP 生态.
		'PHP'        => array(
			'label' => 'PHP',
			'tone'  => 'php',
		),
		'Laravel'    => array(
			'label' => 'Laravel',
			'tone'  => 'php',
		),
		'Symfony'    => array(
			'label' => 'Symfony',
			'tone'  => 'php',
		),
		'WordPress'  => array(
			'label' => 'WP',
			'tone'  => 'php',
		),
		'Drupal'     => array(
			'label' => 'Drupal',
			'tone'  => 'php',
		),
		// Python 生态.
		'Python'     => array(
			'label' => 'Python',
			'tone'  => 'python',
		),
		'Django'     => array(
			'label' => 'Django',
			'tone'  => 'python',
		),
		'Flask'      => array(
			'label' => 'Flask',
			'tone'  => 'python',
		),
		'FastAPI'    => array(
			'label' => 'FastAPI',
			'tone'  => 'python',
		),
		'PyTorch'    => array(
			'label' => 'PyTorch',
			'tone'  => 'python',
		),
		// JavaScript 生态.
		'JavaScript' => array(
			'label' => 'JS',
			'tone'  => 'javascript',
		),
		'Node.js'    => array(
			'label' => 'Node',
			'tone'  => 'javascript',
		),
		'Vue'        => array(
			'label' => 'Vue',
			'tone'  => 'vue',
		),
		'React'      => array(
			'label' => 'React',
			'tone'  => 'react',
		),
		'Angular'    => array(
			'label' => 'Angular',
			'tone'  => 'javascript',
		),
		'Next.js'    => array(
			'label' => 'Next',
			'tone'  => 'react',
		),
		// TypeScript.
		'TypeScript' => array(
			'label' => 'TS',
			'tone'  => 'typescript',
		),
		// Go.
		'Go'         => array(
			'label' => 'Go',
			'tone'  => 'go',
		),
		'Golang'     => array(
			'label' => 'Go',
			'tone'  => 'go',
		),
		// Rust.
		'Rust'       => array(
			'label' => 'Rust',
			'tone'  => 'rust',
		),
		// Java.
		'Java'       => array(
			'label' => 'Java',
			'tone'  => 'java',
		),
		'Spring'     => array(
			'label' => 'Spring',
			'tone'  => 'java',
		),
		// Ruby.
		'Ruby'       => array(
			'label' => 'Ruby',
			'tone'  => 'ruby',
		),
		'Rails'      => array(
			'label' => 'Rails',
			'tone'  => 'ruby',
		),
		// Swift/Kotlin.
		'Swift'      => array(
			'label' => 'Swift',
			'tone'  => 'swift',
		),
		'Kotlin'     => array(
			'label' => 'Kotlin',
			'tone'  => 'kotlin',
		),
		// 数据库.
		'MySQL'      => array(
			'label' => 'MySQL',
			'tone'  => 'mysql',
		),
		'PostgreSQL' => array(
			'label' => 'PG',
			'tone'  => 'postgresql',
		),
		'Redis'      => array(
			'label' => 'Redis',
			'tone'  => 'redis',
		),
		'MongoDB'    => array(
			'label' => 'Mongo',
			'tone'  => 'mongodb',
		),
		'SQLite'     => array(
			'label' => 'SQLite',
			'tone'  => 'mysql',
		),
		// 运维/容器.
		'Docker'     => array(
			'label' => 'Docker',
			'tone'  => 'docker',
		),
		'Kubernetes' => array(
			'label' => 'K8s',
			'tone'  => 'kubernetes',
		),
		'Nginx'      => array(
			'label' => 'Nginx',
			'tone'  => 'nginx',
		),
		'Linux'      => array(
			'label' => 'Linux',
			'tone'  => 'linux',
		),
		'CentOS'     => array(
			'label' => 'Linux',
			'tone'  => 'linux',
		),
		'Ubuntu'     => array(
			'label' => 'Ubuntu',
			'tone'  => 'ubuntu',
		),
		// 云服务.
		'AWS'        => array(
			'label' => 'AWS',
			'tone'  => 'aws',
		),
		'Azure'      => array(
			'label' => 'Azure',
			'tone'  => 'azure',
		),
		'GCP'        => array(
			'label' => 'GCP',
			'tone'  => 'gcp',
		),
		// 其他.
		'Git'        => array(
			'label' => 'Git',
			'tone'  => 'git',
		),
		'API'        => array(
			'label' => 'API',
			'tone'  => 'api',
		),
		'GraphQL'    => array(
			'label' => 'GraphQL',
			'tone'  => 'graphql',
		),
		'SQL'        => array(
			'label' => 'SQL',
			'tone'  => 'mysql',
		),
		'Shell'      => array(
			'label' => 'Shell',
			'tone'  => 'shell',
		),
		'Bash'       => array(
			'label' => 'Bash',
			'tone'  => 'shell',
		),
		'微信'         => array(
			'label' => '微信',
			'tone'  => 'wechat',
		),
		'阿里'         => array(
			'label' => '阿里',
			'tone'  => 'alibaba',
		),
	);
}

/**
 * 从文章内容识别技术语言配色.
 *
 * 优先级：标签 > 标题 > 分类.
 *
 * @param int $post_id 文章 ID，默认为当前文章.
 *
 * @since 0.3.5
 *
 * @return string|null 技术配色名称，未识别时返回 null.
 */
function kmax_detect_technology_tone( int $post_id = 0 ): ?string {
	$actual_id     = 0 !== $post_id ? $post_id : get_the_ID();
	$tech_keywords = kmax_get_technology_keywords();

	// 1. 从标签提取（优先）.
	$tags = get_the_tags( $actual_id );
	if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
		foreach ( $tags as $tag ) {
			foreach ( $tech_keywords as $needle => $data ) {
				if ( false !== stripos( $tag->name, $needle ) ) {
					return $data['tone'];
				}
			}
		}
	}

	// 2. 从标题提取.
	$title = get_the_title( $actual_id );
	foreach ( $tech_keywords as $needle => $data ) {
		if ( false !== stripos( $title, $needle ) ) {
			return $data['tone'];
		}
	}

	// 3. 从分类提取.
	$categories = get_the_category( $actual_id );
	if ( ! empty( $categories ) ) {
		foreach ( $categories as $cat ) {
			foreach ( $tech_keywords as $needle => $data ) {
				if ( false !== stripos( $cat->name, $needle ) ) {
					return $data['tone'];
				}
			}
		}
	}

	return null;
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
 * 确保归档页面存在，缺失时自动创建.
 *
 * @param string $template 模板文件名.
 *
 * @return int|false 页面 ID 或 false.
 *
 * @since 0.3.46
 */
function kmax_ensure_archive_page( string $template ) {
	$template_map = array(
		'template-articles.php'   => array(
			'title' => '全部文章',
			'slug'  => 'articles',
		),
		'template-categories.php' => array(
			'title' => '全部分类',
			'slug'  => 'categories',
		),
		'template-tags.php'       => array(
			'title' => '全部标签',
			'slug'  => 'tags',
		),
	);

	if ( ! isset( $template_map[ $template ] ) ) {
		return false;
	}

	$info    = $template_map[ $template ];
	$page_id = wp_insert_post(
		array(
			'post_title'   => $info['title'],
			'post_name'    => $info['slug'],
			'post_content' => '',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'meta_input'   => array( '_wp_page_template' => $template ),
		)
	);

	return is_wp_error( $page_id ) ? false : $page_id;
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

	if ( ! empty( $query->posts ) ) {
		$link = get_permalink( $query->posts[0] );
	} else {
		$created = kmax_ensure_archive_page( $template );
		if ( $created ) {
			$link = get_permalink( $created );
			wp_cache_delete( $cache_key, 'kmax' );
		} else {
			$link = '' !== $fallback ? $fallback : home_url( '/' );
		}
	}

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
 * 获取站点访问量.
 *
 * 查找顺序：
 *  1. Customizer 手填的 `visit_count`（最高优先级，允许任意字符串，如 "32.6k"）.
 *  2. `kmax_site_views` 过滤器（返回整数或数字字符串即可接管）.
 *  3. Post Views Counter 插件的站点总阅读量 `pvc_get_post_views( 'all' )`.
 *  4. 已装 WP-PostViews 等使用常见 postmeta 的插件时，累加所有文章的真实阅读量.
 *  5. Customizer 开启 `enable_demo_views` 时，基于文章数量生成演示占位值.
 *  6. 否则返回空字符串，侧边栏模板会隐藏访问量卡片.
 *
 * @since 0.3.19
 *
 * @return string 访问量展示字符串（如 '32.6k' 或 '12800'），未启用时返回空字符串.
 */
function kmax_get_visit_count(): string {
	// 1. 用户在 Customizer 里手填的值始终优先.
	$manual = get_theme_mod( 'visit_count', '' );
	if ( '' !== trim( (string) $manual ) ) {
		return (string) $manual;
	}

	/**
	 * 过滤站点总访问量.
	 *
	 * 返回非 null 的整数或数字字符串将覆盖主题内置检测，
	 * 便于接入 WP-Statistics、Statify 等站点级统计插件.
	 *
	 * @since 0.4.0
	 *
	 * @param int|string|null $views 站点访问量，默认 null 表示未接管.
	 */
	$views = apply_filters( 'kmax_site_views', null );

	// 2. Post Views Counter 原生支持站点级聚合查询.
	if ( null === $views && function_exists( 'pvc_get_post_views' ) ) {
		$aggregate = pvc_get_post_views( 'all' );
		if ( is_numeric( $aggregate ) ) {
			$views = (int) $aggregate;
		}
	}

	// 3. 其它以 postmeta 记录阅读量的插件：对所有已发布文章求和（带缓存，避免每次请求重算）.
	if ( null === $views ) {
		$views = kmax_sum_post_views_from_meta();
	}

	// 4. 如果仍然没有真实数据，按主题设置决定是否给演示占位值.
	if ( null === $views || $views <= 0 ) {
		$enable_demo = (bool) get_theme_mod( 'enable_demo_views', true );
		if ( ! $enable_demo ) {
			return '';
		}
		$post_count = (int) wp_count_posts()->publish;
		$views      = max( 0, $post_count ) * 876 + 12800;
	}

	$views = (int) $views;

	return $views >= 1000 ? number_format_i18n( $views / 1000, 1 ) . 'k' : (string) $views;
}

/**
 * 累加所有已发布文章的阅读量 postmeta，用于获取站点级总访问量.
 *
 * 遍历已发布文章，优先读取 Post Views Counter 的 `pvc_get_post_views()`，
 * 其次回退到 `views`（WP-PostViews）、`post_views_count`、`page_views_count`、
 * `_post_views` 等常见 meta key。结果缓存 15 分钟，避免每次加载侧边栏都扫库.
 *
 * @since 0.4.0
 *
 * @return int|null 所有文章阅读量之和；无任何阅读量数据时返回 null.
 */
function kmax_sum_post_views_from_meta(): ?int {
	$cache_key = 'kmax_site_views_total';
	$cached    = wp_cache_get( $cache_key, 'kmax' );
	if ( false !== $cached ) {
		return null === $cached ? null : (int) $cached;
	}

	$post_ids = get_posts(
		array(
			'post_type'        => 'post',
			'post_status'      => 'publish',
			'posts_per_page'   => 500, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- Aggregating site-wide view counts; result is cached for 15 minutes.
			'fields'           => 'ids',
			'suppress_filters' => true,
			'no_found_rows'    => true,
		)
	);

	if ( empty( $post_ids ) ) {
		wp_cache_set( $cache_key, null, 'kmax', 15 * MINUTE_IN_SECONDS );
		return null;
	}

	$total         = 0;
	$has_real_data = false;
	$meta_keys     = array( 'views', 'post_views_count', 'page_views_count', '_post_views' );

	foreach ( $post_ids as $post_id ) {
		$views = null;

		if ( function_exists( 'pvc_get_post_views' ) ) {
			$value = pvc_get_post_views( (int) $post_id );
			if ( is_numeric( $value ) ) {
				$views = (int) $value;
			}
		}

		if ( null === $views ) {
			foreach ( $meta_keys as $meta_key ) {
				$meta_value = get_post_meta( (int) $post_id, $meta_key, true );
				if ( '' !== $meta_value && false !== $meta_value ) {
					$views = (int) $meta_value;
					break;
				}
			}
		}

		if ( null !== $views ) {
			$has_real_data = true;
			$total        += max( 0, $views );
		}
	}

	$result = $has_real_data ? $total : null;

	wp_cache_set( $cache_key, null === $result ? null : $result, 'kmax', 15 * MINUTE_IN_SECONDS );

	return $result;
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
 * 获取文章分享链接.
 *
 * 返回各社交平台的分享 URL 和复制链接操作，供文章详情页渲染分享按钮。
 *
 * @param int $post_id 文章 ID，默认为当前文章.
 *
 * @since 0.4.0
 *
 * @return array 分享平台数组，每项包含 name、icon、url（或 type=copy）.
 */
function kmax_get_share_links( int $post_id = 0 ): array {
	$actual_id = 0 !== $post_id ? $post_id : get_the_ID();
	$permalink = rawurlencode( get_permalink( $actual_id ) );
	$title     = rawurlencode( get_the_title( $actual_id ) );

	return array(
		array(
			'name' => '微信',
			'icon' => 'simple-icons:wechat',
			'type' => 'wechat',
		),
		array(
			'name' => '微博',
			'icon' => 'simple-icons:sinaweibo',
			'url'  => sprintf( 'https://service.weibo.com/share/share.php?url=%s&title=%s', $permalink, $title ),
		),
		array(
			'name' => 'Twitter',
			'icon' => 'simple-icons:x',
			'url'  => sprintf( 'https://twitter.com/intent/tweet?url=%s&text=%s', $permalink, $title ),
		),
		array(
			'name' => 'Telegram',
			'icon' => 'simple-icons:telegram',
			'url'  => sprintf( 'https://t.me/share/url?url=%s&text=%s', $permalink, $title ),
		),
		array(
			'name' => '复制链接',
			'icon' => 'solar:link-linear',
			'type' => 'copy',
		),
	);
}

/**
 * 渲染文章分享按钮.
 *
 * @param int $post_id 文章 ID，默认为当前文章.
 *
 * @since 0.4.0
 */
function kmax_render_share_buttons( int $post_id = 0 ): void {
	$links = kmax_get_share_links( $post_id );
	if ( empty( $links ) ) {
		return;
	}

	$permalink = get_permalink( 0 !== $post_id ? $post_id : get_the_ID() );

	echo '<div class="share-bar">';
	echo '<span class="share-label">' . esc_html__( '分享：', 'kmax' ) . '</span>';
	foreach ( $links as $link ) {
		$is_copy   = isset( $link['type'] ) && 'copy' === $link['type'];
		$is_wechat = isset( $link['type'] ) && 'wechat' === $link['type'];

		if ( $is_copy ) {
			printf(
				'<button type="button" class="share-btn" data-type="copy" data-url="%s" aria-label="%s"><span class="iconify" data-icon="%s" aria-hidden="true"></span><span>%s</span></button>',
				esc_url( $permalink ),
				esc_attr( $link['name'] ),
				esc_attr( $link['icon'] ),
				esc_html( $link['name'] )
			);
		} elseif ( $is_wechat ) {
			printf(
				'<button type="button" class="share-btn" data-type="wechat" data-url="%s" aria-label="%s"><span class="iconify" data-icon="%s" aria-hidden="true"></span><span>%s</span></button>',
				esc_url( $permalink ),
				esc_attr( $link['name'] ),
				esc_attr( $link['icon'] ),
				esc_html( $link['name'] )
			);
		} else {
			printf(
				'<a class="share-btn" href="%s" target="_blank" rel="noopener noreferrer" aria-label="%s"><span class="iconify" data-icon="%s" aria-hidden="true"></span><span>%s</span></a>',
				esc_url( $link['url'] ),
				esc_attr( $link['name'] ),
				esc_attr( $link['icon'] ),
				esc_html( $link['name'] )
			);
		}
	}
	echo '</div>';
}

/**
 * 获取主题版本号.
 *
 * @since 0.3.66
 *
 * @return string 主题版本号.
 */
function kmax_get_theme_version(): string {
	$theme = wp_get_theme();
	return $theme->get( 'Version' );
}

/**
 * 获取最近热文（按阅读量排序）.
 *
 * 优先获取最近 30 天内发布的文章，不足时补充历史文章。
 * 使用 transient 缓存查询结果，文章更新时自动刷新缓存。
 *
 * @since 0.3.66
 *
 * @return WP_Query 文章查询对象.
 */
function kmax_get_popular_posts(): WP_Query {
	$cache_key      = 'kmax_popular_posts';
	$cached_ids     = get_transient( $cache_key );
	$posts_per_page = 5;

	// 有缓存时直接返回.
	if ( false !== $cached_ids && is_array( $cached_ids ) && ! empty( $cached_ids ) ) {
		return new WP_Query(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => $posts_per_page,
				'post__in'            => $cached_ids,
				'orderby'             => 'post__in',
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
	}

	// 查询最近 1 个月内创建的文章，按阅读量排序.
	$all_posts = get_posts(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $posts_per_page,
			'date_query'          => array(
				array(
					'after'     => gmdate( 'Y-m-d', strtotime( '-1 month' ) ),
					'inclusive' => true,
				),
			),
			'ignore_sticky_posts' => true,
			'meta_key'            => 'views', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Sorting by views; cached for 6 hours.
			'orderby'             => 'meta_value_num',
			'order'               => 'DESC',
			'suppress_filters'    => true,
			'no_found_rows'       => true,
		)
	);

	// 无近期阅读量数据时回退到全站阅读量最高的文章.
	if ( empty( $all_posts ) ) {
		$all_posts = get_posts(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => $posts_per_page,
				'ignore_sticky_posts' => true,
				'meta_key'            => 'views', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_compare'        => 'EXISTS',
				'orderby'             => 'meta_value_num',
				'order'               => 'DESC',
				'suppress_filters'    => true,
				'no_found_rows'       => true,
			)
		);
	}

	// 全站无阅读量数据时回退到最近 1 个月最新发布的文章.
	if ( empty( $all_posts ) ) {
		$all_posts = get_posts(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => $posts_per_page,
				'date_query'          => array(
					array(
						'after'     => gmdate( 'Y-m-d', strtotime( '-1 month' ) ),
						'inclusive' => true,
					),
				),
				'ignore_sticky_posts' => true,
				'orderby'             => 'date',
				'order'               => 'DESC',
				'suppress_filters'    => true,
				'no_found_rows'       => true,
			)
		);
	}

	// 缓存文章 ID，有效期 6 小时.
	$post_ids = array_map( 'intval', wp_list_pluck( $all_posts, 'ID' ) );
	set_transient( $cache_key, $post_ids, 6 * HOUR_IN_SECONDS );

	return new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $posts_per_page,
			'post__in'            => $post_ids,
			'orderby'             => 'post__in',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}

/**
 * 清除最近热文缓存.
 *
 * @since 0.3.66
 */
function kmax_clear_popular_posts_cache(): void {
	delete_transient( 'kmax_popular_posts' );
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
	add_action( 'save_post', 'kmax_clear_site_views_cache' );
	add_action( 'save_post', 'kmax_clear_popular_posts_cache' );
	add_action( 'deleted_post', 'kmax_clear_popular_posts_cache' );
	add_action( 'deleted_post', 'kmax_clear_site_views_cache' );
}

/**
 * 清除站点访问量缓存.
 *
 * 文章发布、更新或删除后立即让缓存失效，避免访问量长时间不变.
 *
 * @since 0.4.0
 */
function kmax_clear_site_views_cache(): void {
	wp_cache_delete( 'kmax_site_views_total', 'kmax' );
}
