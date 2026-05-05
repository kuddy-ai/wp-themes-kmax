<?php get_header(); ?>
<main class="wrap layout">
    <section class="page-shell">
        <h1 class="single-title">404</h1>
        <p>页面不存在，可能已经迁移或删除。</p>
        <a class="read-more" href="<?php echo esc_url(home_url('/')); ?>">返回首页 →</a>
    </section>
    <?php get_sidebar(); ?>
</main>
<?php get_footer(); ?>
