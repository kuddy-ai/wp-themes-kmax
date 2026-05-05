<?php

if (!defined('ABSPATH')) {
    exit;
}

function kmax_customize_register($wp_customize): void
{
    // Theme style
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

    // Footer
    $wp_customize->add_section('kmax_footer', [
        'title' => __('底部信息', 'kmax'),
        'priority' => 40,
    ]);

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

    // Social
    $wp_customize->add_section('kmax_social', [
        'title' => __('社交链接', 'kmax'),
        'priority' => 35,
    ]);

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
