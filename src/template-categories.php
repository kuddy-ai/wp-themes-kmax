<?php
/**
 * Template Name: 全部分类
 */
get_header();
?>
<main class="site-content">
    <div class="wrap">
        <div class="archive-page">
            <h1 class="archive-title">全部分类</h1>
            <div class="category-grid">
                <?php
                $categories = get_categories(['hide_empty' => false]);
                foreach ($categories as $category) :
                ?>
                    <a class="category-card" href="<?php echo esc_url(get_category_link($category)); ?>">
                        <span class="category-card-icon iconify" data-icon="<?php echo esc_attr(kmax_category_icon($category->name)); ?>" aria-hidden="true"></span>
                        <span class="cat-name"><?php echo esc_html($category->name); ?></span>
                        <span class="cat-count"><?php echo esc_html($category->count); ?> 篇文章</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>
<?php get_footer(); ?>
