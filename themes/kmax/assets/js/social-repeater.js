(function ($) {
    var KMAX_ICONS = [
        { slug: 'github', label: 'GitHub' },
        { slug: 'x', label: 'X (Twitter)' },
        { slug: 'twitter', label: 'Twitter' },
        { slug: 'facebook', label: 'Facebook' },
        { slug: 'instagram', label: 'Instagram' },
        { slug: 'linkedin', label: 'LinkedIn' },
        { slug: 'youtube', label: 'YouTube' },
        { slug: 'tiktok', label: 'TikTok' },
        { slug: 'reddit', label: 'Reddit' },
        { slug: 'pinterest', label: 'Pinterest' },
        { slug: 'whatsapp', label: 'WhatsApp' },
        { slug: 'telegram', label: 'Telegram' },
        { slug: 'snapchat', label: 'Snapchat' },
        { slug: 'discord', label: 'Discord' },
        { slug: 'slack', label: 'Slack' },
        { slug: 'twitch', label: 'Twitch' },
        { slug: 'steam', label: 'Steam' },
        { slug: 'spotify', label: 'Spotify' },
        { slug: 'wechat', label: '微信' },
        { slug: 'sinaweibo', label: '微博' },
        { slug: 'qq', label: 'QQ' },
        { slug: 'bilibili', label: '哔哩哔哩' },
        { slug: 'mastodon', label: 'Mastodon' },
        { slug: 'signal', label: 'Signal' },
        { slug: 'messenger', label: 'Messenger' },
        { slug: 'threads', label: 'Threads' },
        { slug: 'bluesky', label: 'Bluesky' },
        { slug: 'tumblr', label: 'Tumblr' },
        { slug: 'vimeo', label: 'Vimeo' },
        { slug: 'flickr', label: 'Flickr' },
        { slug: 'medium', label: 'Medium' },
        { slug: 'wordpress', label: 'WordPress' },
        { slug: 'behance', label: 'Behance' },
        { slug: 'dribbble', label: 'Dribbble' },
        { slug: 'soundcloud', label: 'SoundCloud' },
        { slug: 'patreon', label: 'Patreon' },
        { slug: 'kickstarter', label: 'Kickstarter' },
        { slug: 'git', label: 'Git' },
        { slug: 'gitlab', label: 'GitLab' },
        { slug: 'bitbucket', label: 'Bitbucket' },
        { slug: 'docker', label: 'Docker' },
        { slug: 'npm', label: 'npm' },
        { slug: 'codepen', label: 'CodePen' },
        { slug: 'stackoverflow', label: 'Stack Overflow' },
        { slug: 'rss', label: 'RSS' },
        { slug: 'email', label: 'Email' },
        { slug: 'link', label: '链接' },
        { slug: 'google', label: 'Google' },
        { slug: 'apple', label: 'Apple' },
        { slug: 'amazon', label: 'Amazon' },
        { slug: 'microsoft', label: 'Microsoft' },
        { slug: 'paypal', label: 'PayPal' },
        { slug: 'cloudflare', label: 'Cloudflare' },
    ];

    var ICONIFY_BASE = 'https://api.iconify.design/simple-icons/';

    function buildOptionHtml(icon) {
        return '<option value="' + icon.slug + '" data-icon="' + icon.slug + '">' + icon.label + ' (' + icon.slug + ')</option>';
    }

    function buildRow(iconSlug, url, index) {
        var iconUrl = iconSlug ? ICONIFY_BASE + iconSlug + '.svg' : '';
        var selected = function (slug) {
            return slug === iconSlug ? 'selected' : '';
        };

        var optionsHtml = '<option value="">-- 选择图标 --</option>';
        for (var i = 0; i < KMAX_ICONS.length; i++) {
            optionsHtml += buildOptionHtml(KMAX_ICONS[i]);
        }

        var html = '<div class="kmax-social-row" data-index="' + index + '">' +
            '<div class="kmax-social-row-inner">' +
            '<div class="kmax-social-icon-preview">' +
            (iconSlug ? '<img src="' + iconUrl + '" alt="" onerror="this.style.display=\'none\'">' : '<span class="kmax-social-placeholder">★</span>') +
            '</div>' +
            '<select class="kmax-social-icon-select" data-icon-base="' + ICONIFY_BASE + '">' +
            optionsHtml +
            '</select>' +
            '<input type="url" class="kmax-social-url" placeholder="https://..." value="' + (url || '').replace(/"/g, '&quot;') + '" />' +
            '<button type="button" class="kmax-social-remove" title="删除">×</button>' +
            '</div>' +
            '</div>';

        return html;
    }

    function serializeData(container) {
        var rows = container.find('.kmax-social-row');
        var data = [];
        rows.each(function () {
            var row = $(this);
            var icon = row.find('.kmax-social-icon-select').val();
            var url = row.find('.kmax-social-url').val();
            if (icon && url) {
                data.push({ icon: icon, url: url });
            }
        });
        container.find('.kmax-social-hidden').val(JSON.stringify(data)).trigger('change');
    }

    $(document).ready(function () {
        // Initialize each repeater
        $('.kmax-social-repeater').each(function () {
            var container = $(this);
            var hidden = container.find('.kmax-social-hidden');
            var list = container.find('.kmax-social-list');
            var addBtn = container.find('.kmax-social-add');
            var stored = hidden.val();
            var data = [];

            try {
                data = stored ? JSON.parse(stored) : [];
            } catch (e) {
                data = [];
            }

            if (data.length === 0) {
                list.html('<div class="kmax-social-empty">暂无社交链接，点击下方按钮添加。</div>');
            } else {
                list.empty();
                for (var i = 0; i < data.length; i++) {
                    list.append(buildRow(data[i].icon, data[i].url, i));
                }
            }

            // Icon preview on select change
            list.on('change', '.kmax-social-icon-select', function () {
                var row = $(this).closest('.kmax-social-row');
                var icon = $(this).val();
                var base = $(this).data('icon-base');
                var preview = row.find('.kmax-social-icon-preview');

                if (icon) {
                    preview.html('<img src="' + base + icon + '.svg" alt="" onerror="this.style.display=\'none\'">');
                } else {
                    preview.html('<span class="kmax-social-placeholder">★</span>');
                }

                serializeData(container);
            });

            // URL change
            list.on('input', '.kmax-social-url', function () {
                serializeData(container);
            });

            // Remove
            list.on('click', '.kmax-social-remove', function () {
                $(this).closest('.kmax-social-row').remove();
                serializeData(container);
                if (list.find('.kmax-social-row').length === 0) {
                    list.html('<div class="kmax-social-empty">暂无社交链接，点击下方按钮添加。</div>');
                }
            });

            // Add
            addBtn.on('click', function () {
                list.find('.kmax-social-empty').remove();
                var count = list.find('.kmax-social-row').length;
                list.append(buildRow('', '', count));
                // Focus the new row's select
                list.find('.kmax-social-row:last .kmax-social-icon-select').focus();
            });
        });
    });
})(jQuery);
