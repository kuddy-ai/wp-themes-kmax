<?php

require_once __DIR__ . '/../vendor/autoload.php';

// Define ABSPATH so source files don't exit
define('ABSPATH', '/tmp/wordpress/');

// Stub WordPress functions called during source file loading
if (!function_exists('get_theme_mod')) {
    function get_theme_mod($name, $default = '') {
        return $default;
    }
}

if (!function_exists('get_template_directory')) {
    function get_template_directory() {
        return __DIR__ . '/../src';
    }
}

if (!function_exists('__')) {
    function __($text, $domain = 'default') {
        return $text;
    }
}

// Load source files so test functions are available
require_once __DIR__ . '/../src/inc/helpers.php';
require_once __DIR__ . '/../src/inc/template-functions.php';

// Bootstrap Brain\Monkey for test isolation
Brain\Monkey\setUp();
