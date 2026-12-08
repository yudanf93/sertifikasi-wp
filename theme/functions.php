<?php
/**
 * Fresh Consultant theme functions and definitions.
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FRESH_THEME_VERSION', '1.0.0' );
define( 'FRESH_THEME_DIR', get_template_directory() );
define( 'FRESH_THEME_URI', get_template_directory_uri() );

require_once FRESH_THEME_DIR . '/inc/setup.php';
require_once FRESH_THEME_DIR . '/inc/enqueue.php';
