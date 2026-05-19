<?php
/**
 * 单篇文章模板
 *
 * 显示文章详情、面包屑导航、作者信息、相关文章等。
 *
 * @package KMAX
 * @since 0.1.0
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

get_header(); ?>
<main id="main-content" class="wrap layout">
	<section class="single-main">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<?php
			$current_post_id = get_the_ID();
			$categories      = get_the_category( $current_post_id );
			$category        = ! empty( $categories ) ? $categories[0] : null;
			$tags_result     = get_the_tags( $current_post_id );
			$post_tags       = false !== $tags_result ? $tags_result : array();
			$content         = apply_filters( 'the_content', get_the_content() );
			$content         = kmax_add_heading_ids( $content );
			$plain_content   = wp_strip_all_tags( $content );
			$char_count      = kmax_get_char_count( $plain_content );
			$reading_minutes = kmax_estimate_reading_minutes( $plain_content );
			$previous_post   = get_previous_post();
			$next_post       = get_next_post();
			?>
			<article <?php post_class( 'single-shell' ); ?>>
				<nav class="single-breadcrumb" aria-label="<?php esc_attr_e( '当前位置', 'kmax' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '首页', 'kmax' ); ?></a>
					<span>></span>
					<span><?php esc_html_e( '文章', 'kmax' ); ?></span>
					<?php if ( $category ) : ?>
						<span>></span>
						<a href="<?php echo esc_url( get_category_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a>
					<?php endif; ?>
					<span>></span>
					<span><?php echo esc_html( get_the_title() ); ?></span>
				</nav>
				<div class="single-meta">
					<span class="meta-status"><?php echo esc_html( $category ? $category->name : kmax_category_label( $current_post_id ) ); ?></span>
					<span class="meta-date"><span class="iconify" data-icon="solar:calendar-linear" aria-hidden="true"></span><?php esc_html_e( '发布', 'kmax' ); ?> <?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></span>
					<span class="meta-views"><span class="iconify" data-icon="solar:eye-linear" aria-hidden="true"></span><?php echo esc_html( kmax_reading_count( $current_post_id ) ); ?><?php esc_html_e( '阅读', 'kmax' ); ?></span>
					<span class="meta-time"><span class="iconify" data-icon="solar:clock-circle-linear" aria-hidden="true"></span><?php esc_html_e( '约', 'kmax' ); ?> <?php echo esc_html( $reading_minutes ); ?><?php esc_html_e( '分钟阅读', 'kmax' ); ?></span>
					<?php if ( kmax_is_prompt_accessible( $post ) ) : ?>
						<span class="meta-ai"><a href="<?php echo esc_url( trailingslashit( get_permalink( $post ) ) . 'prompt/' ); ?>" title="<?php esc_attr_e( 'AI 友好版本', 'kmax' ); ?>">AI Prompt</a></span>
					<?php endif; ?>
				</div>
				<h1 class="single-title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="single-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<div class="entry-content">
					<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<div class="single-footer-meta">
					<span><?php esc_html_e( '标签：', 'kmax' ); ?></span>
					<?php if ( ! empty( $post_tags ) ) : ?>
						<?php foreach ( $post_tags as $post_tag ) : ?>
							<a href="<?php echo esc_url( get_tag_link( $post_tag ) ); ?>"><?php echo esc_html( $post_tag->name ); ?></a>
						<?php endforeach; ?>
					<?php else : ?>
						<span><?php esc_html_e( '暂无标签', 'kmax' ); ?></span>
					<?php endif; ?>
				</div>
				<?php kmax_render_share_buttons( $current_post_id ); ?>
				<?php
					wp_link_pages(
						array(
							'before'         => '<div class="page-links">' . esc_html__( '分页：', 'kmax' ),
							'after'          => '</div>',
							'link_before'    => '<span class="page-link">',
							'link_after'     => '</span>',
							'next_or_number' => 'number',
							'separator'      => ' ',
						)
					);
				?>
			</article>
			<?php if ( $previous_post || $next_post ) : ?>
				<nav class="single-post-nav" aria-label="<?php esc_attr_e( '文章导航', 'kmax' ); ?>">
					<?php if ( $previous_post ) : ?>
						<a class="single-post-nav-card" href="<?php echo esc_url( get_permalink( $previous_post ) ); ?>">
							<span><?php esc_html_e( '上一篇', 'kmax' ); ?></span>
							<strong><?php echo esc_html( get_the_title( $previous_post ) ); ?></strong>
						</a>
					<?php endif; ?>
					<?php if ( $next_post ) : ?>
						<a class="single-post-nav-card is-next" href="<?php echo esc_url( get_permalink( $next_post ) ); ?>">
							<span><?php esc_html_e( '下一篇', 'kmax' ); ?></span>
							<strong><?php echo esc_html( get_the_title( $next_post ) ); ?></strong>
						</a>
					<?php endif; ?>
				</nav>
			<?php endif; ?>
			<?php
			if ( comments_open() || get_comments_number() ) {
				comments_template();}
			?>
		<?php endwhile; ?>
	</section>
	<aside class="single-sidebar">
		<?php get_template_part( 'template-parts/toc' ); ?>
		<?php
		$author_id    = (int) get_the_author_meta( 'ID' );
		$related_args = array(
			'post__not_in'        => array( get_the_ID() ),
			'posts_per_page'      => 4,
			'ignore_sticky_posts' => true,
		);
		if ( $category ) {
			$related_args['cat'] = $category->term_id;
		}
		$related_posts = new WP_Query( $related_args );
		?>
		<section class="single-side-card article-facts">
			<h3><?php esc_html_e( '文章信息', 'kmax' ); ?></h3>
			<dl>
				<div><dt><?php esc_html_e( '发布于', 'kmax' ); ?></dt><dd><?php echo esc_html( get_the_date( 'Y-m-d H:i' ) ); ?></dd></div>
				<div><dt><?php esc_html_e( '最后更新', 'kmax' ); ?></dt><dd><?php echo esc_html( get_the_modified_date( 'Y-m-d H:i' ) ); ?></dd></div>
				<div><dt><?php esc_html_e( '字数统计', 'kmax' ); ?></dt><dd><?php esc_html_e( '约', 'kmax' ); ?> <?php echo esc_html( number_format_i18n( $char_count ) ); ?><?php esc_html_e( '字', 'kmax' ); ?></dd></div>
				<div><dt><?php esc_html_e( '阅读时长', 'kmax' ); ?></dt><dd><?php echo esc_html( $reading_minutes ); ?><?php esc_html_e( '分钟', 'kmax' ); ?></dd></div>
				<div><dt><?php esc_html_e( '分类', 'kmax' ); ?></dt><dd><?php echo esc_html( $category ? $category->name : kmax_category_label() ); ?></dd></div>
			</dl>
		</section>
		<section class="single-side-card author-card">
			<h3><?php esc_html_e( '作者', 'kmax' ); ?></h3>
			<div class="author-card-head">
				<?php echo get_avatar( $author_id, 64 ); ?>
				<div>
					<strong><?php echo esc_html( get_the_author() ); ?></strong>
					<p><?php echo esc_html( kmax_get_sidebar_bio() ); ?></p>
				</div>
			</div>
			<div class="author-stats">
				<span><strong><?php echo esc_html( count_user_posts( $author_id ) ); ?></strong><?php esc_html_e( '文章', 'kmax' ); ?></span>
				<span><strong><?php echo esc_html( kmax_reading_count( $current_post_id ) ); ?></strong>阅读</span>
				<span><strong><?php echo esc_html( number_format_i18n( get_comments_number( $current_post_id ) ) ); ?></strong><?php esc_html_e( '评论', 'kmax' ); ?></span>
			</div>
			<a class="author-home-link" href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>"><?php esc_html_e( '查看作者主页', 'kmax' ); ?></a>
		</section>
		<?php
		$popular = kmax_get_popular_posts();
		if ( $popular->have_posts() ) :
			?>
			<section class="single-side-card hot-posts-card">
				<h3><?php esc_html_e( '最近热文', 'kmax' ); ?></h3>
				<ol class="rank-list">
					<?php
					$i = 1;
					while ( $popular->have_posts() ) :
						$popular->the_post();
						?>
						<li>
							<a class="rank-link" href="<?php the_permalink(); ?>">
								<span class="rank-num"><?php echo esc_html( $i++ ); ?></span>
								<span class="rank-copy">
									<span class="rank-title"><?php the_title(); ?></span>
									<span class="rank-meta"><?php echo esc_html( kmax_reading_count() ); ?><?php esc_html_e( '阅读', 'kmax' ); ?></span>
								</span>
							</a>
						</li>
					<?php endwhile; ?>
				</ol>
			</section>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>
		<?php if ( $related_posts->have_posts() ) : ?>
			<section class="single-side-card related-card">
				<h3><?php esc_html_e( '相关文章', 'kmax' ); ?></h3>
				<div class="related-list">
					<?php
					while ( $related_posts->have_posts() ) :
						$related_posts->the_post();
						?>
						<a class="related-item" href="<?php the_permalink(); ?>">
							<span class="related-thumb tone-<?php echo esc_attr( kmax_post_category_tone( get_the_ID() ) ); ?>">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'thumbnail', array( 'loading' => 'lazy' ) ); ?>
								<?php else : ?>
									<span><?php echo esc_html( kmax_thumb_word( get_the_ID() ) ); ?></span>
								<?php endif; ?>
							</span>
							<span>
								<strong><?php echo esc_html( get_the_title() ); ?></strong>
								<small><?php echo esc_html( kmax_reading_count( get_the_ID() ) ); ?><?php esc_html_e( '阅读', 'kmax' ); ?></small>
							</span>
						</a>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</section>
		<?php endif; ?>
		<section class="single-side-card tag-cloud-card">
			<h3><?php esc_html_e( '标签云', 'kmax' ); ?></h3>
			<div class="single-tag-cloud">
				<?php
				$cloud_tags = get_tags(
					array(
						'number'  => 12,
						'orderby' => 'count',
						'order'   => 'DESC',
					)
				);
				foreach ( $cloud_tags as $cloud_tag ) :
					?>
					<a href="<?php echo esc_url( get_tag_link( $cloud_tag ) ); ?>">
						<?php echo esc_html( $cloud_tag->name ); ?>
						<span><?php echo esc_html( $cloud_tag->count ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
	</aside>
</main>
<?php get_footer(); ?>