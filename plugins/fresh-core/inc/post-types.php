<?php
/**
 * Custom Post Types and Taxonomies registration.
 *
 * @package FreshCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the 'training' Custom Post Type.
 */
function fresh_core_register_post_types(): void {
	$labels = array(
		'name'                  => __( 'Pelatihan', 'fresh-core' ),
		'singular_name'         => __( 'Pelatihan', 'fresh-core' ),
		'menu_name'             => __( 'Pelatihan', 'fresh-core' ),
		'add_new'               => __( 'Tambah Pelatihan', 'fresh-core' ),
		'add_new_item'          => __( 'Tambah Pelatihan Baru', 'fresh-core' ),
		'edit_item'             => __( 'Edit Pelatihan', 'fresh-core' ),
		'new_item'              => __( 'Pelatihan Baru', 'fresh-core' ),
		'view_item'             => __( 'Lihat Pelatihan', 'fresh-core' ),
		'search_items'          => __( 'Cari Pelatihan', 'fresh-core' ),
		'not_found'             => __( 'Pelatihan tidak ditemukan', 'fresh-core' ),
		'not_found_in_trash'    => __( 'Tidak ada pelatihan di sampah', 'fresh-core' ),
		'all_items'             => __( 'Semua Pelatihan', 'fresh-core' ),
	);

	register_post_type(
		'training',
		array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_rest'       => true,
			'has_archive'        => 'pelatihan',
			'rewrite'            => array(
				'slug'       => 'pelatihan',
				'with_front' => false,
			),
			'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'menu_position'      => 5,
			'menu_icon'          => 'dashicons-welcome-learn-more',
			'capability_type'    => 'post',
			'map_meta_cap'       => true,
		)
	);
}
add_action( 'init', 'fresh_core_register_post_types' );

/**
 * Register training taxonomies.
 */
function fresh_core_register_taxonomies(): void {
	$taxonomies = array(
		'training_category'      => array(
			'label'        => __( 'Kategori', 'fresh-core' ),
			'singular'     => __( 'Kategori', 'fresh-core' ),
			'slug'         => 'kategori-pelatihan',
			'hierarchical' => true,
		),
		'training_delivery'      => array(
			'label'        => __( 'Metode Pelaksanaan', 'fresh-core' ),
			'singular'     => __( 'Metode Pelaksanaan', 'fresh-core' ),
			'slug'         => 'metode-pelatihan',
			'hierarchical' => true,
		),
		'training_certification' => array(
			'label'        => __( 'Jenis Sertifikasi', 'fresh-core' ),
			'singular'     => __( 'Jenis Sertifikasi', 'fresh-core' ),
			'slug'         => 'sertifikasi-pelatihan',
			'hierarchical' => true,
		),
		'training_location'      => array(
			'label'        => __( 'Lokasi', 'fresh-core' ),
			'singular'     => __( 'Lokasi', 'fresh-core' ),
			'slug'         => 'lokasi-pelatihan',
			'hierarchical' => true,
		),
	);

	foreach ( $taxonomies as $taxonomy => $config ) {
		register_taxonomy(
			$taxonomy,
			array( 'training' ),
			array(
				'labels'            => array(
					'name'          => $config['label'],
					'singular_name' => $config['singular'],
				),
				'hierarchical'      => $config['hierarchical'],
				'public'            => true,
				'show_ui'           => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug'       => $config['slug'],
					'with_front' => false,
				),
			)
		);
	}
}
add_action( 'init', 'fresh_core_register_taxonomies' );
