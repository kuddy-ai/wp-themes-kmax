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

    function buildIconPickerOptions() {
        var html = '';
        for (var i = 0; i < KMAX_ICONS.length; i++) {
            var icon = KMAX_ICONS[i];
            html += '<div class="kmax-icon-option" data-slug="' + icon.slug + '">' +
                '<img src="' + ICONIFY_BASE + icon.slug + '.svg" alt="" onerror="this.style.opacity=\'0.3\'" />' +
                '<span>' + icon.label + '</span>' +
                '</div>';
        }
        return html;
    }

    function buildRow(iconSlug, url, index) {
        var iconUrl = iconSlug ? ICONIFY_BASE + iconSlug + '.svg' : '';
        var iconLabel = '';
        for (var i = 0; i < KMAX_ICONS.length; i++) {
            if (KMAX_ICONS[i].slug === iconSlug) {
                iconLabel = KMAX_ICONS[i].label;
                break;
            }
        }

        var displayHtml = iconSlug
            ? '<img src="' + iconUrl + '" alt="" /><span class="kmax-picker-label">' + iconLabel + '</span>'
            : '<span class="kmax-picker-placeholder">选择图标</span>';

        var html = '<div class="kmax-social-row" data-index="' + index + '">' +
            '<div class="kmax-social-row-inner">' +
            '<div class="kmax-icon-picker">' +
            '<div class="kmax-picker-trigger">' + displayHtml + '</div>' +
            '<div class="kmax-picker-dropdown">' +
            '<input type="text" class="kmax-picker-search" placeholder="搜索图标..." />' +
            '<div class="kmax-picker-options">' + buildIconPickerOptions() + '</div>' +
            '</div>' +
            '</div>' +
            '<input type="hidden" class="kmax-social-icon-value" value="' + iconSlug + '" />' +
            '<input type="url" class="kmax-social-url" placeholder="https://..." value="' + (url || '').replace(/"/g, '&quot;') + '" />' +
            '<button type="button" class="kmax-social-remove" title="删除">×</button>' +
            '</div>' +
            '</div>';

        return html;
    }

    function selectIcon(row, slug) {
        var iconUrl = slug ? ICONIFY_BASE + slug + '.svg' : '';
        var iconLabel = '';
        for (var i = 0; i < KMAX_ICONS.length; i++) {
            if (KMAX_ICONS[i].slug === slug) {
                iconLabel = KMAX_ICONS[i].label;
                break;
            }
        }

        var displayHtml = slug
            ? '<img src="' + iconUrl + '" alt="" /><span class="kmax-picker-label">' + iconLabel + '</span>'
            : '<span class="kmax-picker-placeholder">选择图标</span>';

        row.find('.kmax-picker-trigger').html(displayHtml);
        row.find('.kmax-social-icon-value').val(slug);
        row.find('.kmax-picker-dropdown').removeClass('open');
        row.find('.kmax-picker-search').val('');
        row.find('.kmax-picker-option').show();
    }

    function serializeData(container) {
        var rows = container.find('.kmax-social-row');
        var data = [];
        rows.each(function () {
            var row = $(this);
            var icon = row.find('.kmax-social-icon-value').val();
            var url = row.find('.kmax-social-url').val();
            if (icon && url) {
                data.push({ icon: icon, url: url });
            }
        });
        container.find('.kmax-social-hidden').val(JSON.stringify(data)).trigger('change');
    }

    $(document).ready(function () {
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

            // Toggle dropdown
            list.on('click', '.kmax-picker-trigger', function (e) {
                e.stopPropagation();
                var row = $(this).closest('.kmax-social-row');
                var dropdown = row.find('.kmax-picker-dropdown');

                // Close all other dropdowns
                list.find('.kmax-picker-dropdown').not(dropdown).removeClass('open');
                dropdown.toggleClass('open');

                if (dropdown.hasClass('open')) {
                    dropdown.find('.kmax-picker-search').focus();
                }
            });

            // Search filter
            list.on('input', '.kmax-picker-search', function () {
                var term = $(this).val().toLowerCase();
                var dropdown = $(this).closest('.kmax-picker-dropdown');
                dropdown.find('.kmax-icon-option').each(function () {
                    var label = $(this).find('span').text().toLowerCase();
                    var slug = $(this).data('slug').toLowerCase();
                    $(this).toggle(label.indexOf(term) !== -1 || slug.indexOf(term) !== -1);
                });
            });

            // Select icon
            list.on('click', '.kmax-icon-option', function () {
                var row = $(this).closest('.kmax-social-row');
                var slug = $(this).data('slug');
                selectIcon(row, slug);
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
            });
        });

        // Close dropdowns on outside click
        $(document).on('click', function () {
            $('.kmax-picker-dropdown').removeClass('open');
        });
    });
})(jQuery);
