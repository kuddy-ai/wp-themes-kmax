<?php
if (!defined('ABSPATH')) {
    exit;
}

if (post_password_required()) {
    return;
}
?>

<section id="comments" class="comments-area">
    <?php if (have_comments()) : ?>
        <div class="comments-head">
            <h2 class="comments-title">
                <?php
                printf(
                    esc_html(_n('%s 条评论', '%s 条评论', get_comments_number(), 'kmax')),
                    esc_html(number_format_i18n(get_comments_number()))
                );
                ?>
            </h2>
        </div>

        <ol class="comment-list">
            <?php
            wp_list_comments([
                'style' => 'ol',
                'short_ping' => true,
                'avatar_size' => 44,
            ]);
            ?>
        </ol>

        <?php the_comments_navigation(); ?>
    <?php endif; ?>

    <?php if (!comments_open() && get_comments_number()) : ?>
        <p class="no-comments"><?php esc_html_e('评论已关闭。', 'kmax'); ?></p>
    <?php endif; ?>

    <?php
    comment_form([
        'class_form' => 'comment-form kmax-comment-form',
        'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title">',
        'title_reply_after' => '</h2>',
        'label_submit' => __('提交评论', 'kmax'),
    ]);
    ?>
</section>
