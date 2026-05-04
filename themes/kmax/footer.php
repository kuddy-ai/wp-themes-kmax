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
            <div class="social">
                <a href="https://github.com/" aria-label="GitHub">GitHub</a>
                <a href="<?php echo esc_url(get_bloginfo('rss2_url')); ?>" aria-label="RSS">RSS</a>
                <a href="mailto:<?php echo esc_attr(get_bloginfo('admin_email')); ?>" aria-label="Email">Email</a>
                <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">Link</a>
            </div>
        </div>
        <div>
            <h3 class="footer-title">导航</h3>
            <div class="footer-links">
                <a href="<?php echo esc_url(home_url('/')); ?>">首页</a>
                <a href="<?php echo esc_url(home_url('/about')); ?>">关于</a>
                <a href="<?php echo esc_url(home_url('/archives/category/original')); ?>">文章</a>
                <a href="<?php echo esc_url(home_url('/archives/category/original/code')); ?>">代码库</a>
            </div>
        </div>
        <div>
            <h3 class="footer-title">友情链接</h3>
            <div class="footer-links">
                <a href="https://docs.djangoproject.com/">Django 中文文档</a>
                <a href="https://docs.python.org/">Python 官方文档</a>
                <a href="https://developer.mozilla.org/">MDN Web Docs</a>
                <a href="https://github.com/sindresorhus/awesome">Awesome Lists</a>
            </div>
        </div>
        <div>
            <h3 class="footer-title">订阅更新</h3>
            <p>获取最新文章和技术干货推送。</p>
            <form class="newsletter" action="<?php echo esc_url(home_url('/')); ?>" method="get">
                <input type="email" placeholder="输入你的邮箱地址" aria-label="email">
                <button type="submit">订阅</button>
            </form>
        </div>
    </div>
    <div class="wrap copyright">
        © <?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?>. 版权所有. | 由 WordPress 强力驱动
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
