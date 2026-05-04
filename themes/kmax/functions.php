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
    // 主题风格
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

    // 底部信息
    $wp_customize->add_section('kmax_footer', [
        'title' => __('底部信息', 'kmax'),
        'priority' => 40,
    ]);

    // 底部导航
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
        'description' => __('选择要在网站底部显示的导航菜单。', 'kmax'),
    ]);

    // 友情链接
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
        'section' => 'kmax_footer',
        'type' => 'select',
        'choices' => $links_choices,
        'description' => __('选择要在网站底部显示的友情链接菜单。', 'kmax'),
    ]);

    // ICP 备案号
    $wp_customize->add_setting('icp_number', [
        'default' => '',
        'transport' => 'refresh',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('icp_number', [
        'label' => __('ICP 备案号', 'kmax'),
        'section' => 'kmax_footer',
        'type' => 'text',
        'description' => __('填写你的 ICP 备案号，系统会自动读取 WordPress 设置中的备案号作为回退。', 'kmax'),
    ]);

    // 社交链接
    $wp_customize->add_section('kmax_social', [
        'title' => __('社交链接', 'kmax'),
        'priority' => 35,
    ]);

    $social_platforms = [
        'weixin'    => '微信',
        'github'    => 'GitHub',
        'twitter'   => 'Twitter / X',
        'linkedin'  => 'LinkedIn',
        'youtube'   => 'YouTube',
        'instagram' => 'Instagram',
        'weibo'     => '微博',
        'rss'       => 'RSS',
        'email'     => 'Email',
        'custom'    => __('自定义链接', 'kmax'),
    ];

    foreach ($social_platforms as $slug => $label) {
        $wp_customize->add_setting('social_' . $slug, [
            'default' => '',
            'transport' => 'refresh',
            'sanitize_callback' => 'esc_url_raw',
        ]);

        $wp_customize->add_control('social_' . $slug, [
            'label' => $label,
            'section' => 'kmax_social',
            'type' => 'url',
            'description' => __('留空则不显示', 'kmax'),
        ]);
    }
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

function kmax_get_social_icons(): array
{
    return [
        'weixin'    => [
            'label' => '微信',
            'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16.5 13.687a2.323 2.323 0 1 1-3-3 2.323 2.323 0 0 1 3 3z"/><path d="M8.496 10.687a2.323 2.323 0 1 1-3-3 2.323 2.323 0 0 1 3 3z"/><path d="M12 2C6.477 2 2 5.832 2 10.5c0 2.733 1.536 5.165 3.924 6.858l-.906 2.718 3.158-1.579c.777.196 1.594.333 2.436.396-.31-.668-.48-1.404-.48-2.193 0-3.174 3.134-5.75 7-5.75.793 0 1.557.103 2.268.29C18.238 5.576 15.466 2 12 2z"/><path d="M22 13.25c0-2.485-2.686-4.5-6-4.5s-6 2.015-6 4.5 2.686 4.5 6 4.5a8.2 8.2 0 0 0 1.5-.14l2 1-.56-1.7c.68-.793 1.06-1.67 1.06-2.66z"/></svg>',
        ],
        'github'    => [
            'label' => 'GitHub',
            'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"/><path d="M9 18c-4.51 2-5-2-7-2"/></svg>',
        ],
        'twitter'   => [
            'label' => 'Twitter / X',
            'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4l6.5 12h3.5l-4-8"/><path d="M20 4l-6.5 12h-3.5l4-8"/></svg>',
        ],
        'linkedin'  => [
            'label' => 'LinkedIn',
            'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>',
        ],
        'youtube'   => [
            'label' => 'YouTube',
            'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.5-1.5 53.04 53.04 0 0 1 18 0 2 2 0 0 1 1.5 1.5 24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.5 1.5 53.04 53.04 0 0 1-18 0 2 2 0 0 1-1.5-1.5z"/><path d="m10 8 5 4-5 4z"/></svg>',
        ],
        'instagram' => [
            'label' => 'Instagram',
            'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><circle cx="17.5" cy="6.5" r="1.5"/></svg>',
        ],
        'weibo'     => [
            'label' => '微博',
            'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.828 9.735c.094.331.086.633.046.925-.118.861-.552 1.756-1.296 2.635-.75.886-1.722 1.64-2.878 2.228-1.156.588-2.376.962-3.62 1.106-1.244.144-2.414.078-3.456-.194a6.2 6.2 0 0 1-1.554-.59 4.5 4.5 0 0 1-.87-.58c-.22-.188-.33-.375-.33-.563 0-.188.09-.375.27-.563.18-.188.42-.356.72-.506.3-.15.6-.275.9-.375.3-.1.54-.175.72-.225.18-.05.3-.075.36-.075.12 0 .18.063.18.188 0 .125-.06.281-.18.469-.12.188-.27.375-.45.563-.18.188-.33.375-.45.563-.12.188-.18.359-.18.516 0 .157.045.297.135.422.09.125.225.234.405.328.18.094.405.172.675.234.27.063.585.11.945.14.36.032.765.047 1.215.047.45 0 .93-.031 1.44-.094.51-.063 1.02-.156 1.53-.282.51-.125.975-.281 1.395-.469.42-.188.78-.406 1.08-.656.3-.25.54-.531.72-.844.18-.313.27-.656.27-1.031 0-.375-.09-.75-.27-1.125-.18-.375-.435-.734-.765-1.078-.33-.344-.72-.656-1.17-.938-.45-.281-.93-.516-1.44-.703-.51-.188-1.035-.328-1.575-.422-.54-.094-1.08-.14-1.62-.14-.54 0-1.05.046-1.53.14-.48.094-.93.234-1.35.422-.42.188-.81.406-1.17.656-.36.25-.675.516-.945.797-.27.281-.495.563-.675.844-.18.281-.315.547-.405.797-.09.25-.15.484-.18.703-.03.219-.045.422-.045.61 0 .188-.015.359-.045.516-.03.157-.075.297-.135.422-.06.125-.135.234-.225.328-.09.094-.195.172-.315.234-.12.063-.255.11-.405.14-.15.032-.315.047-.495.047-.18 0-.345-.015-.495-.047-.15-.032-.285-.078-.405-.14-.12-.063-.225-.14-.315-.234-.09-.094-.165-.203-.225-.328-.06-.125-.105-.265-.135-.422-.03-.157-.045-.328-.045-.516 0-.188.015-.391.045-.61.03-.219.09-.453.18-.703.09-.25.225-.516.405-.797.18-.281.405-.563.675-.844.27-.281.585-.547.945-.797.36-.25.75-.469 1.17-.656.42-.188.87-.328 1.35-.422.48-.094.99-.14 1.53-.14.54 0 1.08.047 1.62.14.54.094 1.065.234 1.575.422.51.188.99.422 1.44.703.45.282.84.594 1.17.938.33.344.585.703.765 1.078.18.375.27.75.27 1.125z"/><circle cx="16.5" cy="12" r="3"/></svg>',
        ],
        'rss'       => [
            'label' => 'RSS',
            'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 11a9 9 0 0 1 9 9"/><path d="M4 4a16 16 0 0 1 16 16"/><circle cx="5" cy="19" r="1"/></svg>',
        ],
        'email'     => [
            'label' => 'Email',
            'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
        ],
        'custom'    => [
            'label' => __('自定义', 'kmax'),
            'svg'   => '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
        ],
    ];
}

function kmax_social_links(): array
{
    $icons = kmax_get_social_icons();
    $links = [];

    foreach ($icons as $slug => $meta) {
        $url = get_theme_mod('social_' . $slug, '');

        if (empty($url)) {
            continue;
        }

        $href = ($slug === 'email' && strpos($url, 'mailto:') !== 0)
            ? 'mailto:' . $url
            : $url;

        $links[] = [
            'slug' => $slug,
            'url' => esc_url($href),
            'label' => $meta['label'],
            'svg' => $meta['svg'],
        ];
    }

    return $links;
}

function kmax_render_social_links(string $wrapper_class = 'social', string $style = 'icon'): void
{
    $links = kmax_social_links();

    if (empty($links)) {
        return;
    }

    printf('<div class="%s" aria-label="%s">', esc_attr($wrapper_class), esc_attr__('社交链接', 'kmax'));

    foreach ($links as $link) {
        $target = ($link['slug'] === 'email') ? '' : ' target="_blank" rel="noopener"';

        if ($style === 'text') {
            printf(
                '<a href="%s" aria-label="%s"%s>%s</a>',
                esc_url($link['url']),
                esc_attr($link['label']),
                $target,
                esc_html($link['label'])
            );
        } else {
            printf(
                '<a href="%s" aria-label="%s"%s>%s</a>',
                esc_url($link['url']),
                esc_attr($link['label']),
                $target,
                $link['svg']
            );
        }
    }

    echo '</div>';
}
