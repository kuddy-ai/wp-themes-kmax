<?php

require_once __DIR__ . '/../vendor/autoload.php';

// Define ABSPATH so source files don't exit
define('ABSPATH', '/tmp/wordpress/');

// Mark as testing environment so source files can skip WordPress hooks.
define('KMAX_TESTING', true);

// Define WordPress time constants.
define('HOUR_IN_SECONDS', 3600);
define('DAY_IN_SECONDS', 86400);

// Stub WP_Query class for tests.
// Tests can set $GLOBALS['kmax_test_query_posts'] to control returned posts.
if ( ! class_exists( 'WP_Query' ) ) {
	class WP_Query {
		public $posts = array();
		public function __construct( array $args = array() ) {
			// Allow tests to inject mock posts via global variable.
			if ( isset( $GLOBALS['kmax_test_query_posts'] ) ) {
				$this->posts = $GLOBALS['kmax_test_query_posts'];
			}
		}
	}
}

// Stub WordPress sanitize_key function.
// Brain\Monkey cannot redefine functions that already exist.
if ( ! function_exists( 'sanitize_key' ) ) {
	function sanitize_key( $key ) { return strtolower( preg_replace( '/[^a-z0-9_\-]/', '', $key ) ); }
}

// Load source files so test functions are available.
require_once __DIR__ . '/../src/inc/helpers.php';
require_once __DIR__ . '/../src/inc/template-functions.php';