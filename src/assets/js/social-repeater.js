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

    function buildGridIcons() {
        var html = '';
        for (var i = 0; i < KMAX_ICONS.length; i++) {
            var icon = KMAX_ICONS[i];
            html += '<div class="kmax-icon-option" data-slug="' + icon.slug + '" title="' + icon.label + '">' +
                '<img src="' + ICONIFY_BASE + icon.slug + '.svg" alt="" onerror="this.style.opacity=\'0.15\'" />' +
                '<span>' + icon.label + '</span>' +
                '</div>';
        }
        return html;
    }

    function buildItemHtml(iconSlug, url, index) {
        var iconUrl = iconSlug ? ICONIFY_BASE + iconSlug + '.svg' : '';
        var label = '';
        for (var i = 0; i < KMAX_ICONS.length; i++) {
            if (KMAX_ICONS[i].slug === iconSlug) {
                label = KMAX_ICONS[i].label;
                break;
            }
        }
        return '<div class="kmax-social-item" data-index="' + index + '">' +
            '<div class="kmax-social-item-inner">' +
            '<img src="' + iconUrl + '" alt="" class="kmax-social-item-icon" onerror="this.style.opacity=\'0.2\'" />' +
            '<span class="kmax-social-item-label">' + (label || iconSlug) + '</span>' +
            '<a href="' + url + '" target="_blank" rel="noopener" class="kmax-social-item-url">' + url + '</a>' +
            '<div class="kmax-social-item-actions">' +
            '<button type="button" class="kmax-social-edit" title="编辑">编辑</button>' +
            '<button type="button" class="kmax-social-delete" title="删除">删除</button>' +
            '</div>' +
            '</div>' +
            '</div>';
    }

    function serializeData(container) {
        var items = container.find('.kmax-social-item');
        var data = [];
        items.each(function () {
            var icon = $(this).data('icon');
            var url = $(this).data('url');
            if (icon && url) {
                data.push({ icon: icon, url: url });
            }
        });
        container.find('.kmax-social-hidden').val(JSON.stringify(data)).trigger('change');
    }

    function showForm(container, iconSlug, url, editIndex, isNew) {
        var form = container.find('.kmax-social-form');
        form.find('.kmax-social-form-url').val(url || '');

        if (isNew) {
            form.find('.kmax-social-form-title').text('新增社交链接');
            form.find('.kmax-social-form-confirm').text('添加');
            form.data('edit-index', -1);
            // Reset icon selection
            container.find('.kmax-icon-option').removeClass('selected');
            container.find('.kmax-picker-trigger').html('<span class="kmax-picker-placeholder">-- 选择图标 --</span>');
            container.find('.kmax-picker-trigger').removeData('slug');
            form.find('.kmax-picker-dropdown').removeClass('open');
        } else {
            form.find('.kmax-social-form-title').text('编辑社交链接');
            form.find('.kmax-social-form-confirm').text('保存');
            form.data('edit-index', editIndex);
            // Pre-select current icon
            container.find('.kmax-icon-option').removeClass('selected');
            var option = container.find('.kmax-icon-option[data-slug="' + iconSlug + '"]');
            option.addClass('selected');
            var optionLabel = option.find('span').text() || iconSlug;
            container.find('.kmax-picker-trigger').html('<img src="' + ICONIFY_BASE + iconSlug + '.svg" alt="" /> <span>' + optionLabel + '</span>');
            container.find('.kmax-picker-trigger').data('slug', iconSlug);
        }

        form.addClass('active');
        container.find('.kmax-social-list').hide();
        container.find('.kmax-social-add').hide();
    }

    function hideForm(container) {
        container.find('.kmax-social-form').removeClass('active');
        container.find('.kmax-social-list').show();
        container.find('.kmax-social-add').show();
    }

    function renderList(container) {
        var items = container.find('.kmax-social-item');
        var list = container.find('.kmax-social-list');
        list.empty();

        if (items.length === 0) {
            list.html('<div class="kmax-social-empty">暂无社交链接，点击下方按钮添加。</div>');
        } else {
            list.append(items);
        }
    }

    $(document).ready(function () {
        $('.kmax-social-repeater').each(function () {
            var container = $(this);
            var hidden = container.find('.kmax-social-hidden');
            var list = container.find('.kmax-social-list');
            var addBtn = container.find('.kmax-social-add');
            var stored = container.attr('data-initial') || hidden.val();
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
                    var item = $(buildItemHtml(data[i].icon, data[i].url, i));
                    item.data('icon', data[i].icon).data('url', data[i].url);
                    list.append(item);
                }
            }

            // Add button → show empty form
            addBtn.on('click', function () {
                showForm(container, '', '', -1, true);
            });

            // Cancel form
            container.on('click', '.kmax-social-form-cancel', function () {
                hideForm(container);
            });

            // Confirm form
            container.on('click', '.kmax-social-form-confirm', function () {
                var form = container.find('.kmax-social-form');
                var icon = form.find('.kmax-picker-trigger').data('slug');
                var url = form.find('.kmax-social-form-url').val();
                var editIndex = form.data('edit-index');

                if (!icon || !url) {
                    return;
                }

                var editItem = container.find('.kmax-social-item[data-editing="1"]');

                if (editIndex >= 0) {
                    editItem.data('icon', icon).data('url', url);
                    var newHtml = buildItemHtml(icon, url, editIndex);
                    var newItem = $(newHtml);
                    newItem.data('icon', icon).data('url', url);
                    editItem.replaceWith(newItem);
                } else {
                    var newIndex = container.find('.kmax-social-item').length;
                    var newItem = $(buildItemHtml(icon, url, newIndex));
                    newItem.data('icon', icon).data('url', url);
                    container.find('.kmax-social-empty').remove();
                    container.find('.kmax-social-list').append(newItem);
                }

                serializeData(container);
                hideForm(container);
            });

            // Edit item
            list.on('click', '.kmax-social-edit', function () {
                var item = $(this).closest('.kmax-social-item');
                item.attr('data-editing', '1');
                showForm(container, item.data('icon'), item.data('url'), parseInt(item.data('index')), false);
            });

            // Delete item
            list.on('click', '.kmax-social-delete', function () {
                $(this).closest('.kmax-social-item').remove();
                serializeData(container);
                renderList(container);
            });

            // Icon picker toggle (click trigger → open/close dropdown)
            container.on('click', '.kmax-picker-trigger', function (e) {
                e.stopPropagation();
                var dropdown = $(this).siblings('.kmax-picker-dropdown');
                var isOpen = dropdown.hasClass('open');

                // Close all other dropdowns first
                container.find('.kmax-picker-dropdown').removeClass('open');

                if (!isOpen) {
                    var rect = this.getBoundingClientRect();
                    dropdown.css({
                        top: (rect.bottom + 4) + 'px',
                        left: rect.left + 'px'
                    }).addClass('open');
                }
            });

            // Icon option select
            container.on('click', '.kmax-icon-option', function () {
                var slug = $(this).data('slug');
                var label = $(this).find('span').text();

                container.find('.kmax-icon-option').removeClass('selected');
                $(this).addClass('selected');

                container.find('.kmax-picker-trigger').html(
                    '<img src="' + ICONIFY_BASE + slug + '.svg" alt="" /> <span>' + label + '</span>'
                );
                container.find('.kmax-picker-trigger').data('slug', slug);
                container.find('.kmax-picker-dropdown').removeClass('open');
            });

            // Icon search filter
            container.on('input', '.kmax-picker-search', function () {
                var term = $(this).val().toLowerCase();
                container.find('.kmax-icon-option').each(function () {
                    var txt = $(this).find('span').text().toLowerCase();
                    var slg = $(this).data('slug') || '';
                    $(this).toggle(txt.indexOf(term) !== -1 || slg.indexOf(term) !== -1);
                });
            });

            // Close dropdown on outside click
            $(document).on('click', function (e) {
                if (!$(e.target).closest('.kmax-icon-picker').length) {
                    container.find('.kmax-picker-dropdown').removeClass('open');
                }
            });
        });
    });
})(jQuery);
