<?php get_header(); ?>
<main class="wrap layout">
    <section>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('single-shell'); ?>>
                <div class="meta">
                    <span>▣ <?php echo esc_html(get_the_date('Y-m-d')); ?></span>
                    <span>◉ <?php echo esc_html(kmax_reading_count()); ?></span>
                    <span><?php echo esc_html(kmax_category_label()); ?></span>
                </div>
                <h1 class="single-title"><?php the_title(); ?></h1>
                <?php if (has_post_thumbnail()) : ?>
                    <div class="single-cover"><?php the_post_thumbnail('large'); ?></div>
                <?php endif; ?>
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
                <?php wp_link_pages(); ?>
            </article>
            <?php the_post_navigation(['prev_text' => '上一篇：%title', 'next_text' => '下一篇：%title']); ?>
            <?php if (comments_open() || get_comments_number()) comments_template(); ?>
        <?php endwhile; ?>
    </section>
    <?php get_sidebar(); ?>
</main>
<?php get_footer(); ?>
