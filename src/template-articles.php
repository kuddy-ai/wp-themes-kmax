<?php
/**
 * Template Name: 全部文章
 *
 * 全部文章页面模板，显示所有文章的索引列表。
 *
 * @package KMAX
 * @since 0.2.0
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

get_header();

$posts_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => -1,
		'ignore_sticky_posts' => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	)
);
?>
<main id="main-content" class="site-content">
	<div class="wrap">
		<div class="archive-page">
			<h1 class="archive-title">全部文章</h1>
			<div class="article-index-list">
				<?php
				while ( $posts_query->have_posts() ) :
					$posts_query->the_post();
					?>
					<a class="article-index-item tone-<?php echo esc_attr( kmax_post_category_tone( get_the_ID() ) ); ?>" href="<?php the_permalink(); ?>">
						<span class="article-index-icon iconify" data-icon="<?php echo esc_attr( kmax_category_icon( kmax_category_label( get_the_ID() ) ) ); ?>" aria-hidden="true"></span>
						<span class="article-index-copy">
							<strong><?php echo esc_html( get_the_title() ); ?></strong>
							<span>
								<?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?>
								<b><?php echo esc_html( kmax_category_label( get_the_ID() ) ); ?></b>
								<?php echo esc_html( kmax_reading_count( get_the_ID() ) ); ?> 阅读
							</span>
						</span>
					</a>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</div>
</main>
<?php get_footer(); ?>
