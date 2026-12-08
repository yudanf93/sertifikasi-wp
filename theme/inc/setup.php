<?php
/**
 * Theme setup, menus, image sizes, and query helpers.
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configure theme supports and navigation menus.
 */
function fresh_theme_setup(): void {
	load_theme_textdomain( 'fresh', FRESH_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'fresh' ),
			'footer'  => __( 'Footer Navigation', 'fresh' ),
		)
	);

	add_image_size( 'fresh-card-thumb', 320, 320, true );
	add_image_size( 'fresh-detail-hero', 720, 540, true );
}
add_action( 'after_setup_theme', 'fresh_theme_setup' );

/**
 * Resolve training archive URL safely.
 *
 * @return string
 */
function fresh_get_archive_url(): string {
	$url = get_post_type_archive_link( 'training' );
	return $url ? $url : home_url( '/pelatihan/' );
}

/**
 * Resolve registration page URL with optional training_id query arg.
 *
 * @param int $training_id Optional training post ID.
 * @return string
 */
function fresh_get_registration_url( int $training_id = 0 ): string {
	$page = get_page_by_path( 'pendaftaran' );
	$url  = $page ? get_permalink( $page ) : home_url( '/pendaftaran/' );
	if ( $training_id > 0 ) {
		$url = add_query_arg( 'training_id', $training_id, $url );
	}
	return $url;
}

/**
 * Return primary menu items (uses WP menu if assigned, otherwise documented fallback links).
 *
 * @return array<int, array{label: string, url: string, has_children?: bool, is_current?: bool}>
 */
function fresh_get_primary_nav_items(): array {
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['primary'] ) ) {
		$menu_items = wp_get_nav_menu_items( $locations['primary'] );
		if ( is_array( $menu_items ) && ! empty( $menu_items ) ) {
			$items = array();
			foreach ( $menu_items as $item ) {
				if ( 0 === (int) $item->menu_item_parent ) {
					$items[] = array(
						'label'        => $item->title,
						'url'          => $item->url,
						'has_children' => false,
						'is_current'   => false,
					);
				}
			}
			return $items;
		}
	}

	$archive_url = fresh_get_archive_url();
	$reg_url     = fresh_get_registration_url();

	return array(
		array( 'label' => 'Beranda', 'url' => home_url( '/' ) ),
		array( 'label' => 'Tentang Kami', 'url' => '#tentang-kami' ),
		array( 'label' => 'Pelatihan', 'url' => $archive_url, 'has_children' => true ),
		array( 'label' => 'Artikel', 'url' => '#artikel' ),
		array( 'label' => 'Aktivitas', 'url' => '#aktivitas' ),
		array( 'label' => 'Kontak', 'url' => $reg_url ),
	);
}
