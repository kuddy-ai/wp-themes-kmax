<?php

require_once __DIR__ . '/../vendor/autoload.php';

// Define ABSPATH so source files don't exit
define('ABSPATH', '/tmp/wordpress/');

// Load source files so test functions are available.
// We do NOT define WP function stubs here — Brain\Monkey/Patchwork must
// initialize first (in test setUp) or it will throw DefinedTooEarly.
// PHP allows function definitions that reference undefined functions; the
// "undefined function" error only occurs at call time, which is after setUp.
require_once __DIR__ . '/../src/inc/helpers.php';
require_once __DIR__ . '/../src/inc/template-functions.php';
