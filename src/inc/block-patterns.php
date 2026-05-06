<?php
/**
 * Block Patterns 模块
 *
 * 注册自定义 Block Patterns 供编辑器使用。
 *
 * @package KMAX
 * @since 0.3.27
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册自定义 Block Patterns.
 *
 * @since 0.3.27
 */
function kmax_register_block_patterns(): void {
	// 文章卡片 Pattern.
	register_block_pattern(
		'kmax/article-card',
		array(
			'title'       => __( 'KMAX 文章卡片', 'kmax' ),
			'description' => __( '带有分类标签和缩略图的文章卡片样式。', 'kmax' ),
			'categories'  => array( 'posts' ),
			'content'     => '<!-- wp:group {"className":"article-card","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group article-card">
	<!-- wp:post-title {"level":3,"className":"card-title"} /-->
	<!-- wp:post-excerpt {"className":"card-excerpt"} /-->
	<!-- wp:group {"className":"card-meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group card-meta">
		<!-- wp:post-date {"format":"Y-m-d","className":"meta-date"} /-->
		<!-- wp:post-terms {"term":"category","className":"meta-category"} /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->',
		)
	);

	// 侧边栏信息卡片 Pattern.
	register_block_pattern(
		'kmax/sidebar-info-card',
		array(
			'title'       => __( 'KMAX 侧边栏信息卡片', 'kmax' ),
			'description' => __( '适用于侧边栏的信息展示卡片。', 'kmax' ),
			'categories'  => array( 'sidebar' ),
			'content'     => '<!-- wp:group {"className":"sidebar-card","style":{"border":{"radius":"8px"}}} -->
<div class="wp-block-group sidebar-card" style="border-radius:8px">
	<!-- wp:heading {"level":3,"className":"sidebar-title"} -->
	<h3 class="sidebar-title">' . esc_html__( '信息', 'kmax' ) . '</h3>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"className":"sidebar-content"} -->
	<p class="sidebar-content">' . esc_html__( '这里是信息卡片的描述内容。', 'kmax' ) . '</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->',
		)
	);

	// 统计卡片 Pattern.
	register_block_pattern(
		'kmax/stats-card',
		array(
			'title'       => __( 'KMAX 统计卡片', 'kmax' ),
			'description' => __( '展示文章、分类、标签数量的统计卡片。', 'kmax' ),
			'categories'  => array( 'sidebar' ),
			'content'     => '<!-- wp:group {"className":"stats-card","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group stats-card">
	<!-- wp:paragraph {"className":"stat-item"} -->
	<p class="stat-item"><strong>' . esc_html__( '文章', 'kmax' ) . '</strong> <span>' . esc_html__( '篇', 'kmax' ) . '</span></p>
	<!-- /wp:paragraph -->
	<!-- wp:paragraph {"className":"stat-item"} -->
	<p class="stat-item"><strong>' . esc_html__( '分类', 'kmax' ) . '</strong> <span>' . esc_html__( '个', 'kmax' ) . '</span></p>
	<!-- /wp:paragraph -->
	<!-- wp:paragraph {"className":"stat-item"} -->
	<p class="stat-item"><strong>' . esc_html__( '标签', 'kmax' ) . '</strong> <span>' . esc_html__( '个', 'kmax' ) . '</span></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->',
		)
	);
}
add_action( 'init', 'kmax_register_block_patterns' );

/**
 * 注册 Block Pattern 分类.
 *
 * @since 0.3.27
 */
function kmax_register_block_pattern_categories(): void {
	register_block_pattern_category(
		'kmax',
		array(
			'label' => __( 'KMAX 主题', 'kmax' ),
		)
	);

	register_block_pattern_category(
		'sidebar',
		array(
			'label' => __( '侧边栏', 'kmax' ),
		)
	);
}
add_action( 'init', 'kmax_register_block_pattern_categories' );
