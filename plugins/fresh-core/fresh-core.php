<?php
/**
 * Plugin Name:       Fresh Core
 * Description:       Core domain functionality for Fresh Consultant: Training CPT, taxonomies, schedules, registrations, REST API, and WP-CLI seeder.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      8.2
 * Author:            Fresh Consultant
 * Text Domain:       fresh-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FRESH_CORE_VERSION', '1.0.0' );
define( 'FRESH_CORE_DB_VERSION', '1.0.0' );
define( 'FRESH_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'FRESH_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once FRESH_CORE_PATH . 'inc/schema.php';
require_once FRESH_CORE_PATH . 'inc/post-types.php';
require_once FRESH_CORE_PATH . 'inc/schedules.php';
require_once FRESH_CORE_PATH . 'inc/meta-boxes.php';
require_once FRESH_CORE_PATH . 'inc/rest-api.php';
require_once FRESH_CORE_PATH . 'inc/admin-pages.php';
require_once FRESH_CORE_PATH . 'inc/seeder.php';

/**
 * Run on plugin activation.
 */
function fresh_core_activate(): void {
	fresh_core_install_schema();
	fresh_core_register_post_types();
	fresh_core_register_taxonomies();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'fresh_core_activate' );

/**
 * Run on plugin deactivation.
 */
function fresh_core_deactivate(): void {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'fresh_core_deactivate' );

add_action( 'plugins_loaded', 'fresh_core_maybe_upgrade_schema' );
