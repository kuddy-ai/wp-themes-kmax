<?php

if (!defined('ABSPATH')) {
    exit;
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

function kmax_category_icon(string $name): string
{
    $keywords = [
        '后端' => 'solar:server-square-linear',
        '前端' => 'solar:code-square-linear',
        '数据库' => 'solar:database-linear',
        'MySQL' => 'solar:database-linear',
        'Redis' => 'solar:database-linear',
        '云' => 'solar:cloud-linear',
        '安全' => 'solar:shield-check-linear',
        '工具' => 'solar:widget-linear',
        'Linux' => 'simple-icons:linux',
        'Nginx' => 'simple-icons:nginx',
        'Docker' => 'simple-icons:docker',
        'Python' => 'simple-icons:python',
        'PHP' => 'simple-icons:php',
        'React' => 'simple-icons:react',
        'WordPress' => 'simple-icons:wordpress',
        '教程' => 'solar:notebook-linear',
        '运维' => 'solar:settings-linear',
    ];

    foreach ($keywords as $keyword => $icon) {
        if (stripos($name, $keyword) !== false) {
            return $icon;
        }
    }

    return 'solar:folder-with-files-linear';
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
        'centOS' => 'Linux',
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

function kmax_page_link_by_template(string $template, string $fallback = ''): string
{
    $pages = get_pages([
        'meta_key' => '_wp_page_template',
        'meta_value' => $template,
        'number' => 1,
        'post_status' => 'publish',
    ]);

    if (!empty($pages)) {
        return get_permalink($pages[0]);
    }

    return $fallback !== '' ? $fallback : home_url('/');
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

function kmax_get_brand_name(): string
{
    return get_theme_mod('brand_name', 'Geek');
}

function kmax_get_brand_description(): string
{
    return get_theme_mod('brand_description', '热爱技术、拥抱开源，构建更好的开发者社区。');
}

function kmax_get_sidebar_bio(): string
{
    return get_theme_mod('sidebar_bio', '专注于后端开发、云计算与系统设计，记录技术成长，分享实战经验。');
}

function kmax_get_icp_number(): string
{
    $theme_icp = get_theme_mod('icp_number', '');
    if (!empty($theme_icp)) {
        return $theme_icp;
    }

    return get_option('zh_cn_l10n_icp_num', '');
}
