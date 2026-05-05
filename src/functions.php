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

    wp_enqueue_script(
        'iconify',
        'https://code.iconify.design/3/3.1.1/iconify.min.js',
        [],
        '3.1.1',
        true
    );
    add_filter('script_loader_tag', static function ($tag, $handle) {
        if ($handle === 'iconify') {
            return str_replace(
                " src='",
                " integrity='sha384-Ok2uDHnWhbSMsjjXrs20mYHBe3BLztRYQuPMBhyLnjPNH7OqWdv/c8Bmv54yhfKR' crossorigin='anonymous' src='",
                $tag
            );
        }
        return $tag;
    }, 10, 2);
}
add_action('wp_enqueue_scripts', 'kmax_assets');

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

    // 品牌名称
    $wp_customize->add_setting('brand_name', [
        'default' => 'Geek',
        'transport' => 'refresh',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('brand_name', [
        'label' => __('品牌名称', 'kmax'),
        'section' => 'kmax_footer',
        'type' => 'text',
        'description' => __('显示在页脚终端区域的品牌名称，默认为 Geek。', 'kmax'),
    ]);

    // 品牌描述
    $wp_customize->add_setting('brand_description', [
        'default' => '热爱技术、拥抱开源，构建更好的开发者社区。',
        'transport' => 'refresh',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('brand_description', [
        'label' => __('品牌描述', 'kmax'),
        'section' => 'kmax_footer',
        'type' => 'textarea',
        'description' => __('显示在页脚品牌名称下方的个人说明。', 'kmax'),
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

    // 侧边栏个人简介
    $wp_customize->add_setting('sidebar_bio', [
        'default' => '专注于后端开发、云计算与系统设计，记录技术成长，分享实战经验。',
        'transport' => 'refresh',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    $wp_customize->add_control('sidebar_bio', [
        'label' => __('个人简介', 'kmax'),
        'section' => 'kmax_social',
        'type' => 'textarea',
        'description' => __('显示在侧边栏个人卡片中的简介文字。', 'kmax'),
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
            <style>
                .kmax-social-repeater .kmax-social-form { display: none; }
                .kmax-social-repeater .kmax-social-form.active { display: block; }
                .kmax-social-repeater .kmax-picker-dropdown { display: none; }
                .kmax-social-repeater .kmax-picker-dropdown.open { display: block; }
                .kmax-social-repeater .kmax-social-list { margin-bottom: 10px; }
                .kmax-social-repeater .kmax-social-empty { color: #999; font-style: italic; padding: 8px 0; font-size: 13px; }
                .kmax-social-repeater .kmax-social-item { background: #f9f9f9; border: 1px solid #ddd; border-radius: 4px; padding: 8px 10px; margin-bottom: 6px; }
                .kmax-social-repeater .kmax-social-item-inner { display: flex; align-items: center; gap: 10px; }
                .kmax-social-repeater .kmax-social-item-icon { width: 20px; height: 20px; flex-shrink: 0; }
                .kmax-social-repeater .kmax-social-item-label { color: #333; font-size: 13px; font-weight: 600; min-width: 80px; }
                .kmax-social-repeater .kmax-social-item-url { flex: 1; min-width: 0; color: #0073aa; font-size: 12px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
                .kmax-social-repeater .kmax-social-item-actions { display: flex; gap: 4px; flex-shrink: 0; }
                .kmax-social-repeater .kmax-social-edit { padding: 3px 8px; border: 1px solid #ddd; border-radius: 3px; background: #f0f0f0; color: #666; font-size: 11px; cursor: pointer; line-height: 1.4; height: 26px; }
                .kmax-social-repeater .kmax-social-edit:hover { border-color: #0073aa; color: #0073aa; }
                .kmax-social-repeater .kmax-social-delete { padding: 3px 8px; border: 1px solid #d54e21; border-radius: 3px; background: rgba(213,78,33,0.1); color: #d54e21; font-size: 11px; cursor: pointer; line-height: 1.4; height: 26px; }
                .kmax-social-repeater .kmax-social-delete:hover { background: rgba(213,78,33,0.2); }
                .kmax-social-repeater .kmax-social-form-title { display: block; color: #23282d; font-size: 14px; font-weight: 700; margin-bottom: 10px; }
                .kmax-social-repeater .kmax-social-form-row { margin-bottom: 10px; }
                .kmax-social-repeater .kmax-social-form-url { width: 100%; height: 36px; padding: 0 10px; border: 1px solid #ddd; border-radius: 4px; background: #fff; color: #333; font-size: 13px; outline: none; box-sizing: border-box; margin-bottom: 10px; }
                .kmax-social-repeater .kmax-social-form-url:focus { border-color: #0073aa; box-shadow: 0 0 0 1px #0073aa; }
                .kmax-social-repeater .kmax-social-form-actions { display: flex; gap: 6px; justify-content: flex-end; margin-top: 10px; }
                .kmax-social-repeater .kmax-social-form-confirm { display: inline-block; padding: 0 12px; border-radius: 3px; font-size: 13px; font-weight: 500; cursor: pointer; height: 30px; line-height: 28px; box-sizing: border-box; border: 1px solid #2271b1; background: #2271b1; color: #fff; text-decoration: none; text-shadow: none; box-shadow: none; }
                .kmax-social-repeater .kmax-social-form-confirm:hover { background: #135e96; border-color: #135e96; color: #fff; }
                .kmax-social-repeater .kmax-social-form-cancel { display: inline-block; padding: 0 12px; border-radius: 3px; font-size: 13px; font-weight: 500; cursor: pointer; height: 30px; line-height: 28px; box-sizing: border-box; border: 1px solid #2271b1; background: #f6f7f7; color: #2271b1; text-decoration: none; text-shadow: none; box-shadow: none; }
                .kmax-social-repeater .kmax-social-form-cancel:hover { background: #f0f0f1; border-color: #0a4b78; color: #0a4b78; }
                .kmax-social-repeater .kmax-icon-picker { position: relative; }
                .kmax-social-repeater .kmax-picker-trigger { display: inline-flex; align-items: center; gap: 8px; padding: 0 10px; border: 1px solid #ddd; border-radius: 4px; background: #fff; cursor: pointer; height: 30px; box-sizing: border-box; }
                .kmax-social-repeater .kmax-picker-trigger:hover { border-color: #0073aa; }
                .kmax-social-repeater .kmax-picker-trigger img { width: 16px; height: 16px; flex-shrink: 0; vertical-align: middle; }
                .kmax-social-repeater .kmax-picker-trigger span { color: #333; font-size: 13px; vertical-align: middle; }
                .kmax-social-repeater .kmax-picker-placeholder { color: #999 !important; }
                .kmax-social-repeater .kmax-picker-dropdown { position: fixed; z-index: 100000; background: #fff; border: 1px solid #ddd; border-radius: 4px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); padding: 8px; width: 300px; max-height: 260px; overflow: hidden; }
                .kmax-social-repeater .kmax-picker-search { width: 100%; padding: 6px 8px; border: 1px solid #ddd; border-radius: 4px; background: #f9f9f9; color: #333; font-size: 12px; outline: none; box-sizing: border-box; margin-bottom: 6px; }
                .kmax-social-repeater .kmax-picker-search:focus { border-color: #0073aa; box-shadow: 0 0 0 1px #0073aa; }
                .kmax-social-repeater .kmax-picker-options { max-height: 200px; overflow-y: auto; display: grid; grid-template-columns: repeat(4, 1fr); gap: 4px; }
                .kmax-social-repeater .kmax-icon-option { display: flex; flex-direction: column; align-items: center; gap: 2px; padding: 8px 4px; border: 1px solid transparent; border-radius: 4px; cursor: pointer; transition: background 100ms, border-color 100ms; }
                .kmax-social-repeater .kmax-icon-option:hover { background: #f0f0f0; border-color: #ddd; }
                .kmax-social-repeater .kmax-icon-option.selected { background: rgba(0,115,170,0.08); border-color: #0073aa; }
                .kmax-social-repeater .kmax-icon-option img { width: 20px; height: 20px; filter: invert(0); }
                .kmax-social-repeater .kmax-icon-option span { font-size: 10px; color: #666; text-align: center; line-height: 1.1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 100%; }
                .kmax-social-repeater .kmax-social-form { background: #fff; border: 1px solid #ddd; border-radius: 6px; padding: 12px; margin-bottom: 8px; }
            </style>
            <label>
                <span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
                <?php if (!empty($this->description)) : ?>
                    <span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
                <?php endif; ?>
                <div class="kmax-social-repeater" data-initial="<?php echo esc_attr($json ?: '[]'); ?>">
                    <input type="hidden" class="kmax-social-hidden" value="<?php echo esc_attr($json ?: '[]'); ?>" <?php $this->link(); ?>>
                    <div class="kmax-social-form">
                        <span class="kmax-social-form-title">新增社交链接</span>
                        <div class="kmax-social-form-row">
                            <div class="kmax-icon-picker">
                                <div class="kmax-picker-trigger"><span class="kmax-picker-placeholder">-- 选择图标 --</span></div>
                                <div class="kmax-picker-dropdown">
                                    <input type="text" class="kmax-picker-search" placeholder="搜索图标..." autocomplete="off" />
                                    <div class="kmax-picker-options">
                                        <?php
                                        $icons = [
                                            ['github','GitHub'],['x','X (Twitter)'],['twitter','Twitter'],
                                            ['facebook','Facebook'],['instagram','Instagram'],['linkedin','LinkedIn'],
                                            ['youtube','YouTube'],['tiktok','TikTok'],['reddit','Reddit'],
                                            ['pinterest','Pinterest'],['whatsapp','WhatsApp'],['telegram','Telegram'],
                                            ['snapchat','Snapchat'],['discord','Discord'],['slack','Slack'],
                                            ['twitch','Twitch'],['steam','Steam'],['spotify','Spotify'],
                                            ['wechat','微信'],['sinaweibo','微博'],['qq','QQ'],
                                            ['bilibili','哔哩哔哩'],['mastodon','Mastodon'],['signal','Signal'],
                                            ['messenger','Messenger'],['threads','Threads'],['bluesky','Bluesky'],
                                            ['tumblr','Tumblr'],['vimeo','Vimeo'],['flickr','Flickr'],
                                            ['medium','Medium'],['wordpress','WordPress'],['behance','Behance'],
                                            ['dribbble','Dribbble'],['soundcloud','SoundCloud'],['patreon','Patreon'],
                                            ['kickstarter','Kickstarter'],['git','Git'],['gitlab','GitLab'],
                                            ['bitbucket','Bitbucket'],['docker','Docker'],['npm','npm'],
                                            ['codepen','CodePen'],['stackoverflow','Stack Overflow'],
                                            ['rss','RSS'],['email','Email'],['link','链接'],
                                            ['google','Google'],['apple','Apple'],['amazon','Amazon'],
                                            ['microsoft','Microsoft'],['paypal','PayPal'],['cloudflare','Cloudflare'],
                                        ];
                                        foreach ($icons as $ic) {
                                            $slug = $ic[0];
                                            $label = $ic[1];
                                            $url = 'https://api.iconify.design/simple-icons/' . $slug . '.svg';
                                            echo '<div class="kmax-icon-option" data-slug="' . esc_attr($slug) . '">'
                                                . '<img src="' . esc_url($url) . '" alt="" onerror="this.style.opacity=\'0.15\'" />'
                                                . '<span>' . esc_html($label) . '</span></div>';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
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

function kmax_avatar_initial_from_name(string $name): string
{
    $name = trim(wp_strip_all_tags($name));
    $name = $name !== '' ? $name : trim((string) get_bloginfo('name'));
    $name = $name !== '' ? $name : trim(kmax_get_brand_name());
    $name = $name !== '' ? $name : 'K';

    $initial = function_exists('mb_substr') ? mb_substr($name, 0, 1, 'UTF-8') : substr($name, 0, 1);
    return function_exists('mb_strtoupper') ? mb_strtoupper($initial, 'UTF-8') : strtoupper($initial);
}

function kmax_avatar_name_from_source($id_or_email, string $alt = ''): string
{
    if ($id_or_email instanceof WP_Comment) {
        return (string) $id_or_email->comment_author;
    }

    if ($id_or_email instanceof WP_User) {
        return (string) $id_or_email->display_name;
    }

    if (is_numeric($id_or_email)) {
        $user = get_user_by('id', (int) $id_or_email);
        if ($user instanceof WP_User) {
            return (string) $user->display_name;
        }
    }

    if (is_string($id_or_email) && is_email($id_or_email)) {
        $user = get_user_by('email', $id_or_email);
        if ($user instanceof WP_User) {
            return (string) $user->display_name;
        }

        return strstr($id_or_email, '@', true) ?: $id_or_email;
    }

    return $alt;
}

function kmax_default_avatar_markup(int $size = 96, string $name = ''): string
{
    $size = max(24, $size);
    $label = trim($name) !== '' ? $name : get_bloginfo('name');

    return sprintf(
        '<span class="avatar kmax-default-avatar" style="width:%1$dpx;height:%1$dpx;font-size:%2$dpx;" role="img" aria-label="%3$s">%4$s</span>',
        $size,
        max(14, (int) floor($size * 0.48)),
        esc_attr($label),
        esc_html(kmax_avatar_initial_from_name($label))
    );
}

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
        // 检查是否已存在同 slug 的页面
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

    // 创建（或复用）导航菜单并添加页面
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
        // 检查菜单项是否已存在，避免重复添加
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

    // 注册为主菜单
    $locations = get_theme_mod('nav_menu_locations', []);
    $locations['primary'] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
}
add_action('after_switch_theme', 'kmax_auto_setup_archive_pages');

function kmax_filter_default_avatar($avatar, $id_or_email, $size, $default, $alt, $args)
{
    if (!($id_or_email instanceof WP_Comment) && !empty($args['found_avatar'])) {
        return $avatar;
    }

    return kmax_default_avatar_markup((int) $size, kmax_avatar_name_from_source($id_or_email, (string) $alt));
}
add_filter('get_avatar', 'kmax_filter_default_avatar', 10, 6);
