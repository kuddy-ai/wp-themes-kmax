<?php
/**
 * 自定义器模块
 *
 * 包含主题自定义器设置、社交链接控件和品牌信息配置。
 *
 * @package KMAX
 * @since 0.3.3
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 注册主题自定义器设置。
 *
 * @param WP_Customize_Manager $wp_customize WordPress 自定义器管理器实例.
 *
 * @since 0.1.0
 */
function kmax_customize_register( $wp_customize ): void {
	// Theme style section.
	$wp_customize->add_section(
		'kmax_style',
		array(
			'title'    => __( '主题风格', 'kmax' ),
			'priority' => 30,
		)
	);

	$wp_customize->add_setting(
		'theme_style',
		array(
			'default'           => 'default',
			'transport'         => 'refresh',
			'sanitize_callback' => 'kmax_sanitize_theme_style',
		)
	);

	$wp_customize->add_control(
		'theme_style',
		array(
			'label'       => __( '设计风格', 'kmax' ),
			'section'     => 'kmax_style',
			'type'        => 'select',
			'choices'     => array(
				'default' => __( '极客绿', 'kmax' ),
				'style2'  => __( '赛博紫', 'kmax' ),
			),
			'description' => __( '选择主题的配色风格。', 'kmax' ),
		)
	);

	$wp_customize->add_setting(
		'enable_demo_views',
		array(
			'default'           => true,
			'transport'         => 'refresh',
			'sanitize_callback' => 'kmax_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'enable_demo_views',
		array(
			'label'       => __( '显示占位阅读量', 'kmax' ),
			'section'     => 'kmax_style',
			'type'        => 'checkbox',
			'description' => __( '未安装 Post Views Counter、WP-PostViews 等浏览量统计插件时，是否显示演示用的占位阅读量。关闭后阅读量将显示为 0。', 'kmax' ),
		)
	);

	// Login page section.
	$wp_customize->add_section(
		'kmax_login',
		array(
			'title'    => __( '登录页面', 'kmax' ),
			'priority' => 32,
		)
	);

	$wp_customize->add_setting(
		'login_enable',
		array(
			'default'           => true,
			'transport'         => 'refresh',
			'sanitize_callback' => 'kmax_sanitize_checkbox',
		)
	);

	$wp_customize->add_control(
		'login_enable',
		array(
			'label'       => __( '启用 KMAX 登录页样式', 'kmax' ),
			'section'     => 'kmax_login',
			'type'        => 'checkbox',
			'description' => __( '使用 KMAX 主题风格美化 /wp-login.php 页面（深色背景、霓虹配色、品牌 Logo）。关闭后恢复 WordPress 默认登录页。', 'kmax' ),
		)
	);

	$wp_customize->add_setting(
		'login_background_image',
		array(
			'default'           => '',
			'transport'         => 'refresh',
			'sanitize_callback' => 'esc_url_raw',
		)
	);

	if ( class_exists( 'WP_Customize_Image_Control' ) ) {
		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'login_background_image',
				array(
					'label'       => __( '登录页背景图', 'kmax' ),
					'section'     => 'kmax_login',
					'description' => __( '可选。上传一张图片作为登录页背景（建议宽度 ≥ 1920px）。留空时使用主题默认的深色渐晕网格。', 'kmax' ),
				)
			)
		);
	}

	$wp_customize->add_setting(
		'login_footer_text',
		array(
			'default'           => '',
			'transport'         => 'refresh',
			'sanitize_callback' => 'wp_kses_post',
		)
	);

	$wp_customize->add_control(
		'login_footer_text',
		array(
			'label'       => __( '登录页底部文案', 'kmax' ),
			'section'     => 'kmax_login',
			'type'        => 'textarea',
			'description' => __( '显示在登录表单下方的自定义文案，支持基础 HTML（如 <a> 链接）。可用于放置备案号、版权声明或返回首页链接。留空则不显示。', 'kmax' ),
		)
	);

	// Footer section.
	$wp_customize->add_section(
		'kmax_footer',
		array(
			'title'    => __( '底部信息', 'kmax' ),
			'priority' => 40,
		)
	);

	$wp_customize->add_setting(
		'brand_name',
		array(
			'default'           => 'Geek',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'brand_name',
		array(
			'label'       => __( '品牌名称', 'kmax' ),
			'section'     => 'kmax_footer',
			'type'        => 'text',
			'description' => __( '显示在页脚终端区域的品牌名称，默认为 Geek。', 'kmax' ),
		)
	);

	$wp_customize->add_setting(
		'brand_description',
		array(
			'default'           => '热爱技术、拥抱开源，构建更好的开发者社区。',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'brand_description',
		array(
			'label'       => __( '品牌描述', 'kmax' ),
			'section'     => 'kmax_footer',
			'type'        => 'textarea',
			'description' => __( '显示在页脚品牌名称下方的个人说明。', 'kmax' ),
		)
	);

	$wp_customize->add_setting(
		'footer_menu',
		array(
			'default'           => '',
			'transport'         => 'refresh',
			'sanitize_callback' => 'absint',
		)
	);

	$footer_choices = array( '' => __( '-- 请选择菜单 --', 'kmax' ) );
	foreach ( wp_get_nav_menus() as $menu ) {
		$footer_choices[ $menu->term_id ] = $menu->name;
	}

	$wp_customize->add_control(
		'footer_menu',
		array(
			'label'       => __( '底部导航菜单', 'kmax' ),
			'section'     => 'kmax_footer',
			'type'        => 'select',
			'choices'     => $footer_choices,
			'description' => __( '选择要在网站底部显示的导航菜单。', 'kmax' ),
		)
	);

	$wp_customize->add_setting(
		'links_menu',
		array(
			'default'           => '',
			'transport'         => 'refresh',
			'sanitize_callback' => 'absint',
		)
	);

	$links_choices = array( '' => __( '-- 请选择菜单 --', 'kmax' ) );
	foreach ( wp_get_nav_menus() as $menu ) {
		$links_choices[ $menu->term_id ] = $menu->name;
	}

	$wp_customize->add_control(
		'links_menu',
		array(
			'label'       => __( '友情链接菜单', 'kmax' ),
			'section'     => 'kmax_footer',
			'type'        => 'select',
			'choices'     => $links_choices,
			'description' => __( '选择要在网站底部显示的友情链接菜单。', 'kmax' ),
		)
	);

	$wp_customize->add_setting(
		'icp_number',
		array(
			'default'           => '',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'icp_number',
		array(
			'label'       => __( 'ICP 备案号', 'kmax' ),
			'section'     => 'kmax_footer',
			'type'        => 'text',
			'description' => __( '填写你的 ICP 备案号，系统会自动读取 WordPress 设置中的备案号作为回退。', 'kmax' ),
		)
	);

	// Social section.
	$wp_customize->add_section(
		'kmax_social',
		array(
			'title'    => __( '社交链接', 'kmax' ),
			'priority' => 35,
		)
	);

	$wp_customize->add_setting(
		'sidebar_bio',
		array(
			'default'           => '专注于后端开发、云计算与系统设计，记录技术成长，分享实战经验。',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'sidebar_bio',
		array(
			'label'       => __( '个人简介', 'kmax' ),
			'section'     => 'kmax_social',
			'type'        => 'textarea',
			'description' => __( '显示在侧边栏个人卡片中的简介文字。', 'kmax' ),
		)
	);

	$wp_customize->add_setting(
		'visit_count',
		array(
			'default'           => '',
			'transport'         => 'refresh',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	$wp_customize->add_control(
		'visit_count',
		array(
			'label'       => __( '访问量', 'kmax' ),
			'section'     => 'kmax_social',
			'type'        => 'text',
			'description' => __( '在侧边栏统计卡片中手动显示一个访问量（如 "32.6k"）。留空时主题会自动从 Post Views Counter、WP-PostViews 等阅读量插件聚合站点总访问量；两者都没有时会在 Demo 环境下显示占位值。', 'kmax' ),
		)
	);

	$wp_customize->add_setting(
		'social_links',
		array(
			'default'           => array(),
			'transport'         => 'refresh',
			'sanitize_callback' => 'kmax_sanitize_social_links',
		)
	);

	if ( class_exists( 'KMAX_Social_Repeater_Control' ) ) {
		$wp_customize->add_control(
			new KMAX_Social_Repeater_Control(
				$wp_customize,
				'social_links',
				array(
					'label'       => __( '社交链接', 'kmax' ),
					'section'     => 'kmax_social',
					'description' => __( '点击"新增"添加社交链接，选择图标后填写 URL。留空的条目不会保存。', 'kmax' ),
				)
			)
		);
	}
}
add_action( 'customize_register', 'kmax_customize_register' );

/**
 * 清洗主题风格设置值。
 *
 * @param string $value 用户输入的值.
 *
 * @return string 清洗后的有效值（'default' 或 'style2'）。
 *
 * @since 0.1.0
 */
function kmax_sanitize_theme_style( string $value ): string {
	return in_array( $value, array( 'default', 'style2' ), true ) ? $value : 'default';
}

/**
 * 清洗复选框设置值。
 *
 * @param mixed $value 用户输入的值.
 *
 * @return bool 清洗后的布尔值.
 *
 * @since 0.4.0
 */
function kmax_sanitize_checkbox( $value ): bool {
	return (bool) $value;
}
