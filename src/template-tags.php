<?php
/**
 * Template Name: 全部标签
 */
get_header();
?>
<main class="site-content">
    <div class="wrap">
        <div class="archive-page">
            <h1 class="archive-title">全部标签</h1>
            <div class="tag-cloud-page">
                <?php
                $tags = get_tags(['hide_empty' => false, 'orderby' => 'count', 'order' => 'DESC']);
                foreach ($tags as $tag) :
                ?>
                    <a class="tag-item" href="<?php echo esc_url(get_tag_link($tag)); ?>">
                        <?php echo esc_html($tag->name); ?>
                        <span class="tag-count"><?php echo esc_html($tag->count); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>
<?php get_footer(); ?>
