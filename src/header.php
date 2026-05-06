<?php
/**
 * 网站头部模板
 *
 * 包含顶部栏、品牌标识、主导航和搜索表单。
 *
 * @package KMAX
 * @since 0.1.0
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( kmax_style2() ? 'theme-purple' : 'theme-green' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( '跳转到主要内容', 'kmax' ); ?></a>
<div class="topbar">
	<div class="wrap topbar-inner">
		<div>
		<?php
			$desc = get_bloginfo( 'description' );
			echo esc_html( '' !== $desc ? $desc : '分享技术 · 探索极限 · Code is Art' );
		?>
			</div>
		<nav class="topbar-actions" aria-label="<?php esc_attr_e( '快捷入口', 'kmax' ); ?>">
			<a href="<?php echo esc_url( kmax_get_random_post_url() ); ?>">
				<span class="iconify" data-icon="solar:shuffle-linear" aria-hidden="true"></span>
				<span><?php esc_html_e( '随机文章', 'kmax' ); ?></span>
			</a>
			<a href="<?php echo esc_url( get_feed_link() ); ?>">
				<span class="iconify" data-icon="lucide:rss" aria-hidden="true"></span>
				<span><?php esc_html_e( 'RSS', 'kmax' ); ?></span>
			</a>
		</nav>
	</div>
</div>
<header class="site-header">
	<div class="wrap header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="brand-mark">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			</span>
			<span><?php bloginfo( 'name' ); ?></span>
		</a>
		<nav class="main-nav" aria-label="<?php esc_attr_e( '主导航', 'kmax' ); ?>">
			<?php kmax_primary_menu(); ?>
		</nav>
		<form class="header-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="header-search-field"><?php esc_html_e( 'Search', 'kmax' ); ?></label>
			<input id="header-search-field" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( kmax_style2() ? __( '搜索技术文章...', 'kmax' ) : __( '搜索文章', 'kmax' ) ); ?>">
			<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'kmax' ); ?>"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></button>
		</form>
	</div>
</header>
