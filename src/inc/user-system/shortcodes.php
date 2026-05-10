<?php
/**
 * 前台用户系统 - Shortcode 注册与渲染
 *
 * 提供 5 个 shortcode：
 *  - [kmax_user_login]    登录表单
 *  - [kmax_user_register] 注册表单
 *  - [kmax_user_center]   用户中心首页（信息 + 导航）
 *  - [kmax_user_profile]  修改个人资料
 *  - [kmax_user_password] 修改密码
 *
 * 所有 shortcode 在被渲染时自动 enqueue `kmax-user-system` 样式表（见 bootstrap.php），
 * 保证无多余资源加载.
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
 * 标记当前页面用到了用户系统 shortcode，供样式按需 enqueue.
 *
 * @since 0.4.0
 */
function kmax_user_system_mark_active(): void {
	$GLOBALS['kmax_user_system_active'] = true;
}

/**
 * 渲染"请先登录"提示片段，用于用户中心等需要登录的页面.
 *
 * @since 0.4.0
 *
 * @return string HTML.
 */
function kmax_user_system_render_login_required(): string {
	$login_url = esc_url( kmax_user_system_get_page_url( 'kmax_user_login' ) );

	return sprintf(
		'<div class="kmax-us-card"><p>%1$s <a class="kmax-us-link" href="%2$s">%3$s</a></p></div>',
		esc_html__( '请先登录后再访问此页面。', 'kmax' ),
		$login_url,
		esc_html__( '前往登录', 'kmax' )
	);
}

/*
========================================================================
 * 登录表单
 * ========================================================================
 */

/**
 * [kmax_user_login] shortcode.
 *
 * 已登录用户会看到一条提示与用户中心链接；游客看到登录表单.
 *
 * @since 0.4.0
 *
 * @param array $atts Shortcode attributes (unused).
 * @return string HTML.
 */
function kmax_user_system_render_login( $atts = array() ): string {
	unset( $atts );
	kmax_user_system_mark_active();

	if ( is_user_logged_in() ) {
		$center_url = esc_url( kmax_user_system_get_page_url( 'kmax_user_center' ) );
		return sprintf(
			'<div class="kmax-us-card"><p>%1$s <a class="kmax-us-link" href="%2$s">%3$s</a></p></div>',
			esc_html__( '你已登录。', 'kmax' ),
			$center_url,
			esc_html__( '进入用户中心', 'kmax' )
		);
	}

	$notice = kmax_user_system_render_notice();

	ob_start();
	?>
	<div class="kmax-us-card">
		<h2 class="kmax-us-title"><?php esc_html_e( '登录', 'kmax' ); ?></h2>
		<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Notice HTML已在 render_notice 内部 esc_html. ?>
		<form class="kmax-us-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="kmax_login" />
			<?php wp_nonce_field( 'kmax_login', '_kmax_login_nonce' ); ?>

			<label class="kmax-us-label" for="kmax_login"><?php esc_html_e( '账号', 'kmax' ); ?></label>
			<input class="kmax-us-input" type="text" id="kmax_login" name="kmax_login" required autocomplete="username" placeholder="<?php esc_attr_e( '用户名或邮箱', 'kmax' ); ?>" />

			<label class="kmax-us-label" for="kmax_password"><?php esc_html_e( '密码', 'kmax' ); ?></label>
			<input class="kmax-us-input" type="password" id="kmax_password" name="kmax_password" required autocomplete="current-password" />

			<label class="kmax-us-check">
				<input type="checkbox" name="kmax_remember" value="1" />
				<?php esc_html_e( '记住我', 'kmax' ); ?>
			</label>

			<button class="kmax-us-button" type="submit"><?php esc_html_e( '登录', 'kmax' ); ?></button>
		</form>
		<p class="kmax-us-aside">
			<?php esc_html_e( '还没有账号？', 'kmax' ); ?>
			<a class="kmax-us-link" href="<?php echo esc_url( kmax_user_system_get_page_url( 'kmax_user_register' ) ); ?>"><?php esc_html_e( '立即注册', 'kmax' ); ?></a>
		</p>
	</div>
	<?php
	return (string) ob_get_clean();
}

/*
========================================================================
 * 注册表单
 * ========================================================================
 */

/**
 * [kmax_user_register] shortcode.
 *
 * @since 0.4.0
 *
 * @param array $atts Shortcode attributes (unused).
 * @return string HTML.
 */
function kmax_user_system_render_register( $atts = array() ): string {
	unset( $atts );
	kmax_user_system_mark_active();

	if ( is_user_logged_in() ) {
		$center_url = esc_url( kmax_user_system_get_page_url( 'kmax_user_center' ) );
		return sprintf(
			'<div class="kmax-us-card"><p>%1$s <a class="kmax-us-link" href="%2$s">%3$s</a></p></div>',
			esc_html__( '你已登录，无需注册新账号。', 'kmax' ),
			$center_url,
			esc_html__( '进入用户中心', 'kmax' )
		);
	}

	$notice = kmax_user_system_render_notice();

	ob_start();
	?>
	<div class="kmax-us-card">
		<h2 class="kmax-us-title"><?php esc_html_e( '注册', 'kmax' ); ?></h2>
		<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Notice HTML已在 render_notice 内部 esc_html. ?>
		<form class="kmax-us-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="kmax_register" />
			<?php wp_nonce_field( 'kmax_register', '_kmax_register_nonce' ); ?>

			<label class="kmax-us-label" for="kmax_username"><?php esc_html_e( '用户名', 'kmax' ); ?></label>
			<input class="kmax-us-input" type="text" id="kmax_username" name="kmax_username" required autocomplete="username" placeholder="<?php esc_attr_e( '仅限字母、数字、下划线', 'kmax' ); ?>" />

			<label class="kmax-us-label" for="kmax_email"><?php esc_html_e( '邮箱', 'kmax' ); ?></label>
			<input class="kmax-us-input" type="email" id="kmax_email" name="kmax_email" required autocomplete="email" />

			<label class="kmax-us-label" for="kmax_password"><?php esc_html_e( '密码', 'kmax' ); ?></label>
			<input class="kmax-us-input" type="password" id="kmax_password" name="kmax_password" required autocomplete="new-password" minlength="8" />

			<label class="kmax-us-label" for="kmax_password_confirm"><?php esc_html_e( '确认密码', 'kmax' ); ?></label>
			<input class="kmax-us-input" type="password" id="kmax_password_confirm" name="kmax_password_confirm" required autocomplete="new-password" minlength="8" />

			<p class="kmax-us-hint"><?php esc_html_e( '密码至少 8 位。注册后将自动以新账号登录。', 'kmax' ); ?></p>

			<button class="kmax-us-button" type="submit"><?php esc_html_e( '创建账号', 'kmax' ); ?></button>
		</form>
		<p class="kmax-us-aside">
			<?php esc_html_e( '已有账号？', 'kmax' ); ?>
			<a class="kmax-us-link" href="<?php echo esc_url( kmax_user_system_get_page_url( 'kmax_user_login' ) ); ?>"><?php esc_html_e( '前往登录', 'kmax' ); ?></a>
		</p>
	</div>
	<?php
	return (string) ob_get_clean();
}

/*
========================================================================
 * 用户中心
 * ========================================================================
 */

/**
 * 渲染用户中心侧边导航.
 *
 * @since 0.4.0
 *
 * @param string $active 当前激活的 key：center / profile / password.
 * @return string HTML.
 */
function kmax_user_system_render_nav( string $active = 'center' ): string {
	$items = array(
		'center'   => array(
			'url'   => kmax_user_system_get_page_url( 'kmax_user_center' ),
			'label' => '我的资料',
		),
		'profile'  => array(
			'url'   => kmax_user_system_get_page_url( 'kmax_user_profile' ),
			'label' => '修改资料',
		),
		'password' => array(
			'url'   => kmax_user_system_get_page_url( 'kmax_user_password' ),
			'label' => '修改密码',
		),
	);

	$html = '<nav class="kmax-us-nav" aria-label="' . esc_attr__( '用户中心导航', 'kmax' ) . '">';
	foreach ( $items as $key => $item ) {
		$class = 'kmax-us-nav-item';
		if ( $key === $active ) {
			$class .= ' is-active';
		}
		$html .= sprintf(
			'<a class="%1$s" href="%2$s">%3$s</a>',
			esc_attr( $class ),
			esc_url( $item['url'] ),
			esc_html( $item['label'] )
		);
	}

	$logout_url = wp_logout_url( kmax_user_system_get_page_url( 'kmax_user_login' ) );
	$html      .= sprintf(
		'<a class="kmax-us-nav-item kmax-us-nav-logout" href="%1$s">%2$s</a>',
		esc_url( $logout_url ),
		esc_html__( '退出登录', 'kmax' )
	);
	$html      .= '</nav>';

	return $html;
}

/**
 * [kmax_user_center] shortcode.
 *
 * 未登录用户跳转到登录页；已登录用户看到资料概览 + 导航.
 *
 * @since 0.4.0
 *
 * @param array $atts Shortcode attributes (unused).
 * @return string HTML.
 */
function kmax_user_system_render_center( $atts = array() ): string {
	unset( $atts );
	kmax_user_system_mark_active();

	if ( ! is_user_logged_in() ) {
		return kmax_user_system_render_login_required();
	}

	$user  = wp_get_current_user();
	$roles = (array) $user->roles;
	$role  = ! empty( $roles ) ? (string) reset( $roles ) : '';

	$registered = '';
	if ( ! empty( $user->user_registered ) ) {
		$registered = mysql2date( get_option( 'date_format', 'Y-m-d' ), $user->user_registered );
	}

	$nav    = kmax_user_system_render_nav( 'center' );
	$notice = kmax_user_system_render_notice();

	ob_start();
	?>
	<div class="kmax-us-layout">
		<?php echo $nav; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Nav HTML内部均已转义. ?>
		<div class="kmax-us-main">
			<div class="kmax-us-card">
				<h2 class="kmax-us-title"><?php esc_html_e( '我的资料', 'kmax' ); ?></h2>
				<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Notice HTML内部已转义. ?>
				<dl class="kmax-us-facts">
					<div><dt><?php esc_html_e( '用户名', 'kmax' ); ?></dt><dd><?php echo esc_html( $user->user_login ); ?></dd></div>
					<div><dt><?php esc_html_e( '昵称', 'kmax' ); ?></dt><dd><?php echo esc_html( $user->display_name ); ?></dd></div>
					<div><dt><?php esc_html_e( '邮箱', 'kmax' ); ?></dt><dd><?php echo esc_html( $user->user_email ); ?></dd></div>
					<div><dt><?php esc_html_e( '注册时间', 'kmax' ); ?></dt><dd><?php echo esc_html( $registered ); ?></dd></div>
					<div><dt><?php esc_html_e( '角色', 'kmax' ); ?></dt><dd><?php echo esc_html( kmax_user_system_role_label( $role ) ); ?></dd></div>
				</dl>
			</div>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/*
========================================================================
 * 修改资料
 * ========================================================================
 */

/**
 * [kmax_user_profile] shortcode.
 *
 * @since 0.4.0
 *
 * @param array $atts Shortcode attributes (unused).
 * @return string HTML.
 */
function kmax_user_system_render_profile( $atts = array() ): string {
	unset( $atts );
	kmax_user_system_mark_active();

	if ( ! is_user_logged_in() ) {
		return kmax_user_system_render_login_required();
	}

	$user   = wp_get_current_user();
	$nav    = kmax_user_system_render_nav( 'profile' );
	$notice = kmax_user_system_render_notice();

	ob_start();
	?>
	<div class="kmax-us-layout">
		<?php echo $nav; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="kmax-us-main">
			<div class="kmax-us-card">
				<h2 class="kmax-us-title"><?php esc_html_e( '修改资料', 'kmax' ); ?></h2>
				<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<form class="kmax-us-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="kmax_profile_update" />
					<?php wp_nonce_field( 'kmax_profile_update', '_kmax_profile_nonce' ); ?>

					<label class="kmax-us-label" for="kmax_display_name"><?php esc_html_e( '昵称', 'kmax' ); ?></label>
					<input class="kmax-us-input" type="text" id="kmax_display_name" name="kmax_display_name" value="<?php echo esc_attr( $user->display_name ); ?>" required />

					<label class="kmax-us-label" for="kmax_first_name"><?php esc_html_e( '姓', 'kmax' ); ?></label>
					<input class="kmax-us-input" type="text" id="kmax_first_name" name="kmax_first_name" value="<?php echo esc_attr( (string) get_user_meta( $user->ID, 'first_name', true ) ); ?>" />

					<label class="kmax-us-label" for="kmax_last_name"><?php esc_html_e( '名', 'kmax' ); ?></label>
					<input class="kmax-us-input" type="text" id="kmax_last_name" name="kmax_last_name" value="<?php echo esc_attr( (string) get_user_meta( $user->ID, 'last_name', true ) ); ?>" />

					<label class="kmax-us-label" for="kmax_email"><?php esc_html_e( '邮箱', 'kmax' ); ?></label>
					<input class="kmax-us-input" type="email" id="kmax_email" name="kmax_email" value="<?php echo esc_attr( $user->user_email ); ?>" required />

					<label class="kmax-us-label" for="kmax_description"><?php esc_html_e( '个人说明', 'kmax' ); ?></label>
					<textarea class="kmax-us-input kmax-us-textarea" id="kmax_description" name="kmax_description" rows="4"><?php echo esc_textarea( (string) get_user_meta( $user->ID, 'description', true ) ); ?></textarea>

					<p class="kmax-us-hint"><?php esc_html_e( '用户名不可修改。', 'kmax' ); ?></p>

					<button class="kmax-us-button" type="submit"><?php esc_html_e( '保存修改', 'kmax' ); ?></button>
				</form>
			</div>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/*
========================================================================
 * 修改密码
 * ========================================================================
 */

/**
 * [kmax_user_password] shortcode.
 *
 * @since 0.4.0
 *
 * @param array $atts Shortcode attributes (unused).
 * @return string HTML.
 */
function kmax_user_system_render_password( $atts = array() ): string {
	unset( $atts );
	kmax_user_system_mark_active();

	if ( ! is_user_logged_in() ) {
		return kmax_user_system_render_login_required();
	}

	$nav    = kmax_user_system_render_nav( 'password' );
	$notice = kmax_user_system_render_notice();

	ob_start();
	?>
	<div class="kmax-us-layout">
		<?php echo $nav; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="kmax-us-main">
			<div class="kmax-us-card">
				<h2 class="kmax-us-title"><?php esc_html_e( '修改密码', 'kmax' ); ?></h2>
				<?php echo $notice; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<form class="kmax-us-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="kmax_password_change" />
					<?php wp_nonce_field( 'kmax_password_change', '_kmax_password_nonce' ); ?>

					<label class="kmax-us-label" for="kmax_current_password"><?php esc_html_e( '当前密码', 'kmax' ); ?></label>
					<input class="kmax-us-input" type="password" id="kmax_current_password" name="kmax_current_password" required autocomplete="current-password" />

					<label class="kmax-us-label" for="kmax_new_password"><?php esc_html_e( '新密码', 'kmax' ); ?></label>
					<input class="kmax-us-input" type="password" id="kmax_new_password" name="kmax_new_password" required autocomplete="new-password" minlength="8" />

					<label class="kmax-us-label" for="kmax_new_password_confirm"><?php esc_html_e( '确认新密码', 'kmax' ); ?></label>
					<input class="kmax-us-input" type="password" id="kmax_new_password_confirm" name="kmax_new_password_confirm" required autocomplete="new-password" minlength="8" />

					<p class="kmax-us-hint"><?php esc_html_e( '新密码至少 8 位，修改成功后你将继续保持登录状态。', 'kmax' ); ?></p>

					<button class="kmax-us-button" type="submit"><?php esc_html_e( '更新密码', 'kmax' ); ?></button>
				</form>
			</div>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}
