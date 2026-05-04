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
    wp_nav_menu([
        'theme_location' => 'primary',
        'container' => false,
        'menu_class' => '',
        'fallback_cb' => '__return_empty_string',
    ]);
}

function kmax_customize_register($wp_customize): void
{
    // 友情链接
    $wp_customize->add_section('kmax_links', [
        'title' => __('友情链接', 'kmax'),
        'priority' => 30,
    ]);

    $wp_customize->add_setting('links_menu', [
        'default' => '',
        'transport' => 'refresh',
        'sanitize_callback' => 'absint',
    ]);

    $links_choices = ['' => __('-- 请选择菜单 --', 'kmax')];
    foreach (wp_get_nav_menus() as $menu) {
        $links_choices[$menu->term_id] = $menu->name;
    }

    $wp_customize->add_control('links_menu', [
        'label' => __('友情链接菜单', 'kmax'),
        'section' => 'kmax_links',
        'type' => 'select',
        'choices' => $links_choices,
        'description' => __('选择要在网站底部显示的友情链接菜单。在 外观 → 菜单 中创建菜单后在此处选择。', 'kmax'),
    ]);

    // 备案信息和底部导航
    $wp_customize->add_section('kmax_footer', [
        'title' => __('底部信息', 'kmax'),
        'priority' => 30,
    ]);

    $wp_customize->add_setting('footer_menu', [
        'default' => '',
        'transport' => 'refresh',
        'sanitize_callback' => 'absint',
    ]);

    $footer_choices = ['' => __('-- 请选择菜单 --', 'kmax')];
    foreach (wp_get_nav_menus() as $menu) {
        $footer_choices[$menu->term_id] = $menu->name;
    }

    $wp_customize->add_control('footer_menu', [
        'label' => __('底部导航菜单', 'kmax'),
        'section' => 'kmax_footer',
        'type' => 'select',
        'choices' => $footer_choices,
        'description' => __('选择要在网站底部显示的导航菜单。在 外观 → 菜单 中创建菜单后在此处选择。', 'kmax'),
    ]);

    $wp_customize->add_setting('icp_number', [
        'default' => '',
        'transport' => 'refresh',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('icp_number', [
        'label' => __('ICP 备案号', 'kmax'),
        'section' => 'kmax_footer',
        'type' => 'text',
        'description' => __('填写你的 ICP 备案号，例如：京ICP备12345678号-1。也可以留空，系统会自动读取 WordPress 设置中的备案号。', 'kmax'),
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

function kmax_render_menu(int $menu_id, string $menu_class = ''): void
{
    if (empty($menu_id)) {
        echo '<div class="' . esc_attr($menu_class) . '"><span class="muted">请在 外观 → 自定义 中选择菜单。</span></div>';
        return;
    }

    $menus = wp_get_nav_menus();
    foreach ($menus as $menu) {
        if ((int) $menu_id === (int) $menu->term_id) {
            wp_nav_menu([
                'menu' => $menu_id,
                'container' => false,
                'menu_class' => $menu_class,
                'fallback_cb' => false,
            ]);
            return;
        }
    }

    echo '<div class="' . esc_attr($menu_class) . '"><span class="muted">所选菜单不存在，请重新选择。</span></div>';
}

function kmax_get_icp_number(): string
{
    $theme_icp = get_theme_mod('icp_number', '');
    if (!empty($theme_icp)) {
        return $theme_icp;
    }

    // Fallback: read from WordPress site options (设置 → 常规 → ICP 备案号)
    return get_option('zh_cn_l10n_icp_num', '');
}
