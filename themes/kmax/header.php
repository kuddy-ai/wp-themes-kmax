<?php
if (!defined('ABSPATH')) {
    exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(kmax_style2() ? 'theme-purple' : 'theme-green'); ?>>
<?php wp_body_open(); ?>
<div class="topbar">
    <div class="wrap topbar-inner">
        <div><?php echo esc_html(get_bloginfo('description') ?: '分享技术 · 探索极限 · Code is Art'); ?></div>
        <div class="social" aria-label="社交链接">
            <a href="https://github.com/" aria-label="GitHub">GitHub</a>
            <a href="<?php echo esc_url(get_bloginfo('rss2_url')); ?>" aria-label="RSS">RSS</a>
        </div>
    </div>
</div>
<header class="site-header">
    <div class="wrap header-inner">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
            <span class="brand-mark">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/logo.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
            </span>
            <span><?php bloginfo('name'); ?></span>
        </a>
        <nav class="main-nav" aria-label="<?php esc_attr_e('Primary navigation', 'kmax'); ?>">
            <?php kmax_primary_menu(); ?>
        </nav>
        <form class="header-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="header-search-field"><?php esc_html_e('Search', 'kmax'); ?></label>
            <input id="header-search-field" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php echo esc_attr(kmax_style2() ? __('搜索技术文章...', 'kmax') : __('搜索文章', 'kmax')); ?>">
            <button type="submit" aria-label="<?php esc_attr_e('Search', 'kmax'); ?>"><?php echo kmax_style2() ? esc_html__('水K', 'kmax') : '⌕'; ?></button>
        </form>
    </div>
</header>
