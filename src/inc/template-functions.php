<?php

if (!defined('ABSPATH')) {
    exit;
}

function kmax_primary_menu(): void
{
    wp_nav_menu([
        'theme_location' => 'primary',
        'container' => false,
        'menu_class' => '',
        'fallback_cb' => '__return_empty_string',
    ]);
}
