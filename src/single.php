<?php get_header(); ?>
<main class="wrap layout">
    <section class="single-main">
        <?php while (have_posts()) : the_post(); ?>
            <?php
            $post_id = get_the_ID();
            $category = get_the_category($post_id)[0] ?? null;
            $tags = get_the_tags($post_id) ?: [];
            $plain_content = wp_strip_all_tags(get_the_content());
            $char_count = function_exists('mb_strlen') ? mb_strlen($plain_content, 'UTF-8') : strlen($plain_content);
            $reading_minutes = max(1, (int) ceil($char_count / 500));
            $content = apply_filters('the_content', get_the_content());
            $content = preg_replace_callback('/<h([23])([^>]*)>(.*?)<\/h\1>/is', static function ($match) {
                if (preg_match('/\sid=["\'][^"\']+["\']/', $match[2])) {
                    return $match[0];
                }

                $id = sanitize_title(wp_strip_all_tags($match[3]));
                return '<h' . $match[1] . $match[2] . ' id="' . esc_attr($id) . '">' . $match[3] . '</h' . $match[1] . '>';
            }, $content);
            $previous_post = get_previous_post();
            $next_post = get_next_post();
            ?>
            <article <?php post_class('single-shell'); ?>>
                <nav class="single-breadcrumb" aria-label="当前位置">
                    <a href="<?php echo esc_url(home_url('/')); ?>">首页</a>
                    <span>></span>
                    <span>文章</span>
                    <?php if ($category) : ?>
                        <span>></span>
                        <a href="<?php echo esc_url(get_category_link($category)); ?>"><?php echo esc_html($category->name); ?></a>
                    <?php endif; ?>
                    <span>></span>
                    <span><?php echo esc_html(get_the_title()); ?></span>
                </nav>
                <div class="single-meta">
                    <span class="meta-status"><?php echo esc_html($category ? $category->name : kmax_category_label($post_id)); ?></span>
                    <span class="meta-date"><span class="iconify" data-icon="solar:calendar-linear" aria-hidden="true"></span>发布 <?php echo esc_html(get_the_date('Y-m-d')); ?></span>
                    <span class="meta-views"><span class="iconify" data-icon="solar:eye-linear" aria-hidden="true"></span><?php echo esc_html(kmax_reading_count($post_id)); ?> 阅读</span>
                    <span class="meta-time"><span class="iconify" data-icon="solar:clock-circle-linear" aria-hidden="true"></span>约 <?php echo esc_html($reading_minutes); ?> 分钟阅读</span>
                </div>
                <h1 class="single-title"><?php the_title(); ?></h1>
                <?php if (has_excerpt()) : ?>
                    <p class="single-excerpt"><?php echo esc_html(get_the_excerpt()); ?></p>
                <?php endif; ?>
                <?php if (has_post_thumbnail()) : ?>
                    <div class="single-cover"><?php the_post_thumbnail('large'); ?></div>
                <?php endif; ?>
                <div class="entry-content">
                    <?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </div>
                <div class="single-footer-meta">
                    <span>标签：</span>
                    <?php if (!empty($tags)) : ?>
                        <?php foreach ($tags as $tag) : ?>
                            <a href="<?php echo esc_url(get_tag_link($tag)); ?>"><?php echo esc_html($tag->name); ?></a>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <span>暂无标签</span>
                    <?php endif; ?>
                </div>
                <?php wp_link_pages(); ?>
            </article>
            <?php if ($previous_post || $next_post) : ?>
                <nav class="single-post-nav" aria-label="文章导航">
                    <?php if ($previous_post) : ?>
                        <a class="single-post-nav-card" href="<?php echo esc_url(get_permalink($previous_post)); ?>">
                            <span>上一篇</span>
                            <strong><?php echo esc_html(get_the_title($previous_post)); ?></strong>
                        </a>
                    <?php endif; ?>
                    <?php if ($next_post) : ?>
                        <a class="single-post-nav-card is-next" href="<?php echo esc_url(get_permalink($next_post)); ?>">
                            <span>下一篇</span>
                            <strong><?php echo esc_html(get_the_title($next_post)); ?></strong>
                        </a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
            <?php if (comments_open() || get_comments_number()) comments_template(); ?>
        <?php endwhile; ?>
    </section>
    <aside class="single-sidebar">
        <?php get_template_part('template-parts/toc'); ?>
        <?php
        $author_id = (int) get_the_author_meta('ID');
        $related_args = [
            'post__not_in' => [get_the_ID()],
            'posts_per_page' => 4,
            'ignore_sticky_posts' => true,
        ];
        if ($category) {
            $related_args['cat'] = $category->term_id;
        }
        $related_posts = new WP_Query($related_args);
        ?>
        <section class="single-side-card article-facts">
            <h3>文章信息</h3>
            <dl>
                <div><dt>发布于</dt><dd><?php echo esc_html(get_the_date('Y-m-d H:i')); ?></dd></div>
                <div><dt>最后更新</dt><dd><?php echo esc_html(get_the_modified_date('Y-m-d H:i')); ?></dd></div>
                <div><dt>字数统计</dt><dd>约 <?php echo esc_html(number_format_i18n($char_count)); ?> 字</dd></div>
                <div><dt>阅读时长</dt><dd><?php echo esc_html($reading_minutes); ?> 分钟</dd></div>
                <div><dt>分类</dt><dd><?php echo esc_html($category ? $category->name : kmax_category_label()); ?></dd></div>
            </dl>
        </section>
        <section class="single-side-card author-card">
            <h3>作者</h3>
            <div class="author-card-head">
                <?php echo get_avatar($author_id, 64); ?>
                <div>
                    <strong><?php echo esc_html(get_the_author()); ?></strong>
                    <p><?php echo esc_html(kmax_get_sidebar_bio()); ?></p>
                </div>
            </div>
            <div class="author-stats">
                <span><strong><?php echo esc_html(count_user_posts($author_id)); ?></strong>文章</span>
                <span><strong><?php echo esc_html(kmax_reading_count($post_id)); ?></strong>阅读</span>
                <span><strong><?php echo esc_html(number_format_i18n(get_comments_number($post_id))); ?></strong>评论</span>
            </div>
            <a class="author-home-link" href="<?php echo esc_url(get_author_posts_url($author_id)); ?>">查看作者主页</a>
        </section>
        <?php if ($related_posts->have_posts()) : ?>
            <section class="single-side-card related-card">
                <h3>相关文章</h3>
                <div class="related-list">
                    <?php while ($related_posts->have_posts()) : $related_posts->the_post(); ?>
                        <a class="related-item" href="<?php the_permalink(); ?>">
                            <span class="related-thumb tone-<?php echo esc_attr(kmax_post_category_tone(get_the_ID())); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('thumbnail'); ?>
                                <?php else : ?>
                                    <span><?php echo esc_html(kmax_thumb_word(get_the_ID())); ?></span>
                                <?php endif; ?>
                            </span>
                            <span>
                                <strong><?php echo esc_html(get_the_title()); ?></strong>
                                <small><?php echo esc_html(kmax_reading_count(get_the_ID())); ?> 阅读</small>
                            </span>
                        </a>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </section>
        <?php endif; ?>
        <section class="single-side-card tag-cloud-card">
            <h3>标签云</h3>
            <div class="single-tag-cloud">
                <?php
                $cloud_tags = get_tags(['number' => 12, 'orderby' => 'count', 'order' => 'DESC']);
                foreach ($cloud_tags as $tag) :
                ?>
                    <a href="<?php echo esc_url(get_tag_link($tag)); ?>">
                        <?php echo esc_html($tag->name); ?>
                        <span><?php echo esc_html($tag->count); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    </aside>
</main>
<?php get_footer(); ?>
