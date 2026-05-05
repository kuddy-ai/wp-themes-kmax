<?php get_header(); ?>
<main class="wrap layout">
    <section>
        <h1 class="section-title"><?php echo is_home() ? '最新文章' : wp_get_document_title(); ?></h1>
        <?php if (have_posts()) : ?>
            <div class="post-list">
                <?php while (have_posts()) : the_post(); ?>
                    <?php get_template_part('template-parts/post-card'); ?>
                <?php endwhile; ?>
            </div>
            <?php the_posts_pagination(['mid_size' => 2, 'prev_text' => '上一页', 'next_text' => '下一页']); ?>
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
