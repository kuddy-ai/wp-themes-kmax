<?php
/**
 * 前台用户系统 - 表单处理器
 *
 * 通过 admin-post.php 接收注册/登录/资料/改密 4 类表单提交，
 * 校验完成后使用提示码 + URL query 的方式重定向回源页.
 *
 * 每个处理器都：
 *  1. 验证 nonce，失败则以 invalid_nonce 提示返回.
 *  2. 从 $_POST 读取、unslash + sanitize，绝不直接信任原始输入.
 *  3. 失败时重定向回源页并带错误提示码；成功时跳转到用户中心 / 登录页.
 *
 * 钩子在 bootstrap.php 中统一注册.
 *
 * @package KMAX
 * @since 0.4.0
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 从 $_POST 中安全读取一个字符串字段.
 *
 * 会自动做 wp_unslash + sanitize_text_field，适用于用户名、昵称、姓名等短字段.
 *
 * @since 0.4.0
 *
 * @param string $key      字段名.
 * @param string $fallback 未提交时返回的回退值.
 * @return string 清洗后的字符串.
 */
function kmax_user_system_post_text( string $key, string $fallback = '' ): string {
	if ( ! isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce is verified by caller handler.
		return $fallback;
	}

	return sanitize_text_field( wp_unslash( $_POST[ $key ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- See above.
}

/**
 * 从 $_POST 中读取原始密码字段（不做 sanitize，保留特殊字符）.
 *
 * 仅做 wp_unslash。密码不应经过 sanitize_text_field，否则会被裁剪空白等字符，
 * 导致用户输入与最终保存值不一致.
 *
 * @since 0.4.0
 *
 * @param string $key 字段名.
 * @return string 原始密码字符串.
 */
function kmax_user_system_post_password( string $key ): string {
	if ( ! isset( $_POST[ $key ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce is verified by caller handler.
		return '';
	}

	return (string) wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Password must not be sanitized; it is hashed by wp_set_password / wp_check_password downstream.
}

/**
 * 获取表单返回地址：优先 _wp_http_referer，否则使用指定回退 URL.
 *
 * 限制为站内 URL；外部来源会被忽略，避免开放跳转.
 *
 * @since 0.4.0
 *
 * @param string $fallback 回退 URL.
 * @return string 站内返回地址.
 */
function kmax_user_system_form_return_url( string $fallback ): string {
	$referer = isset( $_POST['_wp_http_referer'] ) ? esc_url_raw( wp_unslash( $_POST['_wp_http_referer'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce is verified by caller handler.
	if ( '' === $referer ) {
		return $fallback;
	}

	$home = home_url( '/' );
	if ( 0 !== strpos( $referer, $home ) ) {
		return $fallback;
	}

	return $referer;
}

/*
========================================================================
 * 注册
 * ========================================================================
 */

/**
 * 处理前台注册表单提交.
 *
 * 挂在 `admin_post_nopriv_kmax_register`（仅游客使用）.
 * 注册流程：nonce -> 字段非空 -> 邮箱格式 -> 密码长度 -> 密码一致
 *         -> 用户名重复 -> 邮箱重复 -> 创建用户（强制 subscriber）
 *         -> 自动登录 -> 跳转用户中心.
 *
 * @since 0.4.0
 */
function kmax_user_system_handle_register(): void {
	$register_url = kmax_user_system_get_page_url( 'kmax_user_register' );
	$return_url   = kmax_user_system_form_return_url( $register_url );

	if ( ! isset( $_POST['_kmax_register_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['_kmax_register_nonce'] ) ), 'kmax_register' ) ) {
		kmax_user_system_redirect( $return_url, 'invalid_nonce' );
	}

	$username  = kmax_user_system_post_text( 'kmax_username' );
	$email     = sanitize_email( wp_unslash( $_POST['kmax_email'] ?? '' ) );
	$password  = kmax_user_system_post_password( 'kmax_password' );
	$password2 = kmax_user_system_post_password( 'kmax_password_confirm' );

	if ( '' === $username || '' === $email || '' === $password || '' === $password2 ) {
		kmax_user_system_redirect( $return_url, 'register_empty_field' );
	}

	if ( ! is_email( $email ) ) {
		kmax_user_system_redirect( $return_url, 'register_bad_email' );
	}

	if ( mb_strlen( $password ) < 8 ) {
		kmax_user_system_redirect( $return_url, 'register_short_pass' );
	}

	if ( $password !== $password2 ) {
		kmax_user_system_redirect( $return_url, 'register_pass_mismatch' );
	}

	if ( username_exists( $username ) ) {
		kmax_user_system_redirect( $return_url, 'register_user_exists' );
	}

	if ( email_exists( $email ) ) {
		kmax_user_system_redirect( $return_url, 'register_email_exists' );
	}

	$user_id = wp_insert_user(
		array(
			'user_login' => $username,
			'user_email' => $email,
			'user_pass'  => $password,
			'role'       => 'subscriber',
		)
	);

	if ( is_wp_error( $user_id ) || ! $user_id ) {
		kmax_user_system_redirect( $return_url, 'register_failed' );
	}

	// 注册成功后自动登录.
	wp_set_current_user( (int) $user_id );
	wp_set_auth_cookie( (int) $user_id, true );

	/**
	 * 注册完成钩子（用户已创建并登录）.
	 *
	 * @since 0.4.0
	 *
	 * @param int $user_id 新用户 ID.
	 */
	do_action( 'kmax_user_system_after_register', (int) $user_id );

	$center_url = kmax_user_system_get_page_url( 'kmax_user_center' );
	kmax_user_system_redirect( $center_url, 'register_success' );
}

/*
========================================================================
 * 登录
 * ========================================================================
 */

/**
 * 处理前台登录表单提交.
 *
 * 挂在 `admin_post_nopriv_kmax_login`（仅游客使用；已登录用户不应该提交此表单）.
 *
 * @since 0.4.0
 */
function kmax_user_system_handle_login(): void {
	$login_url  = kmax_user_system_get_page_url( 'kmax_user_login' );
	$return_url = kmax_user_system_form_return_url( $login_url );

	if ( ! isset( $_POST['_kmax_login_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['_kmax_login_nonce'] ) ), 'kmax_login' ) ) {
		kmax_user_system_redirect( $return_url, 'invalid_nonce' );
	}

	$login    = kmax_user_system_post_text( 'kmax_login' );
	$password = kmax_user_system_post_password( 'kmax_password' );
	$remember = ! empty( $_POST['kmax_remember'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce verified above.

	if ( '' === $login || '' === $password ) {
		kmax_user_system_redirect( $return_url, 'login_empty_field' );
	}

	$creds = array(
		'user_login'    => $login,
		'user_password' => $password,
		'remember'      => $remember,
	);

	$user = wp_signon( $creds, is_ssl() );

	if ( is_wp_error( $user ) ) {
		kmax_user_system_redirect( $return_url, 'login_failed' );
	}

	$target = kmax_user_system_is_admin( (int) $user->ID )
		? admin_url()
		: kmax_user_system_get_page_url( 'kmax_user_center' );

	kmax_user_system_redirect( $target );
}

/*
========================================================================
 * 修改资料
 * ========================================================================
 */

/**
 * 处理个人资料更新表单.
 *
 * 仅允许修改白名单字段：display_name / first_name / last_name / description / user_email.
 * 不允许修改 user_login、role、ID 等敏感字段.
 *
 * 挂在 `admin_post_kmax_profile_update`（已登录用户）.
 *
 * @since 0.4.0
 */
function kmax_user_system_handle_profile_update(): void {
	$profile_url = kmax_user_system_get_page_url( 'kmax_user_profile' );
	$return_url  = kmax_user_system_form_return_url( $profile_url );

	if ( ! is_user_logged_in() ) {
		kmax_user_system_redirect( kmax_user_system_get_page_url( 'kmax_user_login' ) );
	}

	if ( ! isset( $_POST['_kmax_profile_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['_kmax_profile_nonce'] ) ), 'kmax_profile_update' ) ) {
		kmax_user_system_redirect( $return_url, 'invalid_nonce' );
	}

	$current = wp_get_current_user();
	$user_id = (int) $current->ID;

	$email = sanitize_email( wp_unslash( $_POST['kmax_email'] ?? '' ) );
	if ( '' === $email || ! is_email( $email ) ) {
		kmax_user_system_redirect( $return_url, 'profile_bad_email' );
	}

	if ( $email !== $current->user_email ) {
		$owner = email_exists( $email );
		if ( $owner && (int) $owner !== $user_id ) {
			kmax_user_system_redirect( $return_url, 'profile_email_taken' );
		}
	}

	$data = array(
		'ID'           => $user_id,
		'user_email'   => $email,
		'display_name' => kmax_user_system_post_text( 'kmax_display_name', $current->display_name ),
		'first_name'   => kmax_user_system_post_text( 'kmax_first_name' ),
		'last_name'    => kmax_user_system_post_text( 'kmax_last_name' ),
		'description'  => sanitize_textarea_field( wp_unslash( $_POST['kmax_description'] ?? '' ) ),
	);

	$result = wp_update_user( $data );

	if ( is_wp_error( $result ) ) {
		kmax_user_system_redirect( $return_url, 'profile_failed' );
	}

	/**
	 * 资料保存完成钩子.
	 *
	 * @since 0.4.0
	 *
	 * @param int $user_id 用户 ID.
	 */
	do_action( 'kmax_user_system_after_profile_update', $user_id );

	kmax_user_system_redirect( $return_url, 'profile_saved' );
}

/*
========================================================================
 * 修改密码
 * ========================================================================
 */

/**
 * 处理密码修改表单.
 *
 * 挂在 `admin_post_kmax_password_change`（已登录用户）.
 * 流程：nonce -> 登录态 -> 三字段非空 -> 当前密码正确 -> 新密码长度
 *      -> 两次新密码一致 -> wp_set_password + 重发 auth cookie 保持登录.
 *
 * @since 0.4.0
 */
function kmax_user_system_handle_password_change(): void {
	$password_url = kmax_user_system_get_page_url( 'kmax_user_password' );
	$return_url   = kmax_user_system_form_return_url( $password_url );

	if ( ! is_user_logged_in() ) {
		kmax_user_system_redirect( kmax_user_system_get_page_url( 'kmax_user_login' ) );
	}

	if ( ! isset( $_POST['_kmax_password_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['_kmax_password_nonce'] ) ), 'kmax_password_change' ) ) {
		kmax_user_system_redirect( $return_url, 'invalid_nonce' );
	}

	$current_pass = kmax_user_system_post_password( 'kmax_current_password' );
	$new_pass     = kmax_user_system_post_password( 'kmax_new_password' );
	$confirm_pass = kmax_user_system_post_password( 'kmax_new_password_confirm' );

	if ( '' === $current_pass || '' === $new_pass || '' === $confirm_pass ) {
		kmax_user_system_redirect( $return_url, 'password_empty' );
	}

	$user = wp_get_current_user();

	if ( ! wp_check_password( $current_pass, $user->user_pass, $user->ID ) ) {
		kmax_user_system_redirect( $return_url, 'password_wrong_current' );
	}

	if ( mb_strlen( $new_pass ) < 8 ) {
		kmax_user_system_redirect( $return_url, 'password_too_short' );
	}

	if ( $new_pass !== $confirm_pass ) {
		kmax_user_system_redirect( $return_url, 'password_mismatch' );
	}

	wp_set_password( $new_pass, (int) $user->ID );

	// wp_set_password 会清空 auth cookie；重新设置以保持登录状态.
	wp_clear_auth_cookie();
	wp_set_current_user( (int) $user->ID );
	wp_set_auth_cookie( (int) $user->ID, true );

	/**
	 * 密码更新完成钩子.
	 *
	 * @since 0.4.0
	 *
	 * @param int $user_id 用户 ID.
	 */
	do_action( 'kmax_user_system_after_password_change', (int) $user->ID );

	kmax_user_system_redirect( $return_url, 'password_changed' );
}
