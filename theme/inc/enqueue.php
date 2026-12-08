<?php
/**
 * Vite asset loader (dev HMR + production manifest).
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Determine whether Vite dev server should be used.
 *
 * @return bool
 */
function fresh_is_vite_dev(): bool {
	return defined( 'FRESH_VITE_DEV' ) && FRESH_VITE_DEV;
}

/**
 * Load Vite production manifest.
 *
 * @return array<string, mixed>
 */
function fresh_get_vite_manifest(): array {
	static $manifest = null;
	if ( null !== $manifest ) {
		return $manifest;
	}

	$manifest_path = FRESH_THEME_DIR . '/dist/manifest.json';
	if ( ! file_exists( $manifest_path ) ) {
		$manifest = array();
		return $manifest;
	}

	$decoded  = json_decode( (string) file_get_contents( $manifest_path ), true );
	$manifest = is_array( $decoded ) ? $decoded : array();

	return $manifest;
}

/**
 * Enqueue theme stylesheets, scripts, and localized config.
 */
function fresh_enqueue_assets(): void {
	wp_enqueue_style(
		'fresh-google-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	if ( fresh_is_vite_dev() ) {
		$dev_server = 'http://localhost:5173';
		wp_enqueue_script( 'fresh-vite-client', $dev_server . '/@vite/client', array(), null, true );
		wp_enqueue_style( 'fresh-app-css', $dev_server . '/assets/css/app.css', array(), null );
		wp_enqueue_script( 'fresh-app-js', $dev_server . '/assets/js/app.js', array(), null, true );
	} else {
		$manifest = fresh_get_vite_manifest();

		if ( isset( $manifest['assets/css/app.css']['file'] ) ) {
			wp_enqueue_style(
				'fresh-app-css',
				FRESH_THEME_URI . '/dist/' . $manifest['assets/css/app.css']['file'],
				array( 'fresh-google-fonts' ),
				FRESH_THEME_VERSION
			);
		}

		if ( isset( $manifest['assets/js/app.js'] ) ) {
			$entry = $manifest['assets/js/app.js'];
			if ( ! empty( $entry['css'] ) && is_array( $entry['css'] ) ) {
				foreach ( $entry['css'] as $idx => $css_file ) {
					wp_enqueue_style(
						'fresh-app-js-css-' . $idx,
						FRESH_THEME_URI . '/dist/' . $css_file,
						array(),
						FRESH_THEME_VERSION
					);
				}
			}

			wp_enqueue_script(
				'fresh-app-js',
				FRESH_THEME_URI . '/dist/' . $entry['file'],
				array(),
				FRESH_THEME_VERSION,
				true
			);
		}
	}

	wp_localize_script(
		'fresh-app-js',
		'freshConfig',
		array(
			'restUrl'        => esc_url_raw( rest_url( 'fresh/v1/registrations' ) ),
			'archiveUrl'     => esc_url_raw( fresh_get_archive_url() ),
			'registrationUrl'=> esc_url_raw( fresh_get_registration_url() ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'fresh_enqueue_assets' );

/**
 * Add type="module" to Vite script tags.
 *
 * @param string $tag    Script tag HTML.
 * @param string $handle Script handle.
 * @param string $src    Script URL.
 * @return string
 */
function fresh_script_type_module( string $tag, string $handle, string $src ): string {
	if ( in_array( $handle, array( 'fresh-app-js', 'fresh-vite-client' ), true ) ) {
		return '<script type="module" src="' . esc_url( $src ) . '"></script>' . "\n";
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'fresh_script_type_module', 10, 3 );
