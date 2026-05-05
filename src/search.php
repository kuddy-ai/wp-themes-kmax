<?php get_header(); ?>
<main class="wrap layout">
    <section>
        <h1 class="section-title">搜索：<?php echo esc_html(get_search_query()); ?></h1>
        <?php if (have_posts()) : ?>
            <div class="post-list">
                <?php while (have_posts()) : the_post(); ?>
                    <?php get_template_part('template-parts/post-card'); ?>
                <?php endwhile; ?>
            </div>
            <?php the_posts_pagination(['mid_size' => 2, 'prev_text' => '上一页', 'next_text' => '下一页']); ?>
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
