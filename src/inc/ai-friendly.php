<?php
/**
 * AI 友好功能模块
 *
 * 提供文章 AI Prompt 页面、/llms.txt 站点索引、AI 可发现性支持。
 *
 * @package KMAX
 * @since 0.3.46
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 缓存版本号，格式变更时递增以自动失效.
 */
define( 'KMAX_AI_PROMPT_CACHE_VERSION', '1' );

/**
 * 注册 /prompt/ rewrite endpoint.
 */
function kmax_register_prompt_endpoint(): void {
	add_rewrite_endpoint( 'prompt', EP_PERMALINK );
}
add_action( 'init', 'kmax_register_prompt_endpoint' );

/**
 * 注册 /llms.txt rewrite 规则.
 */
function kmax_register_llms_txt_rule(): void {
	add_rewrite_rule( '^llms\.txt$', 'index.php?kmax_llms_txt=1', 'top' );
}
add_action( 'init', 'kmax_register_llms_txt_rule' );

/**
 * 注册 query var.
 *
 * @param array $vars 已有的 query vars.
 * @return array
 */
function kmax_register_query_vars( array $vars ): array {
	$vars[] = 'kmax_llms_txt';
	$vars[] = 'prompt';
	return $vars;
}
add_filter( 'query_vars', 'kmax_register_query_vars' );

/**
 * 主题激活时 flush rewrite rules.
 */
function kmax_ai_friendly_flush_rules(): void {
	kmax_register_prompt_endpoint();
	kmax_register_llms_txt_rule();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'kmax_ai_friendly_flush_rules' );

/**
 * 拦截 template_redirect，处理 /prompt/ 和 /llms.txt 请求.
 */
function kmax_ai_friendly_template_redirect(): void {
	global $wp_query;

	// /llms.txt
	if ( get_query_var( 'kmax_llms_txt' ) ) {
		kmax_serve_llms_txt();
		exit;
	}

	// /prompt/ - 检查 query_vars 中是否设置了 prompt（值可能是空字符串）.
	if ( isset( $wp_query->query_vars['prompt'] ) && is_singular( 'post' ) ) {
		$post = get_queried_object();
		if ( kmax_is_prompt_accessible( $post ) ) {
			kmax_serve_ai_prompt( $post );
			exit;
		} else {
			$wp_query->set_404();
			status_header( 404 );
		}
	}
}
add_action( 'template_redirect', 'kmax_ai_friendly_template_redirect' );

/**
 * 判断文章是否可访问 AI Prompt.
 *
 * @param WP_Post $post 文章对象.
 * @return bool
 */
function kmax_is_prompt_accessible( WP_Post $post ): bool {
	if ( 'publish' !== $post->post_status ) {
		return false;
	}
	if ( ! empty( $post->post_password ) ) {
		return false;
	}
	return true;
}

/**
 * 获取文章 AI Prompt 的 Markdown 内容.
 *
 * @param WP_Post $post 文章对象.
 * @return string Markdown 内容.
 */
function kmax_get_ai_prompt_markdown( WP_Post $post ): string {
	$cached     = get_post_meta( $post->ID, '_kmax_ai_prompt_markdown', true );
	$version    = get_post_meta( $post->ID, '_kmax_ai_prompt_version', true );
	$updated_at = get_post_meta( $post->ID, '_kmax_ai_prompt_updated_at', true );

	if ( $cached && KMAX_AI_PROMPT_CACHE_VERSION === $version && $updated_at >= strtotime( $post->post_modified ) ) {
		return $cached;
	}

	$markdown = kmax_build_ai_prompt_markdown( $post );

	update_post_meta( $post->ID, '_kmax_ai_prompt_markdown', $markdown );
	update_post_meta( $post->ID, '_kmax_ai_prompt_version', KMAX_AI_PROMPT_CACHE_VERSION );
	update_post_meta( $post->ID, '_kmax_ai_prompt_updated_at', time() );

	return $markdown;
}

/**
 * 构建文章 AI Prompt 的 Markdown 内容.
 *
 * @param WP_Post $post 文章对象.
 * @return string
 */
function kmax_build_ai_prompt_markdown( WP_Post $post ): string {
	$permalink  = get_permalink( $post );
	$date       = get_the_date( 'Y-m-d H:i:s', $post );
	$modified   = get_the_modified_date( 'Y-m-d H:i:s', $post );
	$categories = get_the_category( $post->ID );
	$tags       = get_the_tags( $post->ID );

	$cat_names = array();
	foreach ( $categories as $cat ) {
		$cat_names[] = $cat->name;
	}

	$tag_names = array();
	if ( $tags ) {
		foreach ( $tags as $tag ) {
			$tag_names[] = $tag->name;
		}
	}

	$excerpt = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( $post->post_content ), 60, '...' );

	$content = kmax_html_to_markdown( $post->post_content );

	$lines   = array();
	$lines[] = '# ' . $post->post_title;
	$lines[] = '';
	$lines[] = '- 原文地址：' . $permalink;
	$lines[] = '- 发布时间：' . $date;
	$lines[] = '- 更新时间：' . $modified;
	if ( ! empty( $cat_names ) ) {
		$lines[] = '- 分类：' . implode( ', ', $cat_names );
	}
	if ( ! empty( $tag_names ) ) {
		$lines[] = '- 标签：' . implode( ', ', $tag_names );
	}
	$lines[] = '';
	$lines[] = '> ' . $excerpt;
	$lines[] = '';
	$lines[] = '---';
	$lines[] = '';
	$lines[] = $content;

	return implode( "\n", $lines );
}

/**
 * 将 HTML 内容转换为 Markdown.
 *
 * 使用正则表达式进行简单转换，对嵌套标签（嵌套列表、复杂属性等）
 * 可能产生不精确的结果。适用于文章正文等常见 HTML 结构。
 *
 * @param string $html HTML 内容.
 * @return string Markdown 内容.
 */
function kmax_html_to_markdown( string $html ): string {
	$html = wp_kses_post( $html );

	// 移除 script、style 标签.
	$html = preg_replace( '@<script[^>]*?>.*?</script>@si', '', $html );
	$html = preg_replace( '@<style[^>]*?>.*?</style>@si', '', $html );

	// 代码块: <pre><code> → fenced code block.
	$html = preg_replace_callback(
		'/<pre[^>]*><code[^>]*?(?:class="language-([^"]*)")?[^>]*>(.*?)<\/code><\/pre>/si',
		function ( $matches ) {
			$lang    = $matches[1] ?? '';
			$content = wp_strip_all_tags( $matches[2] );
			$content = html_entity_decode( $content, ENT_QUOTES, 'UTF-8' );
			return "\n```" . $lang . "\n" . trim( $content ) . "\n```\n";
		},
		$html
	);

	// 标题.
	$html = preg_replace( '/<h1[^>]*>(.*?)<\/h1>/si', "\n# $1\n", $html );
	$html = preg_replace( '/<h2[^>]*>(.*?)<\/h2>/si', "\n## $1\n", $html );
	$html = preg_replace( '/<h3[^>]*>(.*?)<\/h3>/si', "\n### $1\n", $html );
	$html = preg_replace( '/<h4[^>]*>(.*?)<\/h4>/si', "\n#### $1\n", $html );
	$html = preg_replace( '/<h5[^>]*>(.*?)<\/h5>/si', "\n##### $1\n", $html );
	$html = preg_replace( '/<h6[^>]*>(.*?)<\/h6>/si', "\n###### $1\n", $html );

	// 粗体/斜体.
	$html = preg_replace( '/<(?:strong|b)[^>]*>(.*?)<\/(?:strong|b)>/si', '**$1**', $html );
	$html = preg_replace( '/<(?:em|i)[^>]*>(.*?)<\/(?:em|i)>/si', '*$1*', $html );

	// 链接.
	$html = preg_replace( '/<a[^>]+href="([^"]*)"[^>]*>(.*?)<\/a>/si', '[$2]($1)', $html );

	// 图片.
	$html = preg_replace( '/<img[^>]+src="([^"]*)"[^>]*alt="([^"]*)"[^>]*\/?>/si', '![$2]($1)', $html );
	$html = preg_replace( '/<img[^>]+src="([^"]*)"[^>]*\/?>/si', '![]($1)', $html );

	// 有序列表.
	$html    = preg_replace( '/<ol[^>]*>/si', "\n", $html );
	$html    = preg_replace( '/<\/ol>/si', "\n", $html );
	$counter = 0;
	$html    = preg_replace_callback(
		'/<li[^>]*>(.*?)<\/li>/si',
		function ( $matches ) use ( &$counter ) {
			$counter++;
			return $counter . '. ' . $matches[1] . "\n";
		},
		$html
	);

	// 无序列表.
	$html = preg_replace( '/<ul[^>]*>/si', "\n", $html );
	$html = preg_replace( '/<\/ul>/si', "\n", $html );

	// 引用.
	$html = preg_replace( '/<blockquote[^>]*>(.*?)<\/blockquote>/si', "\n> $1\n", $html );

	// 段落和换行.
	$html = preg_replace( '/<br\s*\/?>/si', "\n", $html );
	$html = preg_replace( '/<p[^>]*>(.*?)<\/p>/si', "\n$1\n", $html );

	// 移除剩余 HTML 标签.
	$html = wp_strip_all_tags( $html );

	// 清理多余空行.
	$html = preg_replace( '/\n{3,}/', "\n\n", $html );

	return trim( $html );
}

/**
 * 输出 AI Prompt 响应.
 *
 * @param WP_Post $post 文章对象.
 */
function kmax_serve_ai_prompt( WP_Post $post ): void {
	$markdown = kmax_get_ai_prompt_markdown( $post );

	header( 'Content-Type: text/markdown; charset=utf-8' );
	header( 'X-Robots-Tag: noindex, follow' );
	header( 'Cache-Control: public, max-age=3600' );

	echo $markdown; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markdown 输出，非 HTML.
}

/**
 * 输出 /llms.txt 响应.
 */
function kmax_serve_llms_txt(): void {
	$cache_key = 'kmax_llms_txt';
	$cached    = get_transient( $cache_key );

	if ( false === $cached ) {
		$cached = kmax_build_llms_txt();
		set_transient( $cache_key, $cached, 12 * HOUR_IN_SECONDS );
	}

	header( 'Content-Type: text/markdown; charset=utf-8' );
	header( 'X-Robots-Tag: noindex, follow' );
	header( 'Cache-Control: public, max-age=3600' );

	echo $cached; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Markdown 输出，非 HTML.
}

/**
 * 构建 /llms.txt 内容.
 *
 * @return string
 */
function kmax_build_llms_txt(): string {
	$site_name = get_bloginfo( 'name' );
	$site_desc = get_bloginfo( 'description' );
	$site_url  = home_url( '/' );

	$posts = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 20,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'no_found_rows'  => true,
		)
	);

	$lines   = array();
	$lines[] = '# ' . $site_name;
	$lines[] = '';
	$lines[] = '> ' . $site_desc;
	$lines[] = '';
	$lines[] = '站点地址：' . $site_url;
	$lines[] = '';
	$lines[] = '## 文章索引';
	$lines[] = '';

	foreach ( $posts as $post ) {
		$permalink   = get_permalink( $post );
		$prompt_link = rtrim( $permalink, '/' ) . '/prompt/';
		$excerpt     = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( $post->post_content ), 40, '...' );

		$lines[] = '- [' . $post->post_title . '](' . $permalink . ')';
		$lines[] = '  - AI Prompt：[' . $prompt_link . '](' . $prompt_link . ')';
		$lines[] = '  - 摘要：' . $excerpt;
		$lines[] = '';
	}

	return implode( "\n", $lines );
}

/**
 * 文章更新时清理缓存.
 *
 * @param int $post_id 文章 ID.
 */
function kmax_clear_ai_prompt_cache( int $post_id ): void {
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( 'post' !== get_post_type( $post_id ) ) {
		return;
	}

	delete_post_meta( $post_id, '_kmax_ai_prompt_markdown' );
	delete_post_meta( $post_id, '_kmax_ai_prompt_version' );
	delete_post_meta( $post_id, '_kmax_ai_prompt_updated_at' );
	delete_transient( 'kmax_llms_txt' );
}
add_action( 'save_post', 'kmax_clear_ai_prompt_cache' );

/**
 * 文章删除时清理 llms.txt 缓存.
 *
 * @param int $post_id 文章 ID.
 */
function kmax_clear_llms_on_delete( int $post_id ): void {
	if ( 'post' === get_post_type( $post_id ) ) {
		delete_transient( 'kmax_llms_txt' );
	}
}
add_action( 'before_delete_post', 'kmax_clear_llms_on_delete' );

/**
 * 在文章页面 head 中添加 AI Prompt 可发现性标签.
 */
function kmax_ai_prompt_link_in_head(): void {
	if ( is_singular( 'post' ) ) {
		$post = get_queried_object();
		if ( kmax_is_prompt_accessible( $post ) ) {
			$prompt_url = rtrim( get_permalink( $post ), '/' ) . '/prompt/';
			echo '<link rel="alternate" type="text/markdown" title="AI Prompt" href="' . esc_url( $prompt_url ) . '">' . "\n";
		}
	}
}
add_action( 'wp_head', 'kmax_ai_prompt_link_in_head' );

/**
 * 在文章页面添加 HTTP Link header.
 */
function kmax_ai_prompt_http_header(): void {
	if ( is_singular( 'post' ) ) {
		$post = get_queried_object();
		if ( kmax_is_prompt_accessible( $post ) ) {
			$prompt_url = rtrim( get_permalink( $post ), '/' ) . '/prompt/';
			header( 'Link: <' . $prompt_url . '>; rel="alternate"; type="text/markdown"; title="AI Prompt"', false );
		}
	}
}
add_action( 'template_redirect', 'kmax_ai_prompt_http_header', 10 );
