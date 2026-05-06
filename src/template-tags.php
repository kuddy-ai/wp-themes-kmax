<?php
/**
 * Template Name: 全部标签
 *
 * 全部标签页面模板，显示所有标签的云列表。
 *
 * @package KMAX
 * @since 0.2.0
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

get_header();
?>
<main id="main-content" class="site-content">
	<div class="wrap">
		<div class="archive-page">
			<h1 class="archive-title">全部标签</h1>
			<div class="tag-cloud-page">
				<?php
				$page_tags = get_tags(
					array(
						'hide_empty' => false,
						'orderby'    => 'count',
						'order'      => 'DESC',
					)
				);
				foreach ( $page_tags as $page_tag ) :
					?>
					<a class="tag-item" href="<?php echo esc_url( get_tag_link( $page_tag ) ); ?>">
						<?php echo esc_html( $page_tag->name ); ?>
						<span class="tag-count"><?php echo esc_html( $page_tag->count ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</main>
<?php get_footer(); ?>
