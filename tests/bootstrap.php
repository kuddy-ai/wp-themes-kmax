<?php

require_once __DIR__ . '/../vendor/autoload.php';

// Define ABSPATH so source files don't exit
define('ABSPATH', '/tmp/wordpress/');

// Stub WordPress functions that are called during file load (before Brain\Monkey setup).
// These are empty stubs - actual mocking happens in test setUp via Brain\Monkey.
if ( ! function_exists( 'add_action' ) ) {
	function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) {}
}
if ( ! function_exists( 'get_post_type' ) ) {
	function get_post_type( $post_id = null ) { return ''; }
}
if ( ! function_exists( 'get_post_meta' ) ) {
	function get_post_meta( $post_id, $key = '', $single = false ) { return ''; }
}
if ( ! function_exists( 'sanitize_key' ) ) {
	function sanitize_key( $key ) { return $key; }
}
if ( ! function_exists( 'wp_cache_delete' ) ) {
	function wp_cache_delete( $key, $group = '' ) { return false; }
}

// Load source files so test functions are available.
// We do NOT define WP function stubs here — Brain\Monkey/Patchwork must
// initialize first (in test setUp) or it will throw DefinedTooEarly.
// PHP allows function definitions that reference undefined functions; the
// "undefined function" error only occurs at call time, which is after setUp.
require_once __DIR__ . '/../src/inc/helpers.php';
require_once __DIR__ . '/../src/inc/template-functions.php';
