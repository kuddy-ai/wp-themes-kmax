<?php
/**
 * 侧边栏模板
 *
 * 显示博客统计、热门分类、标签云和最近热文。
 * Widget 区域内容追加在默认内容之后，不会替换默认内容。
 *
 * @package KMAX
 * @since 0.1.0
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 获取侧边栏数据.
$categories     = kmax_category_counts();
$post_count     = (int) ( wp_count_posts()->publish ?? 0 );
$category_count = kmax_safe_term_count( 'category' );
$tag_count      = kmax_safe_term_count( 'post_tag' );
$popular        = kmax_get_popular_posts();
$has_widgets    = is_active_sidebar( 'sidebar-1' );
?>
<aside class="sidebar">
	<section class="widget-card profile">
		<div class="profile-logo">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
		</div>
		<h2><?php bloginfo( 'name' ); ?></h2>
		<p><?php echo esc_html( kmax_get_sidebar_bio() ); ?></p>
		<div class="stats">
			<a class="stat" href="<?php echo esc_url( kmax_page_link_by_template( 'template-articles.php', home_url( '/' ) ) ); ?>">
				<span class="stat-icon iconify" data-icon="solar:document-text-linear" aria-hidden="true"></span>
				<strong><?php echo esc_html( $post_count ); ?></strong><span><?php esc_html_e( '文章', 'kmax' ); ?></span>
			</a>
			<a class="stat" href="<?php echo esc_url( kmax_page_link_by_template( 'template-categories.php', home_url( '/' ) ) ); ?>">
				<span class="stat-icon iconify" data-icon="solar:folder-with-files-linear" aria-hidden="true"></span>
				<strong><?php echo esc_html( $category_count ); ?></strong><span><?php esc_html_e( '分类', 'kmax' ); ?></span>
			</a>
			<a class="stat" href="<?php echo esc_url( kmax_page_link_by_template( 'template-tags.php', home_url( '/' ) ) ); ?>">
				<span class="stat-icon iconify" data-icon="solar:tag-linear" aria-hidden="true"></span>
				<strong><?php echo esc_html( $tag_count ); ?></strong><span><?php esc_html_e( '标签', 'kmax' ); ?></span>
			</a>
			<?php
			$visit_count = kmax_get_visit_count();
			if ( ! empty( $visit_count ) ) :
				?>
			<div class="stat">
				<span class="stat-icon iconify" data-icon="solar:chart-square-linear" aria-hidden="true"></span>
				<strong><?php echo esc_html( $visit_count ); ?></strong><span><?php esc_html_e( '访问', 'kmax' ); ?></span>
			</div>
			<?php endif; ?>
		</div>
		<?php kmax_render_social_links(); ?>
	</section>

	<section class="widget-card widget-pad">
		<h3 class="widget-title"><?php esc_html_e( '代码片段', 'kmax' ); ?></h3>
		<div class="code-box">
			<div class="code-head">
				<span class="dot red"></span>
				<span class="dot yellow"></span>
				<span class="dot green"></span>
			</div>
			<?php // phpcs:disable WordPress.WhiteSpace.DisallowInlineTabs -- Python 示例代码使用 4 空格缩进. ?>
			<pre><code><span class="code-cyan">def</span> <span class="code-yellow">hello_world</span>():
    <span class="code-purple">message</span> = <span class="code-green">"Hello, <?php echo esc_html( kmax_get_brand_name() ); ?>!"</span>
    <span class="code-cyan">for</span> <span class="code-purple">char</span> <span class="code-cyan">in</span> <span class="code-purple">message</span>:
        <span class="code-cyan">print</span>(<span class="code-purple">char</span>, <span class="code-purple">end</span>=<span class="code-green">""</span>)

<span class="code-cyan">if</span> <span class="code-purple">__name__</span> == <span class="code-green">"__main__"</span>:
    <span class="code-yellow">hello_world</span>()</code></pre>
			<?php // phpcs:enable WordPress.WhiteSpace.DisallowInlineTabs ?>
		</div>
	</section>

	<section class="widget-card widget-pad">
		<h3 class="widget-title"><?php esc_html_e( '热门分类', 'kmax' ); ?></h3>
		<ul class="cat-list">
			<?php foreach ( $categories as $category ) : ?>
				<li class="tone-<?php echo esc_attr( kmax_category_tone( $category->name ) ); ?>">
					<a href="<?php echo esc_url( get_category_link( $category ) ); ?>">
						<span class="cat-icon iconify" data-icon="<?php echo esc_attr( kmax_category_icon( $category->name ) ); ?>" aria-hidden="true"></span>
						<span class="cat-name"><?php echo esc_html( $category->name ); ?></span>
						<span class="pill-count"><?php echo esc_html( $category->count ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

	<section class="widget-card widget-pad">
		<h3 class="widget-title"><?php esc_html_e( '热门标签', 'kmax' ); ?></h3>
		<div class="tags">
			<?php
			$tags = get_tags(
				array(
					'number'  => 16,
					'orderby' => 'count',
					'order'   => 'DESC',
				)
			);
			foreach ( $tags as $sidebar_tag ) {
				printf( '<a href="%s">%s</a>', esc_url( get_tag_link( $sidebar_tag ) ), esc_html( $sidebar_tag->name ) );
			}
			?>
		</div>
	</section>

	<section class="widget-card widget-pad">
		<h3 class="widget-title"><?php esc_html_e( '最近热文', 'kmax' ); ?></h3>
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
						<?php
			endwhile;
			wp_reset_postdata();
			?>
		</ol>
	</section>

	<?php
	// 追加用户自定义 Widget（不替换默认内容）.
	if ( $has_widgets ) :
		dynamic_sidebar( 'sidebar-1' );
	endif;
	?>
</aside>
