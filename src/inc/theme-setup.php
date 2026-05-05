<?php

if (!defined('ABSPATH')) {
    exit;
}

function kmax_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);

    register_nav_menus([
        'primary' => __('Primary Navigation', 'kmax'),
    ]);
}
add_action('after_setup_theme', 'kmax_setup');

function kmax_random_post_redirect(): void
{
    if (!isset($_GET['kmax_random'])) {
        return;
    }

    $random = get_posts([
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 1,
        'orderby' => 'rand',
        'ignore_sticky_posts' => true,
        'fields' => 'ids',
    ]);

    if (!empty($random)) {
        wp_safe_redirect(get_permalink($random[0]));
        exit;
    }

    wp_safe_redirect(home_url('/'));
    exit;
}
add_action('template_redirect', 'kmax_random_post_redirect');

function kmax_excerpt_length(): int
{
    return 62;
}
add_filter('excerpt_length', 'kmax_excerpt_length');

function kmax_excerpt_more(): string
{
    return '...';
}
add_filter('excerpt_more', 'kmax_excerpt_more');

function kmax_auto_setup_archive_pages(): void
{
    $pages = [
        [
            'title'    => '全部文章',
            'template' => 'template-articles.php',
            'slug'     => 'articles',
        ],
        [
            'title'    => '全部分类',
            'template' => 'template-categories.php',
            'slug'     => 'categories',
        ],
        [
            'title'    => '全部标签',
            'template' => 'template-tags.php',
            'slug'     => 'tags',
        ],
    ];

    $page_ids = [];

    foreach ($pages as $page) {
        $existing = get_posts([
            'name'      => $page['slug'],
            'post_type' => 'page',
            'post_status' => 'any',
            'numberposts' => 1,
        ]);
        if ($existing) {
            $page_ids[] = (int) $existing[0]->ID;
            continue;
        }

        $page_id = wp_insert_post([
            'post_title'     => $page['title'],
            'post_name'      => $page['slug'],
            'post_content'   => '',
            'post_status'    => 'publish',
            'post_type'      => 'page',
            'meta_input'     => ['_wp_page_template' => $page['template']],
        ]);

        if (!is_wp_error($page_id)) {
            $page_ids[] = $page_id;
        }
    }

    $menu_name = 'Primary Menu';
    $existing_menu = wp_get_nav_menu_object($menu_name);

    if ($existing_menu) {
        $menu_id = (int) $existing_menu->term_id;
    } elseif (!empty($page_ids)) {
        $menu_id = wp_create_nav_menu($menu_name);
        if (is_wp_error($menu_id) || !$menu_id) {
            return;
        }
    } else {
        return;
    }

    foreach ($page_ids as $page_id) {
        $menu_items = wp_get_nav_menu_items($menu_id);
        $already_exists = false;
        foreach ($menu_items as $item) {
            if ((int) $item->object_id === $page_id && $item->object === 'page') {
                $already_exists = true;
                break;
            }
        }
        if ($already_exists) {
            continue;
        }
        wp_update_nav_menu_item($menu_id, 0, [
            'menu-item-object-id' => $page_id,
            'menu-item-object'    => 'page',
            'menu-item-type'      => 'post_type',
            'menu-item-status'    => 'publish',
            'menu-item-title'     => get_the_title($page_id),
        ]);
    }

    $locations = get_theme_mod('nav_menu_locations', []);
    $locations['primary'] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}
add_action('after_switch_theme', 'kmax_auto_setup_archive_pages');
