<?php

if (!defined('ABSPATH')) {
    exit;
}

function kmax_sanitize_social_links($value): array
{
    if (empty($value)) {
        return [];
    }

    $data = json_decode($value, true);
    if (!is_array($data)) {
        return [];
    }

    $sanitized = [];
    foreach ($data as $item) {
        if (empty($item['icon']) || empty($item['url'])) {
            continue;
        }
        $sanitized[] = [
            'icon' => sanitize_key($item['icon']),
            'url' => esc_url_raw($item['url']),
        ];
    }

    return $sanitized;
}

function kmax_social_links(): array
{
    $links = get_theme_mod('social_links', []);
    if (!is_array($links)) {
        return [];
    }

    $result = [];
    foreach ($links as $link) {
        $icon = $link['icon'] ?? '';
        $url = $link['url'] ?? '';

        if (empty($icon) || empty($url)) {
            continue;
        }

        $result[] = [
            'icon' => $icon,
            'url' => esc_url($url),
            'icon_url' => 'https://api.iconify.design/simple-icons/' . $icon . '.svg',
        ];
    }

    return $result;
}

function kmax_render_social_links(string $wrapper_class = 'social', string $style = 'icon'): void
{
    $links = kmax_social_links();

    if (empty($links)) {
        return;
    }

    printf('<div class="%s" aria-label="%s">', esc_attr($wrapper_class), esc_attr__('社交链接', 'kmax'));

    foreach ($links as $link) {
        $target = ($link['icon'] === 'email') ? '' : ' target="_blank" rel="noopener"';

        if ($style === 'text') {
            printf(
                '<a href="%s" aria-label="%s"%s>%s</a>',
                esc_url($link['url']),
                esc_attr($link['icon']),
                $target,
                esc_html($link['icon'])
            );
        } else {
            printf(
                '<a href="%s" aria-label="%s"%s><span class="kmax-social-icon iconify" data-icon="simple-icons:%s"></span></a>',
                esc_url($link['url']),
                esc_attr($link['icon']),
                $target,
                esc_attr($link['icon'])
            );
        }
    }

    echo '</div>';
}
