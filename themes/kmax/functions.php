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

    // Load Iconify JS if social links are configured
    $social_links = kmax_social_links();
    if (!empty($social_links)) {
        wp_enqueue_script(
            'iconify',
            'https://code.iconify.design/3/3.1.1/iconify.min.js',
            [],
            '3.1.1',
            true
        );
    }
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

    // 社交链接（repeater）
    $wp_customize->add_section('kmax_social', [
        'title' => __('社交链接', 'kmax'),
        'priority' => 35,
    ]);

    $wp_customize->add_setting('social_links', [
        'default' => [],
        'transport' => 'refresh',
        'sanitize_callback' => 'kmax_sanitize_social_links',
    ]);

    if (class_exists('KMAX_Social_Repeater_Control')) {
        $wp_customize->add_control(new KMAX_Social_Repeater_Control($wp_customize, 'social_links', [
            'label' => __('社交链接', 'kmax'),
            'section' => 'kmax_social',
            'description' => __('点击"新增"添加社交链接，选择图标后填写 URL。留空的条目不会保存。', 'kmax'),
        ]));
    }
}
add_action('customize_register', 'kmax_customize_register');

/**
 * Customizer repeater control for social links.
 */
if (class_exists('WP_Customize_Control')) {
    class KMAX_Social_Repeater_Control extends WP_Customize_Control
    {
        public $type = 'social_repeater';

        public function enqueue()
        {
            wp_enqueue_script(
                'kmax-social-repeater',
                get_template_directory_uri() . '/assets/js/social-repeater.js',
                ['jquery'],
                wp_get_theme()->get('Version'),
                true
            );
        }

        public function render_content()
        {
            $value = $this->value();
            $json = is_array($value) ? wp_json_encode($value) : $value;
            ?>
            <label>
                <span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
                <?php if (!empty($this->description)) : ?>
                    <span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
                <?php endif; ?>
                <div class="kmax-social-repeater">
                    <input type="hidden" class="kmax-social-hidden" value="<?php echo esc_attr($json ?: '[]'); ?>" <?php $this->link(); ?>>
                    <div class="kmax-social-form">
                        <span class="kmax-social-form-title">新增社交链接</span>
                        <div class="kmax-social-form-row">
                            <select class="kmax-social-form-select"></select>
                            <div class="kmax-social-form-icon-preview"><span>?</span></div>
                        </div>
                        <input type="text" class="kmax-social-form-url" placeholder="https://github.com/..." />
                        <div class="kmax-social-form-actions">
                            <button type="button" class="button kmax-social-form-cancel">取消</button>
                            <button type="button" class="button kmax-social-form-confirm">添加</button>
                        </div>
                    </div>
                    <div class="kmax-social-list"></div>
                    <button type="button" class="button kmax-social-add">+ 新增</button>
                </div>
            </label>
            <?php
        }
    }
}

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

function kmax_sanitize_social_links($value): array
{
    if (empty($value)) {
        return [];
    }

    $data = json_decode($value, true);
    if (!is_array($data)) {
        return [];
    }

    $sanitized = [];
    foreach ($data as $item) {
        if (empty($item['icon']) || empty($item['url'])) {
            continue;
        }
        $sanitized[] = [
            'icon' => sanitize_key($item['icon']),
            'url' => esc_url_raw($item['url']),
        ];
    }

    return $sanitized;
}

function kmax_social_links(): array
{
    $links = get_theme_mod('social_links', []);
    if (!is_array($links)) {
        return [];
    }

    $result = [];
    foreach ($links as $link) {
        $icon = $link['icon'] ?? '';
        $url = $link['url'] ?? '';

        if (empty($icon) || empty($url)) {
            continue;
        }

        $result[] = [
            'icon' => $icon,
            'url' => esc_url($url),
            'icon_url' => 'https://api.iconify.design/simple-icons/' . $icon . '.svg',
        ];
    }

    return $result;
}

function kmax_render_social_links(string $wrapper_class = 'social', string $style = 'icon'): void
{
    $links = kmax_social_links();

    if (empty($links)) {
        return;
    }

    printf('<div class="%s" aria-label="%s">', esc_attr($wrapper_class), esc_attr__('社交链接', 'kmax'));

    foreach ($links as $link) {
        $target = ($link['icon'] === 'email') ? '' : ' target="_blank" rel="noopener"';

        if ($style === 'text') {
            printf(
                '<a href="%s" aria-label="%s"%s>%s</a>',
                esc_url($link['url']),
                esc_attr($link['icon']),
                $target,
                esc_html($link['icon'])
            );
        } else {
            printf(
                '<a href="%s" aria-label="%s"%s><span class="kmax-social-icon iconify" data-icon="simple-icons:%s"></span></a>',
                esc_url($link['url']),
                esc_attr($link['icon']),
                $target,
                esc_attr($link['icon'])
            );
        }
    }

    echo '</div>';
}
