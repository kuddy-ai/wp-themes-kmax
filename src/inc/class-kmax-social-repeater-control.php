<?php
/**
 * 社交链接自定义器控件类
 *
 * 提供社交链接的添加、编辑和删除功能的自定义器控件。
 *
 * @package KMAX
 * @since 0.3.3
 * @author Kuddy
 * @link https://github.com/kuddy-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( class_exists( 'WP_Customize_Control' ) ) {
	/**
	 * 社交链接自定义器控件类。
	 *
	 * 提供社交链接的添加、编辑和删除功能的自定义器控件。
	 *
	 * @since 0.2.0
	 */
	class KMAX_Social_Repeater_Control extends WP_Customize_Control {

		/**
		 * 控件类型标识。
		 *
		 * @var string
		 */
		public $type = 'social_repeater';

		/**
		 * 加载控件所需的 JavaScript 资源。
		 *
		 * @since 0.2.0
		 */
		public function enqueue() {
			wp_enqueue_script(
				'kmax-social-repeater',
				get_template_directory_uri() . '/assets/js/social-repeater.js',
				array( 'jquery' ),
				wp_get_theme()->get( 'Version' ),
				true
			);
		}

		/**
		 * 渲染控件内容。
		 *
		 * @since 0.2.0
		 */
		public function render_content() {
			$value = $this->value();
			$json  = is_array( $value ) ? wp_json_encode( $value ) : $value;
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
				<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
				<?php if ( ! empty( $this->description ) ) : ?>
					<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
				<?php endif; ?>
				<div class="kmax-social-repeater" data-initial="<?php echo esc_attr( '' !== $json ? $json : '[]' ); ?>">
					<input type="hidden" class="kmax-social-hidden" value="<?php echo esc_attr( '' !== $json ? $json : '[]' ); ?>" <?php $this->link(); ?>>
					<div class="kmax-social-form">
						<span class="kmax-social-form-title">新增社交链接</span>
						<div class="kmax-social-form-row">
							<div class="kmax-icon-picker">
								<div class="kmax-picker-trigger"><span class="kmax-picker-placeholder">-- 选择图标 --</span></div>
								<div class="kmax-picker-dropdown">
									<input type="text" class="kmax-picker-search" placeholder="搜索图标..." autocomplete="off" />
									<div class="kmax-picker-options">
										<?php
										$icons = array(
											array( 'github', 'GitHub' ),
											array( 'x', 'X (Twitter)' ),
											array( 'twitter', 'Twitter' ),
											array( 'facebook', 'Facebook' ),
											array( 'instagram', 'Instagram' ),
											array( 'linkedin', 'LinkedIn' ),
											array( 'youtube', 'YouTube' ),
											array( 'tiktok', 'TikTok' ),
											array( 'reddit', 'Reddit' ),
											array( 'pinterest', 'Pinterest' ),
											array( 'whatsapp', 'WhatsApp' ),
											array( 'telegram', 'Telegram' ),
											array( 'snapchat', 'Snapchat' ),
											array( 'discord', 'Discord' ),
											array( 'slack', 'Slack' ),
											array( 'twitch', 'Twitch' ),
											array( 'steam', 'Steam' ),
											array( 'spotify', 'Spotify' ),
											array( 'wechat', '微信' ),
											array( 'sinaweibo', '微博' ),
											array( 'qq', 'QQ' ),
											array( 'bilibili', '哔哩哔哩' ),
											array( 'mastodon', 'Mastodon' ),
											array( 'signal', 'Signal' ),
											array( 'messenger', 'Messenger' ),
											array( 'threads', 'Threads' ),
											array( 'bluesky', 'Bluesky' ),
											array( 'tumblr', 'Tumblr' ),
											array( 'vimeo', 'Vimeo' ),
											array( 'flickr', 'Flickr' ),
											array( 'medium', 'Medium' ),
											array( 'wordpress', 'WordPress' ),
											array( 'behance', 'Behance' ),
											array( 'dribbble', 'Dribbble' ),
											array( 'soundcloud', 'SoundCloud' ),
											array( 'patreon', 'Patreon' ),
											array( 'kickstarter', 'Kickstarter' ),
											array( 'git', 'Git' ),
											array( 'gitlab', 'GitLab' ),
											array( 'bitbucket', 'Bitbucket' ),
											array( 'docker', 'Docker' ),
											array( 'npm', 'npm' ),
											array( 'codepen', 'CodePen' ),
											array( 'stackoverflow', 'Stack Overflow' ),
											array( 'rss', 'RSS' ),
											array( 'email', 'Email' ),
											array( 'link', '链接' ),
											array( 'google', 'Google' ),
											array( 'apple', 'Apple' ),
											array( 'amazon', 'Amazon' ),
											array( 'microsoft', 'Microsoft' ),
											array( 'paypal', 'PayPal' ),
											array( 'cloudflare', 'Cloudflare' ),
										);
										foreach ( $icons as $ic ) {
											$slug  = $ic[0];
											$label = $ic[1];
											$url   = 'https://api.iconify.design/simple-icons/' . $slug . '.svg';
											echo '<div class="kmax-icon-option" data-slug="' . esc_attr( $slug ) . '">'
												. '<img src="' . esc_url( $url ) . '" alt="" onerror="this.style.opacity=\'0.15\'" />'
												. '<span>' . esc_html( $label ) . '</span></div>';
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