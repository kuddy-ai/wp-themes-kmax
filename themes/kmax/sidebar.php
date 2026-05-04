<?php
if (!defined('ABSPATH')) {
    exit;
}
$categories = kmax_category_counts();
$post_count = (int) (wp_count_posts()->publish ?? 0);
$category_count = wp_count_terms('category', ['hide_empty' => true]);
$tag_count = wp_count_terms('post_tag', ['hide_empty' => true]);
$category_count = is_wp_error($category_count) ? 0 : (int) $category_count;
$tag_count = is_wp_error($tag_count) ? 0 : (int) $tag_count;
$popular = new WP_Query([
    'posts_per_page' => 5,
    'ignore_sticky_posts' => true,
    'orderby' => 'date',
    'order' => 'DESC',
]);
?>
<aside class="sidebar">
    <section class="widget-card profile">
        <div class="profile-logo">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/logo.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
        </div>
        <h2><?php bloginfo('name'); ?></h2>
        <p><?php echo esc_html(kmax_get_sidebar_bio()); ?></p>
        <div class="stats">
            <a class="stat" href="<?php echo esc_url(kmax_page_link_by_template('template-articles.php', home_url('/'))); ?>">
                <span class="stat-icon iconify" data-icon="solar:document-text-linear" aria-hidden="true"></span>
                <strong><?php echo esc_html($post_count); ?></strong><span>文章</span>
            </a>
            <a class="stat" href="<?php echo esc_url(kmax_page_link_by_template('template-categories.php', home_url('/'))); ?>">
                <span class="stat-icon iconify" data-icon="solar:folder-with-files-linear" aria-hidden="true"></span>
                <strong><?php echo esc_html($category_count); ?></strong><span>分类</span>
            </a>
            <a class="stat" href="<?php echo esc_url(kmax_page_link_by_template('template-tags.php', home_url('/'))); ?>">
                <span class="stat-icon iconify" data-icon="solar:tag-linear" aria-hidden="true"></span>
                <strong><?php echo esc_html($tag_count); ?></strong><span>标签</span>
            </a>
            <div class="stat">
                <span class="stat-icon iconify" data-icon="solar:chart-square-linear" aria-hidden="true"></span>
                <strong>32.6k</strong><span>访问</span>
            </div>
        </div>
        <?php kmax_render_social_links(); ?>
    </section>

    <section class="widget-card widget-pad">
        <h3 class="widget-title">代码片段</h3>
        <div class="code-box">
            <div class="code-head">
                <span class="dot red"></span>
                <span class="dot yellow"></span>
                <span class="dot green"></span>
            </div>
            <pre><code><span class="code-cyan">def</span> <span class="code-yellow">hello_world</span>():
    message = <span class="code-green">"Hello, <?php echo esc_html(kmax_get_brand_name()); ?>!"</span>
    for char in message:
        print(char, end=<span class="code-green">""</span>)

if __name__ == <span class="code-green">"__main__"</span>:
    hello_world()</code></pre>
        </div>
    </section>

    <section class="widget-card widget-pad">
        <h3 class="widget-title">热门分类</h3>
        <ul class="cat-list">
            <?php foreach ($categories as $category) : ?>
                <li class="tone-<?php echo esc_attr(kmax_category_tone($category->name)); ?>">
                    <a href="<?php echo esc_url(get_category_link($category)); ?>">
                        <span class="cat-icon iconify" data-icon="<?php echo esc_attr(kmax_category_icon($category->name)); ?>" aria-hidden="true"></span>
                        <span class="cat-name"><?php echo esc_html($category->name); ?></span>
                        <span class="pill-count"><?php echo esc_html($category->count); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="widget-card widget-pad">
        <h3 class="widget-title">热门标签</h3>
        <div class="tags">
            <?php
            $tags = get_tags(['number' => 16, 'orderby' => 'count', 'order' => 'DESC']);
            foreach ($tags as $tag) {
                printf('<a href="%s">%s</a>', esc_url(get_tag_link($tag)), esc_html($tag->name));
            }
            ?>
        </div>
    </section>

    <section class="widget-card widget-pad">
        <h3 class="widget-title">最近热文</h3>
        <ol class="rank-list">
            <?php $i = 1; while ($popular->have_posts()) : $popular->the_post(); ?>
                <li>
                    <a class="rank-link" href="<?php the_permalink(); ?>">
                        <span class="rank-num"><?php echo esc_html($i++); ?></span>
                        <span class="rank-copy">
                            <span class="rank-title"><?php the_title(); ?></span>
                            <span class="rank-meta"><?php echo esc_html(kmax_reading_count()); ?> 阅读</span>
                        </span>
                    </a>
                </li>
            <?php endwhile; wp_reset_postdata(); ?>
        </ol>
    </section>
</aside>
