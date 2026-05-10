<?php
/**
 * 文章目录模板部分
 *
 * 从文章内容中提取 h2/h3 标题生成目录导航。
 *
 * @package KMAX
 * @since 0.2.0
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 通过 the_content 过滤器处理内容，确保 Markdown 插件（如 Markup Markdown）
// 将 Markdown 语法转换为 HTML 后再提取标题，保证 TOC 在 Markdown 插件下同样生效.
$content   = apply_filters( 'the_content', get_the_content() );
$toc_items = array();

// Extract h2/h3 headings.
preg_match_all( '/<h([23])([^>]*)>(.*?)<\/h[23]>/is', $content, $matches, PREG_SET_ORDER );

if ( empty( $matches ) ) {
	return;
}

foreach ( $matches as $match ) {
	$level     = (int) $match[1];
	$attrs     = $match[2];
	$toc_title = wp_strip_all_tags( $match[3] );

	// Try to get existing id from heading.
	preg_match( '/id=["\']([^"\']+)["\']/', $attrs, $id_match );
	$toc_id = ! empty( $id_match[1] ) ? $id_match[1] : sanitize_title( $toc_title );

	$toc_items[] = array(
		'level' => $level,
		'title' => $toc_title,
		'id'    => $toc_id,
	);
}
?>
<section class="toc-widget">
	<div class="toc-header">
		<h4>文章目录</h4>
		<button class="toc-toggle" aria-label="切换目录"></button>
	</div>
	<nav class="toc-nav">
		<ol class="toc-list">
			<?php foreach ( $toc_items as $item ) : ?>
				<li class="toc-item toc-level-<?php echo esc_attr( $item['level'] ); ?>">
					<a href="#<?php echo esc_attr( $item['id'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a>
				</li>
			<?php endforeach; ?>
		</ol>
	</nav>
</section>
