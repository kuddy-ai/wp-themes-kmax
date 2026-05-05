<?php

require_once __DIR__ . '/../vendor/autoload.php';

// Define ABSPATH so source files don't exit
define('ABSPATH', '/tmp/wordpress/');

// Mark as testing environment so source files can skip WordPress hooks.
define('KMAX_TESTING', true);

// Load source files so test functions are available.
require_once __DIR__ . '/../src/inc/helpers.php';
require_once __DIR__ . '/../src/inc/template-functions.php';