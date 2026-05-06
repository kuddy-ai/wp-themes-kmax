<?php
/**
 * 主页/文章列表模板
 *
 * 显示博客首页或最新文章列表。
 *
 * @package KMAX
 * @since 0.1.0
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

get_header(); ?>
<main id="main-content" class="wrap layout">
	<section>
		<h1 class="section-title"><?php echo esc_html( is_home() ? '最新文章' : wp_get_document_title() ); ?></h1>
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
				<h2>暂无内容</h2>
				<p>还没有找到对应文章。</p>
			</section>
		<?php endif; ?>
	</section>
	<?php get_sidebar(); ?>
</main>
<?php get_footer(); ?>
