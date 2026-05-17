<?php

require_once __DIR__ . '/../vendor/autoload.php';

// Define ABSPATH so source files don't exit
define('ABSPATH', '/tmp/wordpress/');

// Mark as testing environment so source files can skip WordPress hooks.
define('KMAX_TESTING', true);

// Define WordPress time constants.
define('MINUTE_IN_SECONDS', 60);
define('HOUR_IN_SECONDS', 3600);
define('DAY_IN_SECONDS', 86400);

// Stub WP_Query class for tests.
if ( ! class_exists( 'WP_Query' ) ) {
	class WP_Query {
		public $posts = array();
		public array $query_vars = array();
		public function __construct( array $args = array() ) {
			$this->query_vars = $args;
			if ( isset( $GLOBALS['kmax_test_query_posts'] ) ) {
				$this->posts = $GLOBALS['kmax_test_query_posts'];
			}
		}
	}
}

// Stub WP_Error class for tests.
if ( ! class_exists( 'WP_Error' ) ) {
	class WP_Error {
		private array $errors = array();
		private array $error_data = array();
		public function __construct( $code = '', $message = '', $data = '' ) {
			if ( $code && $message ) {
				$this->errors[$code] = $message;
				if ( $data ) {
					$this->error_data[$code] = $data;
				}
			}
		}
		public function get_error_message( $code = '' ) {
			return '';
		}
	}
}

// Stub WP_Comment and WP_User classes for avatar tests.
if ( ! class_exists( 'WP_Comment' ) ) {
	class WP_Comment {
		public string $comment_author = '';
	}
}
if ( ! class_exists( 'WP_User' ) ) {
	class WP_User {
		public int $ID = 0;
		public string $display_name = '';
		public string $user_login = '';
		public string $user_email = '';
		public string $user_pass = '';
		public string $user_registered = '';
		public array $roles = array();
	}
}
if ( ! class_exists( 'WP_Post' ) ) {
	class WP_Post {
		public int $ID = 0;
		public string $post_content = '';
		public string $post_status = 'publish';
		public string $post_password = '';
		public string $post_modified = '';
		public string $post_title = '';
		public string $post_type = 'post';
		public string $post_excerpt = '';
	}
}
if ( ! class_exists( 'WP_Theme' ) ) {
	class WP_Theme {
		public function get( $header ) {
			return '';
		}
	}
}

// Stub WordPress sanitize_key function.
if ( ! function_exists( 'sanitize_key' ) ) {
	function sanitize_key( $key ) {
		$key = strtolower( $key );
		return preg_replace( '/[^a-z0-9_\-]/', '', $key );
	}
}

// Stub WordPress hook functions - required at global scope for source file loading.
// Only stub functions that are called during file loading (add_action, add_filter, etc.).
// Functions called at runtime (get_permalink, get_post_meta, etc.) are mocked by Brain\Monkey.
if ( ! function_exists( 'add_filter' ) ) {
	function add_filter( $hook, $callback, $priority = 10, $accepted_args = 1 ) {}
}
if ( ! function_exists( 'add_action' ) ) {
	function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) {}
}
if ( ! function_exists( 'add_image_size' ) ) {
	function add_image_size( $name, $width = 0, $height = 0, $crop = false ) {}
}
if ( ! function_exists( 'add_rewrite_endpoint' ) ) {
	function add_rewrite_endpoint( $name, $places ) {}
}
if ( ! function_exists( 'add_rewrite_rule' ) ) {
	function add_rewrite_rule( $regex, $redirect, $after = 'bottom' ) {}
}

// Load source files so test functions are available.
require_once __DIR__ . '/../src/inc/helpers.php';
require_once __DIR__ . '/../src/inc/template-functions.php';
require_once __DIR__ . '/../src/inc/social-links.php';
require_once __DIR__ . '/../src/inc/avatars.php';
require_once __DIR__ . '/../src/inc/customizer.php';
require_once __DIR__ . '/../src/inc/theme-setup.php';
require_once __DIR__ . '/../src/inc/assets.php';
require_once __DIR__ . '/../src/inc/block-patterns.php';
require_once __DIR__ . '/../src/inc/login.php';
require_once __DIR__ . '/../src/inc/user-system/helpers.php';
require_once __DIR__ . '/../src/inc/user-system/auth.php';
require_once __DIR__ . '/../src/inc/user-system/handlers.php';
require_once __DIR__ . '/../src/inc/user-system/shortcodes.php';
require_once __DIR__ . '/../src/inc/user-system/bootstrap.php';
require_once __DIR__ . '/../src/inc/ai-friendly.php';
