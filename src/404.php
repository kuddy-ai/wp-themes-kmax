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
		<?php
		$recent_posts = new WP_Query(
			array(
				'posts_per_page'      => 6,
				'ignore_sticky_posts' => true,
			)
		);
		?>
		<?php if ( $recent_posts->have_posts() ) : ?>
			<div class="recent-posts-404">
				<h2><?php esc_html_e( '最近发布', 'kmax' ); ?></h2>
				<div class="recent-posts-list">
					<?php
					while ( $recent_posts->have_posts() ) :
						$recent_posts->the_post();
						?>
						<a class="recent-post-item" href="<?php the_permalink(); ?>">
							<span class="recent-post-thumb tone-<?php echo esc_attr( kmax_post_category_tone( get_the_ID() ) ); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'thumbnail', array( 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<span><?php echo esc_html( kmax_thumb_word( get_the_ID() ) ); ?></span>
								<?php endif; ?>
							</span>
							<span class="recent-post-body">
								<strong><?php the_title(); ?></strong>
								<small><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></small>
							</span>
						</a>
					<?php endwhile; ?>
				</div>
			</div>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>
	</section>
	<?php get_sidebar(); ?>
</main>
<?php get_footer(); ?>
