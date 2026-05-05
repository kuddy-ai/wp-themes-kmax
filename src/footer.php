<?php
if (!defined('ABSPATH')) {
    exit;
}
?>
<footer class="site-footer">
    <div class="wrap footer-grid">
        <div>
            <a class="brand footer-brand" href="<?php echo esc_url(home_url('/')); ?>">
                <span class="brand-mark">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/logo.png'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                </span>
                <span><?php bloginfo('name'); ?></span>
            </a>
            <p><?php echo esc_html(kmax_get_brand_description()); ?></p>
            <?php kmax_render_social_links(); ?>
        </div>
        <div>
            <h3 class="footer-title">导航</h3>
            <?php kmax_render_menu((int) get_theme_mod('footer_menu', 0), 'footer-links'); ?>
        </div>
        <div>
            <h3 class="footer-title">友情链接</h3>
            <?php kmax_render_menu((int) get_theme_mod('links_menu', 0), 'footer-links'); ?>
        </div>
        <div>
            <h3 class="footer-title"><?php echo esc_html(kmax_get_brand_name()); ?> 终端</h3>
            <div class="terminal-widgets">
                <div class="terminal-random">
                    <div class="term-label">今日命令</div>
                    <div class="term-content" id="term-random-cmd">
                        <code class="term-prompt">$ journalctl -xe</code>
                        <p class="term-desc">当服务挂掉时，先问问日志怎么说。</p>
                    </div>
                    <button type="button" class="term-swap" onclick="swapRandomCommand()">[ 换一条 ]</button>
                </div>
                <div class="terminal-status">
                    <div class="term-label"><?php echo esc_html(kmax_get_brand_name()); ?> NODE</div>
                    <div class="term-htop">
                        <div class="htop-header">
                            <span class="htop-col htop-name">TASK</span>
                            <span class="htop-col htop-val">VALUE</span>
                        </div>
                        <div class="htop-row">
                            <span class="htop-col htop-name">Uptime</span>
                            <span class="htop-col htop-val"><?php
                                global $wpdb;
                                $first = $wpdb->get_var($wpdb->prepare(
                                    "SELECT post_date FROM {$wpdb->posts} WHERE post_type = %s AND post_status = %s ORDER BY post_date ASC LIMIT 1",
                                    'post',
                                    'publish'
                                ));
                                if ($first) {
                                    echo ceil((time() - strtotime($first)) / 86400);
                                } else {
                                    echo '???';
                                }
                            ?>d</span>
                        </div>
                        <div class="htop-row">
                            <span class="htop-col htop-name">Coffee</span>
                            <span class="htop-col htop-val">99%</span>
                        </div>
                        <div class="htop-row">
                            <span class="htop-col htop-name">Bugs</span>
                            <span class="htop-col htop-val">999+</span>
                        </div>
                        <div class="htop-row">
                            <span class="htop-col htop-name">Mood</span>
                            <span class="htop-col htop-val term-blink">compiling...</span>
                        </div>
                    </div>
                </div>
                <div class="terminal-egg">
                    <div class="term-label">终端</div>
                    <div class="term-output" id="term-output">
                        <div class="term-line"><span class="term-cyan"><?php echo esc_html(kmax_get_brand_name()); ?> Terminal</span></div>
                        <div class="term-line term-muted">type <span class="term-cyan">help</span> 开始摸鱼</div>
                    </div>
                    <form class="term-input-row" onsubmit="return handleTerminal(event)">
                        <span class="term-prompt-sign">&gt;</span>
                        <input type="text" id="term-input" placeholder="输入命令..." autocomplete="off" spellcheck="false">
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="wrap copyright">
        © <?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?>. 版权所有.
        <?php
        $icp = kmax_get_icp_number();
        if (!empty($icp)) {
            printf(
                ' | <a href="https://beian.miit.gov.cn/" target="_blank" rel="noopener">%s</a>',
                esc_html($icp)
            );
        }
        ?>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
