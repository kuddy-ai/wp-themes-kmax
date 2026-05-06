<?php
/**
 * 搜索结果页面模板
 *
 * 显示搜索关键词匹配的文章列表。
 *
 * @package KMAX
 * @since 0.1.0
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

get_header(); ?>
<main id="main-content" class="wrap layout">
	<section>
		<h1 class="section-title">搜索：<?php echo esc_html( get_search_query() ); ?></h1>
		<?php if ( have_posts() ) : ?>
			<div class="post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<?php get_template_part( 'template-parts/post-card' ); ?>
				<?php endwhile; ?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 2,
					'prev_text' => '上一页',
					'next_text' => '下一页',
				)
			);
			?>
		<?php else : ?>
			<section class="page-shell">
				<h2>没有找到结果</h2>
				<?php get_search_form(); ?>
			</section>
		<?php endif; ?>
	</section>
	<?php get_sidebar(); ?>
</main>
<?php get_footer(); ?>
