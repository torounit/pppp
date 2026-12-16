<?php
/**
 * PHPUnit bootstrap file
 *
 * @package PPPP
 */

// Load the Composer dependencies.
require_once dirname( __DIR__, 2 ) . '/vendor/autoload.php';

// wp-env provides WP_TESTS_DIR; otherwise use the wp-phpunit Composer package.
$pppp_tests_dir = getenv( 'WP_TESTS_DIR' );
if ( ! $pppp_tests_dir ) {
	$pppp_tests_dir = getenv( 'WP_PHPUNIT__DIR' );
}

if ( ! $pppp_tests_dir || ! file_exists( $pppp_tests_dir . '/includes/functions.php' ) ) {
	echo 'Could not find the WordPress test library. Run the tests with "pnpm run test:php".' . PHP_EOL;
	exit( 1 );
}

// Give access to tests_add_filter() function.
require_once $pppp_tests_dir . '/includes/functions.php';

tests_add_filter(
	'muplugins_loaded',
	function () {
		require dirname( __DIR__, 2 ) . '/pppp.php';
	}
);

// Start up the WP testing environment.
require $pppp_tests_dir . '/includes/bootstrap.php';
