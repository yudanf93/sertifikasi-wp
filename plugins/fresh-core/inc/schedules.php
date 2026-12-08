<?php
/**
 * Schedule query, formatting, and persistence helpers.
 *
 * @package FreshCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fetch schedules for a single training ordered by start_date ASC.
 *
 * @param int  $training_id   Post ID of the training.
 * @param bool $upcoming_only Whether to filter to end_date >= today (site timezone).
 * @return array<int, object>
 */
function fresh_core_get_training_schedules( int $training_id, bool $upcoming_only = false ): array {
	global $wpdb;

	$tables = fresh_core_table_names();
	$table  = $tables['schedules'];

	if ( $upcoming_only ) {
		$today = current_time( 'Y-m-d' );
		$sql   = $wpdb->prepare(
			"SELECT id, training_id, start_date, end_date, venue, city, created_at, updated_at
			 FROM {$table}
			 WHERE training_id = %d AND end_date >= %s
			 ORDER BY start_date ASC, id ASC",
			$training_id,
			$today
		);
	} else {
		$sql = $wpdb->prepare(
			"SELECT id, training_id, start_date, end_date, venue, city, created_at, updated_at
			 FROM {$table}
			 WHERE training_id = %d
			 ORDER BY start_date ASC, id ASC",
			$training_id
		);
	}

	$rows = $wpdb->get_results( $sql );
	return is_array( $rows ) ? $rows : array();
}

/**
 * Batch-fetch the nearest upcoming schedule per training ID to avoid N+1 queries.
 *
 * @param int[] $training_ids List of training post IDs.
 * @return array<int, object> Map of training_id => schedule object.
 */
function fresh_core_get_upcoming_schedules_batch( array $training_ids ): array {
	global $wpdb;

	$ids = array_values( array_unique( array_filter( array_map( 'absint', $training_ids ) ) ) );
	if ( empty( $ids ) ) {
		return array();
	}

	$tables       = fresh_core_table_names();
	$table        = $tables['schedules'];
	$today        = current_time( 'Y-m-d' );
	$placeholders = implode( ',', array_fill( 0, count( $ids ), '%d' ) );
	$params       = array_merge( $ids, array( $today ) );

	$sql = $wpdb->prepare(
		"SELECT id, training_id, start_date, end_date, venue, city
		 FROM {$table}
		 WHERE training_id IN ({$placeholders}) AND end_date >= %s
		 ORDER BY start_date ASC, id ASC",
		...$params
	);

	$rows = $wpdb->get_results( $sql );
	if ( ! is_array( $rows ) ) {
		return array();
	}

	$map = array();
	foreach ( $rows as $row ) {
		$tid = (int) $row->training_id;
		if ( ! isset( $map[ $tid ] ) ) {
			$map[ $tid ] = $row;
		}
	}

	return $map;
}

/**
 * Format a schedule date range in Indonesian using WordPress site timezone.
 *
 * @param string $start_date Y-m-d string.
 * @param string $end_date   Y-m-d string.
 * @return string
 */
function fresh_core_format_date_range( string $start_date, string $end_date ): string {
	$tz    = wp_timezone();
	$start = DateTimeImmutable::createFromFormat( 'Y-m-d', $start_date, $tz );
	$end   = DateTimeImmutable::createFromFormat( 'Y-m-d', $end_date, $tz );

	if ( ! $start || ! $end ) {
		return __( 'Jadwal TBA', 'fresh-core' );
	}

	$months = array(
		1  => 'Januari',
		2  => 'Februari',
		3  => 'Maret',
		4  => 'April',
		5  => 'Mei',
		6  => 'Juni',
		7  => 'Juli',
		8  => 'Agustus',
		9  => 'September',
		10 => 'Oktober',
		11 => 'November',
		12 => 'Desember',
	);

	$s_day   = (int) $start->format( 'j' );
	$s_month = $months[ (int) $start->format( 'n' ) ] ?? $start->format( 'F' );
	$s_year  = $start->format( 'Y' );

	$e_day   = (int) $end->format( 'j' );
	$e_month = $months[ (int) $end->format( 'n' ) ] ?? $end->format( 'F' );
	$e_year  = $end->format( 'Y' );

	if ( $start_date === $end_date ) {
		return sprintf( '%d %s %s', $s_day, $s_month, $s_year );
	}

	if ( $s_year === $e_year && $s_month === $e_month ) {
		return sprintf( '%d - %d %s %s', $s_day, $e_day, $s_month, $s_year );
	}

	if ( $s_year === $e_year ) {
		return sprintf( '%d %s - %d %s %s', $s_day, $s_month, $e_day, $e_month, $s_year );
	}

	return sprintf( '%d %s %s - %d %s %s', $s_day, $s_month, $s_year, $e_day, $e_month, $e_year );
}

/**
 * Insert a new training schedule with validation.
 *
 * @param array{training_id: int, start_date: string, end_date: string, venue?: string|null, city: string} $data Schedule input.
 * @return int|WP_Error Inserted row ID or WP_Error.
 */
function fresh_core_insert_schedule( array $data ) {
	global $wpdb;

	$training_id = absint( $data['training_id'] ?? 0 );
	$post        = get_post( $training_id );
	if ( ! $post || 'training' !== $post->post_type ) {
		return new WP_Error( 'invalid_training', __( 'Pelatihan tidak valid.', 'fresh-core' ) );
	}

	$start_date = sanitize_text_field( (string) ( $data['start_date'] ?? '' ) );
	$end_date   = sanitize_text_field( (string) ( $data['end_date'] ?? '' ) );
	$venue      = isset( $data['venue'] ) && '' !== trim( (string) $data['venue'] ) ? sanitize_text_field( (string) $data['venue'] ) : null;
	$city       = sanitize_text_field( (string) ( $data['city'] ?? '' ) );

	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $start_date ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $end_date ) ) {
		return new WP_Error( 'invalid_date', __( 'Format tanggal harus YYYY-MM-DD.', 'fresh-core' ) );
	}

	if ( $end_date < $start_date ) {
		return new WP_Error( 'invalid_date_range', __( 'Tanggal selesai harus lebih besar atau sama dengan tanggal mulai.', 'fresh-core' ) );
	}

	if ( '' === $city ) {
		return new WP_Error( 'missing_city', __( 'Kota jadwal wajib diisi.', 'fresh-core' ) );
	}

	// Sync city with training_location taxonomy so catalog location filters stay consistent.
	$term = get_term_by( 'name', $city, 'training_location' );
	if ( ! $term ) {
		$created = wp_insert_term( $city, 'training_location' );
		if ( ! is_wp_error( $created ) ) {
			wp_set_object_terms( $training_id, array( (int) $created['term_id'] ), 'training_location', true );
		}
	} else {
		wp_set_object_terms( $training_id, array( (int) $term->term_id ), 'training_location', true );
	}

	$tables = fresh_core_table_names();
	$now    = current_time( 'mysql' );

	$inserted = $wpdb->insert(
		$tables['schedules'],
		array(
			'training_id' => $training_id,
			'start_date'  => $start_date,
			'end_date'    => $end_date,
			'venue'       => $venue,
			'city'        => $city,
			'created_at'  => $now,
			'updated_at'  => $now,
		),
		array( '%d', '%s', '%s', '%s', '%s', '%s', '%s' )
	);

	if ( false === $inserted ) {
		return new WP_Error( 'db_error', __( 'Gagal menyimpan jadwal pelatihan.', 'fresh-core' ) );
	}

	return (int) $wpdb->insert_id;
}

/**
 * Delete a schedule row by ID.
 *
 * @param int $schedule_id Row ID.
 * @return bool
 */
function fresh_core_delete_schedule( int $schedule_id ): bool {
	global $wpdb;

	$tables  = fresh_core_table_names();
	$deleted = $wpdb->delete( $tables['schedules'], array( 'id' => $schedule_id ), array( '%d' ) );

	return false !== $deleted && $deleted > 0;
}
