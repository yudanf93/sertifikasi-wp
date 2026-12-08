<?php
/**
 * Repeatable deterministic demo data seeder (WP-CLI + manual helper).
 *
 * @package FreshCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Seed deterministic taxonomies, trainings, schedules, and registration page.
 * Safe to run multiple times (idempotent by post_name and term slug).
 *
 * @return array{created: int, skipped: int}
 */
function fresh_core_seed_demo_data(): array {
	fresh_core_install_schema();

	// 1. Seed taxonomies.
	$terms_map = array(
		'training_category'      => array(
			'k3-safety'  => 'K3 & Safety',
			'management' => 'Management',
			'lingkungan' => 'Lingkungan',
			'konstruksi' => 'Konstruksi',
		),
		'training_delivery'      => array(
			'online'  => 'Online',
			'offline' => 'Offline',
			'hybrid'  => 'Hybrid',
		),
		'training_certification' => array(
			'sertifikasi'     => 'Sertifikasi',
			'non-sertifikasi' => 'Non Sertifikasi',
		),
		'training_location'      => array(
			'yogyakarta' => 'Yogyakarta',
			'jakarta'    => 'Jakarta',
			'bandung'    => 'Bandung',
			'surabaya'   => 'Surabaya',
		),
	);

	foreach ( $terms_map as $taxonomy => $items ) {
		foreach ( $items as $slug => $name ) {
			if ( ! term_exists( $slug, $taxonomy ) ) {
				wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
			}
		}
	}

	// 2. Ensure /pendaftaran/ page exists.
	$reg_page = get_page_by_path( 'pendaftaran' );
	if ( ! $reg_page ) {
		$page_id = wp_insert_post(
			array(
				'post_title'   => 'Pendaftaran Pelatihan',
				'post_name'    => 'pendaftaran',
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			)
		);
		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-pendaftaran.php' );
		}
	}

	// 3. Deterministic training catalog (14 Sertifikasi + 14 Non Sertifikasi = 28 items for pagination testing).
	$shared_curriculum = array(
		array(
			'title' => 'Kelompok Dasar',
			'items' => array(
				'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)',
			),
		),
		array(
			'title' => 'Kelompok Inti',
			'items' => array(
				'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (4JP)',
				'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (4JP)',
				'Prinsip Penerapan Faktor Jatuh (4JP)',
				'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)',
				'Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring dan Struktur Miring (4JP)',
				'Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (4JP)',
			),
		),
		array(
			'title' => 'Kelompok Penunjang',
			'items' => array(
				'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)',
			),
		),
	);

	$shared_reqs = array(
		'Berpendidikan sekurang-kurangnya berpendidikan SD / sederajat',
		'Berbadan sehat (dibuktikan dengan surat keterangan dokter)',
		'Berkelakuan baik',
		'Bekerja penuh di instansi yang bersangkutan',
	);

	$shared_facilities = array(
		'Training Kit',
		'Handout / Modul Pelatihan',
		'Sertifikat',
		'1x Makan Siang & 2x Coffee Break',
		'Souvenir Eksklusif',
	);

	$shared_methods = array(
		'Pre Test',
		'Presentation',
		'Discussion',
		'Case Study',
		'Post Test',
		'Evaluation',
	);

	$base_overview = 'Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha, bekerja di ketinggian adalah kegiatan berisiko tinggi. Pelatihan ini dirancang untuk membekali peserta dengan pengetahuan regulasi, identifikasi bahaya, penggunaan alat pelindung jatuh, serta teknik kerja aman sesuai standar kompetensi nasional.';

	$catalog = array();

	$cert_titles = array(
		'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
		'Pelatihan Ahli K3 Umum Sertifikasi KEMNAKER RI',
		'Pembinaan dan Sertifikasi Operator Forklift Kelas II KEMNAKER RI',
		'Pelatihan Auditor Sistem Manajemen K3 (SMK3) PP 50/2012',
		'Pembinaan Ahli K3 Konstruksi Muda Sertifikasi BNSP',
		'Sertifikasi Petugas K3 Ruang Terbatas (Confined Space)',
		'Pembinaan Teknisi Perancah (Scaffolding) KEMNAKER RI',
		'Pelatihan dan Sertifikasi Petugas P3K di Tempat Kerja',
		'Sertifikasi Ahli K3 Listrik KEMNAKER RI',
		'Pelatihan Operator Crane Mobil Kelas II',
		'Sertifikasi Pengawas Operasional Pertama (POP) Pertambangan',
		'Pembinaan Ahli K3 Kimia dan B3',
		'Sertifikasi Penanggung Jawab Pengendalian Pencemaran Air (PPPA)',
		'Pelatihan dan Sertifikasi Fire Warden / Petugas Pemadam Kebakaran Kelas D',
	);

	$non_cert_titles = array(
		'Pelatihan Manajemen Risiko K3 Berbasis ISO 31000',
		'Workshop Implementasi ISO 45001:2018 Sistem Manajemen K3',
		'Pelatihan Investigasi Kecelakaan Kerja (Root Cause Analysis)',
		'Workshop Hazard Identification, Risk Assessment & Determining Control (HIRADC)',
		'Pelatihan Ergonomi dan Kesehatan Kerja di Lingkungan Industri',
		'In-House Training Keselamatan Berkendara (Defensive Driving)',
		'Pelatihan Tanggap Darurat Bencana dan Evakuasi Gedung',
		'Workshop Pengelolaan Limbah B3 dan Kepatuhan Lingkungan',
		'Pelatihan Lockout Tagout (LOTO) dan Keselamatan Energi Berbahaya',
		'Workshop Basic Safety Leadership untuk Supervisor Lapangan',
		'Pelatihan Pengukuran Lingkungan Kerja dan Higiene Industri',
		'Workshop Penyusunan Dokumen CSMS (Contractor Safety Management System)',
		'Pelatihan Keselamatan Kerja Laboratorium Kimia',
		'Workshop Audit Internal Terintegrasi ISO 9001, 14001 & 45001',
	);

	$categories = array( 'k3-safety', 'management', 'lingkungan', 'konstruksi' );
	$deliveries = array( 'online', 'offline', 'hybrid' );
	$locations  = array(
		array( 'slug' => 'yogyakarta', 'name' => 'Yogyakarta', 'venue' => 'Hotel Tentrem Yogyakarta' ),
		array( 'slug' => 'jakarta', 'name' => 'Jakarta', 'venue' => 'Menara Bidakara Jakarta' ),
		array( 'slug' => 'bandung', 'name' => 'Bandung', 'venue' => 'Hotel Pullman Bandung' ),
		array( 'slug' => 'surabaya', 'name' => 'Surabaya', 'venue' => 'JW Marriott Surabaya' ),
	);

	foreach ( $cert_titles as $i => $title ) {
		$catalog[] = array(
			'title'      => $title,
			'slug'       => sanitize_title( $title ),
			'cert'       => 'sertifikasi',
			'category'   => $categories[ $i % count( $categories ) ],
			'delivery'   => 0 === $i ? 'offline' : $deliveries[ $i % count( $deliveries ) ],
			'location'   => $locations[ $i % count( $locations ) ],
			'cert_note'  => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
			'day_offset' => 10 + ( $i * 5 ),
		);
	}

	foreach ( $non_cert_titles as $i => $title ) {
		$catalog[] = array(
			'title'      => $title,
			'slug'       => sanitize_title( $title ),
			'cert'       => 'non-sertifikasi',
			'category'   => $categories[ ( $i + 1 ) % count( $categories ) ],
			'delivery'   => $deliveries[ $i % count( $deliveries ) ],
			'location'   => $locations[ ( $i + 1 ) % count( $locations ) ],
			'cert_note'  => 'Termasuk Sertifikat Kehadiran Resmi PT Fresh Galang Mandiri',
			'day_offset' => 14 + ( $i * 6 ),
		);
	}

	$created = 0;
	$skipped = 0;

	foreach ( $catalog as $idx => $item ) {
		$existing = get_page_by_path( $item['slug'], OBJECT, 'training' );
		if ( $existing ) {
			$skipped++;
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'training',
				'post_status'  => 'publish',
				'post_title'   => $item['title'],
				'post_name'    => $item['slug'],
				'post_content' => $base_overview,
			)
		);

		if ( ! $post_id || is_wp_error( $post_id ) ) {
			continue;
		}

		wp_set_object_terms( $post_id, array( $item['category'] ), 'training_category' );
		wp_set_object_terms( $post_id, array( $item['delivery'] ), 'training_delivery' );
		wp_set_object_terms( $post_id, array( $item['cert'] ), 'training_certification' );
		wp_set_object_terms( $post_id, array( $item['location']['slug'] ), 'training_location' );

		update_post_meta( $post_id, '_fresh_certification_note', $item['cert_note'] );
		update_post_meta( $post_id, '_fresh_curriculum', $shared_curriculum );
		update_post_meta( $post_id, '_fresh_requirements', $shared_reqs );
		update_post_meta( $post_id, '_fresh_facilities', $shared_facilities );
		update_post_meta( $post_id, '_fresh_training_methods', $shared_methods );

		// Insert 2 upcoming schedules per training.
		$tz         = wp_timezone();
		$base_date  = new DateTimeImmutable( 'now', $tz );
		$start_1    = $base_date->modify( '+' . $item['day_offset'] . ' days' );
		$end_1      = $start_1->modify( '+2 days' );
		$start_2    = $start_1->modify( '+25 days' );
		$end_2      = $start_2->modify( '+2 days' );

		fresh_core_insert_schedule(
			array(
				'training_id' => $post_id,
				'start_date'  => $start_1->format( 'Y-m-d' ),
				'end_date'    => $end_1->format( 'Y-m-d' ),
				'venue'       => 'online' === $item['delivery'] ? 'Online via Zoom' : $item['location']['venue'],
				'city'        => $item['location']['name'],
			)
		);

		fresh_core_insert_schedule(
			array(
				'training_id' => $post_id,
				'start_date'  => $start_2->format( 'Y-m-d' ),
				'end_date'    => $end_2->format( 'Y-m-d' ),
				'venue'       => 'online' === $item['delivery'] ? 'Online via Zoom' : $item['location']['venue'],
				'city'        => $item['location']['name'],
			)
		);

		$created++;
	}

	return array(
		'created' => $created,
		'skipped' => $skipped,
	);
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'fresh seed',
		function () {
			$result = fresh_core_seed_demo_data();
			WP_CLI::success(
				sprintf(
					'Demo data seeded. Created: %d, Skipped (existing): %d.',
					$result['created'],
					$result['skipped']
				)
			);
		}
	);
}
