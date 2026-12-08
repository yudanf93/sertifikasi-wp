<?php
/**
 * Public REST API endpoint for training registrations.
 *
 * @package FreshCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register fresh/v1 REST routes.
 */
function fresh_core_register_rest_routes(): void {
	register_rest_route(
		'fresh/v1',
		'/registrations',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'fresh_core_handle_registration_submission',
			'permission_callback' => '__return_true',
			'args'                => array(
				'training_id'       => array(
					'type'              => 'integer',
					'required'          => false,
					'sanitize_callback' => 'absint',
				),
				'training_title'    => array(
					'type'              => 'string',
					'required'          => false,
					'sanitize_callback' => 'sanitize_text_field',
				),
				'participant_count' => array(
					'type'              => 'integer',
					'required'          => false,
					'sanitize_callback' => 'absint',
				),
				'company_name'      => array(
					'type'              => 'string',
					'required'          => true,
					'sanitize_callback' => 'sanitize_text_field',
				),
				'full_name'         => array(
					'type'              => 'string',
					'required'          => true,
					'sanitize_callback' => 'sanitize_text_field',
				),
				'email'             => array(
					'type'              => 'string',
					'required'          => true,
					'sanitize_callback' => 'sanitize_email',
				),
				'phone'             => array(
					'type'              => 'string',
					'required'          => true,
					'sanitize_callback' => 'sanitize_text_field',
				),
				'message'           => array(
					'type'              => 'string',
					'required'          => false,
					'sanitize_callback' => 'sanitize_textarea_field',
				),
				'source_form'       => array(
					'type'              => 'string',
					'required'          => false,
					'default'           => 'pendaftaran',
					'sanitize_callback' => 'sanitize_key',
				),
				'hp_website'        => array(
					'type'              => 'string',
					'required'          => false,
					'sanitize_callback' => 'sanitize_text_field',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'fresh_core_register_rest_routes' );

/**
 * Resolve client IP address safely for rate limiting only (not stored in DB/logs).
 *
 * @return string
 */
function fresh_core_get_client_ip_hash(): string {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	return md5( $ip . wp_salt( 'nonce' ) );
}

/**
 * Handle POST /wp-json/fresh/v1/registrations.
 *
 * @param WP_REST_Request $request Incoming REST request.
 * @return WP_REST_Response|WP_Error
 */
function fresh_core_handle_registration_submission( WP_REST_Request $request ) {
	global $wpdb;

	// 1. Honeypot anti-spam check.
	$honeypot = trim( (string) $request->get_param( 'hp_website' ) );
	if ( '' !== $honeypot ) {
		return new WP_REST_Response(
			array(
				'success' => false,
				'message' => __( 'Permintaan tidak valid.', 'fresh-core' ),
			),
			400
		);
	}

	// 2. Rate limiting (max 5 submissions per 10 minutes per IP hash).
	$rl_key   = 'fresh_reg_rl_' . fresh_core_get_client_ip_hash();
	$attempts = (int) get_transient( $rl_key );
	if ( $attempts >= 5 ) {
		return new WP_REST_Response(
			array(
				'success' => false,
				'message' => __( 'Terlalu banyak percobaan pendaftaran. Silakan tunggu beberapa menit sebelum mencoba lagi.', 'fresh-core' ),
			),
			429
		);
	}

	$source_form       = (string) $request->get_param( 'source_form' );
	$training_id       = absint( $request->get_param( 'training_id' ) );
	$training_title    = trim( (string) $request->get_param( 'training_title' ) );
	$participant_count = $request->get_param( 'participant_count' );
	$company_name      = trim( (string) $request->get_param( 'company_name' ) );
	$full_name         = trim( (string) $request->get_param( 'full_name' ) );
	$email             = trim( (string) $request->get_param( 'email' ) );
	$phone             = trim( (string) $request->get_param( 'phone' ) );
	$message           = trim( (string) $request->get_param( 'message' ) );

	$errors = array();

	// Resolve training_id and training_title server-side when training_id is supplied.
	$resolved_training_id = null;
	if ( $training_id > 0 ) {
		$post = get_post( $training_id );
		if ( ! $post || 'training' !== $post->post_type || 'publish' !== $post->post_status ) {
			$errors['training_id'] = __( 'Pelatihan yang dipilih tidak ditemukan.', 'fresh-core' );
		} else {
			$resolved_training_id = $training_id;
			$training_title       = html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' );
		}
	} else {
		if ( mb_strlen( $training_title ) < 3 || mb_strlen( $training_title ) > 255 ) {
			$errors['training_title'] = __( 'Judul pelatihan wajib diisi (minimal 3 karakter).', 'fresh-core' );
		}
	}

	// Participant count validation.
	$resolved_participants = null;
	if ( null !== $participant_count && '' !== (string) $participant_count && 0 !== $participant_count ) {
		$count = absint( $participant_count );
		if ( $count < 1 || $count > 10000 ) {
			$errors['participant_count'] = __( 'Jumlah peserta harus antara 1 sampai 10.000.', 'fresh-core' );
		} else {
			$resolved_participants = $count;
		}
	}

	if ( mb_strlen( $company_name ) < 2 || mb_strlen( $company_name ) > 255 ) {
		$errors['company_name'] = __( 'Nama perusahaan wajib diisi (minimal 2 karakter).', 'fresh-core' );
	}

	if ( mb_strlen( $full_name ) < 2 || mb_strlen( $full_name ) > 150 ) {
		$errors['full_name'] = __( 'Nama lengkap wajib diisi (minimal 2 karakter).', 'fresh-core' );
	}

	if ( '' === $email || ! is_email( $email ) || mb_strlen( $email ) > 150 ) {
		$errors['email'] = __( 'Alamat email tidak valid.', 'fresh-core' );
	}

	if ( '' === $phone || ! preg_match( '/^[0-9+\-\s()]{7,30}$/', $phone ) ) {
		$errors['phone'] = __( 'Nomor HP tidak valid (gunakan 7-30 digit angka).', 'fresh-core' );
	}

	if ( 'sidebar' === $source_form && mb_strlen( $message ) < 3 ) {
		$errors['message'] = __( 'Pesan wajib diisi.', 'fresh-core' );
	} elseif ( mb_strlen( $message ) > 2000 ) {
		$errors['message'] = __( 'Pesan maksimal 2000 karakter.', 'fresh-core' );
	}

	if ( ! empty( $errors ) ) {
		return new WP_REST_Response(
			array(
				'success' => false,
				'message' => __( 'Mohon periksa kembali data yang Anda masukkan.', 'fresh-core' ),
				'errors'  => $errors,
			),
			422
		);
	}

	$tables = fresh_core_table_names();
	$now    = current_time( 'mysql' );

	$data = array(
		'training_id'       => $resolved_training_id,
		'training_title'    => mb_substr( $training_title, 0, 255 ),
		'participant_count' => $resolved_participants,
		'company_name'      => mb_substr( $company_name, 0, 255 ),
		'full_name'         => mb_substr( $full_name, 0, 150 ),
		'email'             => mb_substr( $email, 0, 150 ),
		'phone'             => mb_substr( $phone, 0, 30 ),
		'message'           => '' !== $message ? $message : null,
		'status'            => 'pending',
		'created_at'        => $now,
		'updated_at'        => $now,
	);

	$formats = array(
		null === $resolved_training_id ? null : '%d',
		'%s',
		null === $resolved_participants ? null : '%d',
		'%s',
		'%s',
		'%s',
		'%s',
		null === $data['message'] ? null : '%s',
		'%s',
		'%s',
		'%s',
	);

	// Use wpdb->insert cleanly; null values are handled via explicit SQL if needed, or filter out nulls.
	$insert_data   = array();
	$insert_format = array();
	foreach ( $data as $col => $val ) {
		if ( null !== $val ) {
			$insert_data[ $col ] = $val;
			$insert_format[]     = in_array( $col, array( 'training_id', 'participant_count' ), true ) ? '%d' : '%s';
		}
	}

	$inserted = $wpdb->insert( $tables['registrations'], $insert_data, $insert_format );

	if ( false === $inserted ) {
		return new WP_REST_Response(
			array(
				'success' => false,
				'message' => __( 'Terjadi kesalahan saat menyimpan pendaftaran. Silakan coba lagi.', 'fresh-core' ),
			),
			500
		);
	}

	set_transient( $rl_key, $attempts + 1, 10 * MINUTE_IN_SECONDS );

	return new WP_REST_Response(
		array(
			'success'         => true,
			'registration_id' => (int) $wpdb->insert_id,
			'message'         => __( 'Pendaftaran pelatihan berhasil dikirim! Tim kami akan segera menghubungi Anda.', 'fresh-core' ),
		),
		201
	);
}
