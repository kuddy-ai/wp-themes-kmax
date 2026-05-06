<?php
/**
 * 404 错误页面模板
 *
 * 当访问不存在的页面时显示此模板。
 *
 * @package KMAX
 * @since 0.1.0
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

get_header(); ?>
<main id="main-content" class="wrap layout">
	<section class="page-shell">
		<h1 class="single-title">404</h1>
		<p>页面不存在，可能已经迁移或删除。</p>
		<a class="read-more" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '返回首页 →', 'kmax' ); ?></a>
	</section>
	<?php get_sidebar(); ?>
</main>
<?php get_footer(); ?>
