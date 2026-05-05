<?php

if (!defined('ABSPATH')) {
    exit;
}

function kmax_avatar_initial_from_name(string $name): string
{
    $name = trim(wp_strip_all_tags($name));
    $name = $name !== '' ? $name : trim((string) get_bloginfo('name'));
    $name = $name !== '' ? $name : trim(kmax_get_brand_name());
    $name = $name !== '' ? $name : 'K';

    $initial = function_exists('mb_substr') ? mb_substr($name, 0, 1, 'UTF-8') : substr($name, 0, 1);
    return function_exists('mb_strtoupper') ? mb_strtoupper($initial, 'UTF-8') : strtoupper($initial);
}

function kmax_avatar_name_from_source($id_or_email, string $alt = ''): string
{
    if ($id_or_email instanceof WP_Comment) {
        return (string) $id_or_email->comment_author;
    }

    if ($id_or_email instanceof WP_User) {
        return (string) $id_or_email->display_name;
    }

    if (is_numeric($id_or_email)) {
        $user = get_user_by('id', (int) $id_or_email);
        if ($user instanceof WP_User) {
            return (string) $user->display_name;
        }
    }

    if (is_string($id_or_email) && is_email($id_or_email)) {
        $user = get_user_by('email', $id_or_email);
        if ($user instanceof WP_User) {
            return (string) $user->display_name;
        }

        return strstr($id_or_email, '@', true) ?: $id_or_email;
    }

    return $alt;
}

function kmax_default_avatar_markup(int $size = 96, string $name = ''): string
{
    $size = max(24, $size);
    $label = trim($name) !== '' ? $name : get_bloginfo('name');

    return sprintf(
        '<span class="avatar kmax-default-avatar" style="width:%1$dpx;height:%1$dpx;font-size:%2$dpx;" role="img" aria-label="%3$s">%4$s</span>',
        $size,
        max(14, (int) floor($size * 0.48)),
        esc_attr($label),
        esc_html(kmax_avatar_initial_from_name($label))
    );
}

function kmax_filter_default_avatar($avatar, $id_or_email, $size, $default, $alt, $args)
{
    if (!($id_or_email instanceof WP_Comment) && !empty($args['found_avatar'])) {
        return $avatar;
    }

    return kmax_default_avatar_markup((int) $size, kmax_avatar_name_from_source($id_or_email, (string) $alt));
}
add_filter('get_avatar', 'kmax_filter_default_avatar', 10, 6);
