<?php
/**
 * Database schema installation and versioned migrations.
 *
 * @package FreshCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return custom table names with current wpdb prefix.
 *
 * @return array{schedules: string, registrations: string}
 */
function fresh_core_table_names(): array {
	global $wpdb;

	return array(
		'schedules'     => $wpdb->prefix . 'training_schedules',
		'registrations' => $wpdb->prefix . 'training_registrations',
	);
}

/**
 * Install or upgrade custom domain tables using dbDelta.
 */
function fresh_core_install_schema(): void {
	global $wpdb;

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$charset_collate = $wpdb->get_charset_collate();
	$tables          = fresh_core_table_names();

	$sql_schedules = "CREATE TABLE {$tables['schedules']} (
		id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
		training_id BIGINT UNSIGNED NOT NULL,
		start_date DATE NOT NULL,
		end_date DATE NOT NULL,
		venue VARCHAR(255) NULL,
		city VARCHAR(100) NOT NULL,
		created_at DATETIME NOT NULL,
		updated_at DATETIME NOT NULL,
		PRIMARY KEY  (id),
		KEY idx_training_start (training_id, start_date)
	) {$charset_collate};";

	$sql_registrations = "CREATE TABLE {$tables['registrations']} (
		id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
		training_id BIGINT UNSIGNED NULL,
		training_title VARCHAR(255) NOT NULL,
		participant_count INT UNSIGNED NULL,
		company_name VARCHAR(255) NOT NULL,
		full_name VARCHAR(150) NOT NULL,
		email VARCHAR(150) NOT NULL,
		phone VARCHAR(30) NOT NULL,
		message TEXT NULL,
		status VARCHAR(20) NOT NULL DEFAULT 'pending',
		created_at DATETIME NOT NULL,
		updated_at DATETIME NOT NULL,
		PRIMARY KEY  (id),
		KEY idx_training_id (training_id),
		KEY idx_status (status)
	) {$charset_collate};";

	dbDelta( $sql_schedules );
	dbDelta( $sql_registrations );

	update_option( 'fresh_core_db_version', FRESH_CORE_DB_VERSION );
}

/**
 * Upgrade schema when plugin DB version changes.
 */
function fresh_core_maybe_upgrade_schema(): void {
	$installed_version = get_option( 'fresh_core_db_version', '' );
	if ( FRESH_CORE_DB_VERSION !== $installed_version ) {
		fresh_core_install_schema();
	}
}
