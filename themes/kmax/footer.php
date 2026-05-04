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
            <p>热爱技术、拥抱开源，构建更好的开发者社区。</p>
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
            <h3 class="footer-title">订阅更新</h3>
            <p>通过 RSS 订阅获取最新文章推送。</p>
            <a class="rss-subscribe" href="<?php echo esc_url(home_url('/feed/')); ?>" target="_blank" rel="noopener">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 11a9 9 0 0 1 9 9"/><path d="M4 4a16 16 0 0 1 16 16"/><circle cx="5" cy="19" r="1"/></svg>
                <span>RSS 订阅</span>
            </a>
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
