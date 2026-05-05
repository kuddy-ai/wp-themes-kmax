<?php

if (!defined('ABSPATH')) {
    exit;
}

function kmax_assets(): void
{
    wp_enqueue_style('kmax-style', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));
    wp_enqueue_script(
        'kmax-cover-tone',
        get_template_directory_uri() . '/assets/js/kmax.js',
        [],
        wp_get_theme()->get('Version'),
        true
    );

    wp_enqueue_script(
        'iconify',
        'https://code.iconify.design/3/3.1.1/iconify.min.js',
        [],
        '3.1.1',
        true
    );
    add_filter('script_loader_tag', static function ($tag, $handle) {
        if ($handle === 'iconify') {
            return str_replace(
                " src='",
                " integrity='sha384-Ok2uDHnWhbSMsjjXrs20mYHBe3BLztRYQuPMBhyLnjPNH7OqWdv/c8Bmv54yhfKR' crossorigin='anonymous' src='",
                $tag
            );
        }
        return $tag;
    }, 10, 2);
}
add_action('wp_enqueue_scripts', 'kmax_assets');
