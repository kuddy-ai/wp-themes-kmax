<?php
/**
 * 单页模板
 *
 * 用于显示 WordPress 单页内容。
 *
 * @package KMAX
 * @since 0.1.0
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

get_header(); ?>
<main id="main-content" class="wrap layout">
	<section>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class( 'page-shell' ); ?>>
				<h1 class="single-title"><?php the_title(); ?></h1>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</section>
	<?php get_sidebar(); ?>
</main>
<?php get_footer(); ?>
