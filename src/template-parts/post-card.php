<?php
/**
 * 文章卡片模板部分
 *
 * 用于在文章列表中显示单个文章的卡片预览。
 *
 * @package KMAX
 * @since 0.1.0
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'post-card' ); ?>>
	<a class="thumb tone-<?php echo esc_attr( kmax_post_category_tone() ); ?>" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
		<span class="post-badge tone-<?php echo esc_attr( kmax_post_category_tone() ); ?>"><?php echo esc_html( kmax_category_label() ); ?></span>
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
		<?php else : ?>
			<span class="thumb-fallback"><?php echo esc_html( kmax_thumb_word() ); ?></span>
		<?php endif; ?>
	</a>
	<div class="post-body">
		<div class="meta">
			<span class="meta-date"><span class="iconify" data-icon="solar:calendar-linear" aria-hidden="true"></span><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></span>
			<span class="meta-views"><span class="iconify" data-icon="solar:eye-linear" aria-hidden="true"></span><?php echo esc_html( kmax_reading_count() ); ?></span>
		</div>
		<h2 class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
		<a class="read-more" href="<?php the_permalink(); ?>">阅读全文 →</a>
	</div>
</article>
