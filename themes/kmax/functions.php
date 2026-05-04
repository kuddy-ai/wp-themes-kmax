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
        'footer' => __('Footer Navigation', 'kmax'),
    ]);
}
add_action('after_setup_theme', 'kmax_setup');

function kmax_assets(): void
{
    wp_enqueue_style('kmax-style', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));
    wp_enqueue_script(
        'kmax-cover-tone',
        get_template_directory_uri() . '/assets/js/kmax.js',
        [],
        wp_get_theme()->get('Version'),
        true
    );
}
add_action('wp_enqueue_scripts', 'kmax_assets');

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

function kmax_primary_menu(): void
{
    $menu_id = get_theme_mod('header_menu');

    // If a specific menu is selected in Customizer, render it by ID
    if ($menu_id) {
        $menus = wp_get_nav_menus();
        $found = false;
        foreach ($menus as $menu) {
            if ((int) $menu_id === (int) $menu->term_id) {
                $found = true;
                break;
            }
        }

        if ($found) {
            wp_nav_menu([
                'menu' => (int) $menu_id,
                'container' => false,
                'menu_class' => '',
                'fallback_cb' => false,
            ]);
            return;
        }
    }

    // Fallback: use the primary theme_location if assigned
    if (has_nav_menu('primary')) {
        wp_nav_menu([
            'theme_location' => 'primary',
            'container' => false,
            'menu_class' => '',
            'fallback_cb' => false,
        ]);
        return;
    }

    // Final fallback: hardcoded items
    $items = [
        ['首页', home_url('/')],
        ['关于', home_url('/about')],
        ['文章', home_url('/archives/category/original')],
        ['代码库', home_url('/archives/category/original/code')],
        ['教程', home_url('/archives/category/original/%e6%95%99%e7%a8%8b')],
        ['资源导航', home_url('/archives/category/ts')],
    ];

    echo '<ul>';
    foreach ($items as [$label, $url]) {
        printf('<li><a href="%s">%s</a></li>', esc_url($url), esc_html($label));
    }
    echo '</ul>';
}

function kmax_customize_register($wp_customize): void
{
    $wp_customize->add_section('kmax_nav', [
        'title' => __('导航配置', 'kmax'),
        'priority' => 30,
    ]);

    $menus = wp_get_nav_menus();
    $choices = ['' => __('-- 使用默认导航 --', 'kmax')];
    foreach ($menus as $menu) {
        $choices[$menu->term_id] = $menu->name;
    }

    $wp_customize->add_setting('header_menu', [
        'default' => '',
        'transport' => 'refresh',
        'sanitize_callback' => 'absint',
    ]);

    $wp_customize->add_control('header_menu', [
        'label' => __('顶部导航栏', 'kmax'),
        'section' => 'kmax_nav',
        'type' => 'select',
        'choices' => $choices,
        'description' => __('选择要在网站顶部显示的导航菜单。如果没有选择，则使用外观 → 菜单中分配给"Primary Navigation"位置的菜单；如果也没有分配，则显示默认硬编码导航。', 'kmax'),
    ]);

    // Theme style selector
    $wp_customize->add_section('kmax_style', [
        'title' => __('主题风格', 'kmax'),
        'priority' => 30,
    ]);

    $wp_customize->add_setting('theme_style', [
        'default' => 'default',
        'transport' => 'refresh',
        'sanitize_callback' => 'kmax_sanitize_theme_style',
    ]);

    $wp_customize->add_control('theme_style', [
        'label' => __('设计风格', 'kmax'),
        'section' => 'kmax_style',
        'type' => 'select',
        'choices' => [
            'default' => __('极客绿', 'kmax'),
            'style2' => __('赛博紫', 'kmax'),
        ],
        'description' => __('选择主题的配色风格。', 'kmax'),
    ]);
}
add_action('customize_register', 'kmax_customize_register');

function kmax_sanitize_theme_style(string $value): string
{
    return in_array($value, ['default', 'style2'], true) ? $value : 'default';
}

function kmax_style2(): bool
{
    return get_theme_mod('theme_style', 'default') === 'style2';
}

function kmax_category_label(int $post_id = 0): string
{
    $categories = get_the_category($post_id ?: get_the_ID());
    if (!empty($categories)) {
        return $categories[0]->name;
    }
    return '技术';
}

function kmax_category_tone(string $name): string
{
    $map = [
        '后端开发' => 'green',
        '数据库' => 'orange',
        '云计算' => 'blue',
        '安全' => 'lime',
        '开发工具' => 'cyan',
        '前端开发' => 'sky',
        'Linux' => 'green',
    ];

    return $map[$name] ?? 'green';
}

function kmax_post_category_tone(int $post_id = 0): string
{
    return kmax_category_tone(kmax_category_label($post_id));
}

function kmax_thumb_word(int $post_id = 0): string
{
    $post_id = $post_id ?: get_the_ID();
    $keyword = get_post_meta($post_id, '_kmax_cover_keyword', true);
    if (is_string($keyword) && trim($keyword) !== '') {
        return $keyword;
    }

    $text = get_the_title($post_id);
    $map = [
        'Django' => 'django',
        'MySQL' => 'MySQL',
        'Redis' => 'redis',
        'Python' => 'Python',
        'CentOS' => 'Linux',
        'centos' => 'Linux',
        'PHP' => 'PHP',
        '微信' => 'API',
    ];
    foreach ($map as $needle => $label) {
        if (stripos($text, $needle) !== false) {
            return $label;
        }
    }
    return 'WEB';
}

function kmax_reading_count(int $post_id = 0): string
{
    $seed = absint($post_id ?: get_the_ID());
    $num = 620 + ($seed * 37) % 900;
    return $num >= 1000 ? number_format_i18n($num / 1000, 1) . 'k' : (string) $num;
}

function kmax_category_counts(): array
{
    return get_categories([
        'orderby' => 'count',
        'order' => 'DESC',
        'number' => 7,
        'hide_empty' => true,
    ]);
}
