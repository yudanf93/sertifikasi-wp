<?php
/**
 * Native WordPress admin meta boxes for Training CPT.
 *
 * @package FreshCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retrieve structured training metadata with safe defaults.
 *
 * @param int $post_id Training post ID.
 * @return array{
 *     certification_note: string,
 *     curriculum: array<int, array{title: string, items: string[]}>,
 *     requirements: string[],
 *     facilities: string[],
 *     training_methods: string[]
 * }
 */
function fresh_core_get_training_meta( int $post_id ): array {
	$cert_note  = get_post_meta( $post_id, '_fresh_certification_note', true );
	$curriculum = get_post_meta( $post_id, '_fresh_curriculum', true );
	$reqs       = get_post_meta( $post_id, '_fresh_requirements', true );
	$facilities = get_post_meta( $post_id, '_fresh_facilities', true );
	$methods    = get_post_meta( $post_id, '_fresh_training_methods', true );

	return array(
		'certification_note' => is_string( $cert_note ) ? $cert_note : '',
		'curriculum'         => is_array( $curriculum ) ? $curriculum : array(),
		'requirements'       => is_array( $reqs ) ? $reqs : array(),
		'facilities'         => is_array( $facilities ) ? $facilities : array(),
		'training_methods'   => is_array( $methods ) ? $methods : array(),
	);
}

/**
 * Register meta boxes for training post type.
 */
function fresh_core_register_meta_boxes(): void {
	add_meta_box(
		'fresh_training_details',
		__( 'Detail Pelatihan, Kurikulum & Fasilitas', 'fresh-core' ),
		'fresh_core_render_details_meta_box',
		'training',
		'normal',
		'high'
	);

	add_meta_box(
		'fresh_training_schedules',
		__( 'Jadwal Pelatihan', 'fresh-core' ),
		'fresh_core_render_schedules_meta_box',
		'training',
		'normal',
		'default'
	);
}
add_action( 'add_meta_boxes_training', 'fresh_core_register_meta_boxes' );

/**
 * Render training details and curriculum meta box.
 *
 * @param WP_Post $post Current post.
 */
function fresh_core_render_details_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'fresh_save_training_meta', 'fresh_training_meta_nonce' );
	$meta = fresh_core_get_training_meta( $post->ID );
	?>
	<style>
		.fresh-mb-section { margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid #e2e8f0; }
		.fresh-mb-section label { display: block; font-weight: 600; margin-bottom: 6px; }
		.fresh-mb-group { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 12px; margin-bottom: 10px; }
		.fresh-mb-row { display: flex; gap: 8px; align-items: center; margin-bottom: 8px; }
		.fresh-mb-row input[type="text"] { flex: 1; }
		.fresh-mb-help { color: #64748b; font-size: 12px; margin-top: 4px; }
	</style>

	<div class="fresh-mb-section">
		<label for="fresh_certification_note"><?php esc_html_e( 'Catatan Sertifikasi', 'fresh-core' ); ?></label>
		<input type="text" id="fresh_certification_note" name="fresh_certification_note" class="large-text"
			value="<?php echo esc_attr( $meta['certification_note'] ); ?>"
			placeholder="Contoh: Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)">
	</div>

	<div class="fresh-mb-section">
		<label><?php esc_html_e( 'Modul / Kurikulum (Kelompok & Daftar Materi)', 'fresh-core' ); ?></label>
		<div id="fresh-curriculum-groups">
			<?php
			$groups = ! empty( $meta['curriculum'] ) ? $meta['curriculum'] : array( array( 'title' => '', 'items' => array() ) );
			foreach ( $groups as $idx => $group ) :
				$g_title = $group['title'] ?? '';
				$g_items = isset( $group['items'] ) && is_array( $group['items'] ) ? implode( "\n", $group['items'] ) : '';
				?>
				<div class="fresh-mb-group">
					<div class="fresh-mb-row">
						<input type="text" name="fresh_curriculum[<?php echo (int) $idx; ?>][title]"
							value="<?php echo esc_attr( $g_title ); ?>"
							placeholder="Nama Kelompok (mis. Kelompok Dasar)">
						<button type="button" class="button fresh-remove-group">Hapus Kelompok</button>
					</div>
					<textarea name="fresh_curriculum[<?php echo (int) $idx; ?>][items]" rows="4" class="large-text"
						placeholder="Satu materi per baris"><?php echo esc_textarea( $g_items ); ?></textarea>
				</div>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button button-secondary" id="fresh-add-curriculum-group">+ Tambah Kelompok Kurikulum</button>
	</div>

	<div class="fresh-mb-section">
		<label for="fresh_requirements"><?php esc_html_e( 'Persyaratan Peserta (satu per baris)', 'fresh-core' ); ?></label>
		<textarea id="fresh_requirements" name="fresh_requirements" rows="4" class="large-text"
			placeholder="Berpendidikan sekurang-kurangnya berpendidikan SD&#10;Berbadan sehat"><?php echo esc_textarea( implode( "\n", $meta['requirements'] ) ); ?></textarea>
	</div>

	<div class="fresh-mb-section">
		<label for="fresh_facilities"><?php esc_html_e( 'Fasilitas (satu per baris)', 'fresh-core' ); ?></label>
		<textarea id="fresh_facilities" name="fresh_facilities" rows="4" class="large-text"
			placeholder="Training Kit&#10;Handout&#10;Sertifikat"><?php echo esc_textarea( implode( "\n", $meta['facilities'] ) ); ?></textarea>
	</div>

	<div class="fresh-mb-section" style="border-bottom:none;">
		<label for="fresh_training_methods"><?php esc_html_e( 'Training Method (satu per baris)', 'fresh-core' ); ?></label>
		<textarea id="fresh_training_methods" name="fresh_training_methods" rows="4" class="large-text"
			placeholder="Pre Test&#10;Presentation&#10;Discussion"><?php echo esc_textarea( implode( "\n", $meta['training_methods'] ) ); ?></textarea>
	</div>

	<script>
	(function() {
		const container = document.getElementById('fresh-curriculum-groups');
		const addBtn = document.getElementById('fresh-add-curriculum-group');
		if (!container || !addBtn) return;

		let nextIdx = container.querySelectorAll('.fresh-mb-group').length;
		addBtn.addEventListener('click', function() {
			const div = document.createElement('div');
			div.className = 'fresh-mb-group';
			div.innerHTML =
				'<div class="fresh-mb-row">' +
					'<input type="text" name="fresh_curriculum[' + nextIdx + '][title]" placeholder="Nama Kelompok (mis. Kelompok Inti)">' +
					'<button type="button" class="button fresh-remove-group">Hapus Kelompok</button>' +
				'</div>' +
				'<textarea name="fresh_curriculum[' + nextIdx + '][items]" rows="4" class="large-text" placeholder="Satu materi per baris"></textarea>';
			container.appendChild(div);
			nextIdx++;
		});

		container.addEventListener('click', function(e) {
			if (e.target && e.target.classList.contains('fresh-remove-group')) {
				const groups = container.querySelectorAll('.fresh-mb-group');
				if (groups.length > 1) {
					e.target.closest('.fresh-mb-group').remove();
				}
			}
		});
	})();
	</script>
	<?php
}

/**
 * Render schedules management meta box on training edit screen.
 *
 * @param WP_Post $post Current post.
 */
function fresh_core_render_schedules_meta_box( WP_Post $post ): void {
	$schedules = fresh_core_get_training_schedules( $post->ID, false );
	$locations = get_terms(
		array(
			'taxonomy'   => 'training_location',
			'hide_empty' => false,
		)
	);
	?>
	<p class="description">
		<?php esc_html_e( 'Kelola jadwal pelatihan. Kota jadwal otomatis disinkronkan dengan taksonomi Lokasi.', 'fresh-core' ); ?>
	</p>

	<?php if ( ! empty( $schedules ) ) : ?>
		<table class="widefat striped" style="margin-bottom:14px;">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Tanggal Mulai', 'fresh-core' ); ?></th>
					<th><?php esc_html_e( 'Tanggal Selesai', 'fresh-core' ); ?></th>
					<th><?php esc_html_e( 'Tempat / Venue', 'fresh-core' ); ?></th>
					<th><?php esc_html_e( 'Kota', 'fresh-core' ); ?></th>
					<th><?php esc_html_e( 'Hapus', 'fresh-core' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $schedules as $row ) : ?>
					<tr>
						<td><?php echo esc_html( $row->start_date ); ?></td>
						<td><?php echo esc_html( $row->end_date ); ?></td>
						<td><?php echo esc_html( $row->venue ? $row->venue : '-' ); ?></td>
						<td><?php echo esc_html( $row->city ); ?></td>
						<td>
							<label>
								<input type="checkbox" name="fresh_delete_schedules[]" value="<?php echo (int) $row->id; ?>">
								<?php esc_html_e( 'Hapus', 'fresh-core' ); ?>
							</label>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php else : ?>
		<p><em><?php esc_html_e( 'Belum ada jadwal untuk pelatihan ini.', 'fresh-core' ); ?></em></p>
	<?php endif; ?>

	<h4><?php esc_html_e( 'Tambah Jadwal Baru (opsional saat menyimpan)', 'fresh-core' ); ?></h4>
	<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;">
		<div>
			<label for="fresh_new_start_date"><strong><?php esc_html_e( 'Tanggal Mulai', 'fresh-core' ); ?></strong></label><br>
			<input type="date" id="fresh_new_start_date" name="fresh_new_schedule[start_date]" class="widefat">
		</div>
		<div>
			<label for="fresh_new_end_date"><strong><?php esc_html_e( 'Tanggal Selesai', 'fresh-core' ); ?></strong></label><br>
			<input type="date" id="fresh_new_end_date" name="fresh_new_schedule[end_date]" class="widefat">
		</div>
		<div>
			<label for="fresh_new_venue"><strong><?php esc_html_e( 'Tempat (Opsional)', 'fresh-core' ); ?></strong></label><br>
			<input type="text" id="fresh_new_venue" name="fresh_new_schedule[venue]" class="widefat" placeholder="Mis. Hotel Tentrem / Zoom">
		</div>
		<div>
			<label for="fresh_new_city"><strong><?php esc_html_e( 'Kota', 'fresh-core' ); ?></strong></label><br>
			<input type="text" id="fresh_new_city" name="fresh_new_schedule[city]" list="fresh-location-list" class="widefat" placeholder="Mis. Yogyakarta">
			<datalist id="fresh-location-list">
				<?php if ( ! is_wp_error( $locations ) ) : ?>
					<?php foreach ( $locations as $loc ) : ?>
						<option value="<?php echo esc_attr( $loc->name ); ?>"></option>
					<?php endforeach; ?>
				<?php endif; ?>
			</datalist>
		</div>
	</div>
	<?php
}

/**
 * Sanitize newline-delimited list into an array of non-empty strings.
 *
 * @param string $raw Raw textarea input.
 * @return string[]
 */
function fresh_core_sanitize_lines( string $raw ): array {
	$lines = preg_split( '/\r\n|\r|\n/', $raw );
	if ( ! is_array( $lines ) ) {
		return array();
	}

	$clean = array();
	foreach ( $lines as $line ) {
		$trimmed = sanitize_text_field( trim( $line ) );
		if ( '' !== $trimmed ) {
			$clean[] = $trimmed;
		}
	}

	return $clean;
}

/**
 * Save training meta and inline schedule additions/deletions.
 *
 * @param int $post_id Post ID.
 */
function fresh_core_save_training_meta( int $post_id ): void {
	if ( ! isset( $_POST['fresh_training_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fresh_training_meta_nonce'] ) ), 'fresh_save_training_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$cert_note = isset( $_POST['fresh_certification_note'] )
		? sanitize_text_field( wp_unslash( $_POST['fresh_certification_note'] ) )
		: '';
	update_post_meta( $post_id, '_fresh_certification_note', $cert_note );

	$curriculum_clean = array();
	if ( isset( $_POST['fresh_curriculum'] ) && is_array( $_POST['fresh_curriculum'] ) ) {
		$raw_groups = wp_unslash( $_POST['fresh_curriculum'] );
		foreach ( $raw_groups as $group ) {
			if ( ! is_array( $group ) ) {
				continue;
			}
			$title = sanitize_text_field( (string) ( $group['title'] ?? '' ) );
			$items = fresh_core_sanitize_lines( (string) ( $group['items'] ?? '' ) );
			if ( '' !== $title || ! empty( $items ) ) {
				$curriculum_clean[] = array(
					'title' => $title,
					'items' => $items,
				);
			}
		}
	}
	update_post_meta( $post_id, '_fresh_curriculum', $curriculum_clean );

	$reqs = isset( $_POST['fresh_requirements'] )
		? fresh_core_sanitize_lines( (string) wp_unslash( $_POST['fresh_requirements'] ) )
		: array();
	update_post_meta( $post_id, '_fresh_requirements', $reqs );

	$facilities = isset( $_POST['fresh_facilities'] )
		? fresh_core_sanitize_lines( (string) wp_unslash( $_POST['fresh_facilities'] ) )
		: array();
	update_post_meta( $post_id, '_fresh_facilities', $facilities );

	$methods = isset( $_POST['fresh_training_methods'] )
		? fresh_core_sanitize_lines( (string) wp_unslash( $_POST['fresh_training_methods'] ) )
		: array();
	update_post_meta( $post_id, '_fresh_training_methods', $methods );

	// Delete checked schedules.
	if ( isset( $_POST['fresh_delete_schedules'] ) && is_array( $_POST['fresh_delete_schedules'] ) ) {
		foreach ( wp_unslash( $_POST['fresh_delete_schedules'] ) as $sid ) {
			fresh_core_delete_schedule( absint( $sid ) );
		}
	}

	// Insert new schedule if provided.
	if ( isset( $_POST['fresh_new_schedule'] ) && is_array( $_POST['fresh_new_schedule'] ) ) {
		$new_sched = wp_unslash( $_POST['fresh_new_schedule'] );
		$start     = sanitize_text_field( (string) ( $new_sched['start_date'] ?? '' ) );
		$end       = sanitize_text_field( (string) ( $new_sched['end_date'] ?? '' ) );
		$city      = sanitize_text_field( (string) ( $new_sched['city'] ?? '' ) );
		$venue     = sanitize_text_field( (string) ( $new_sched['venue'] ?? '' ) );

		if ( '' !== $start && '' !== $end && '' !== $city ) {
			$result = fresh_core_insert_schedule(
				array(
					'training_id' => $post_id,
					'start_date'  => $start,
					'end_date'    => $end,
					'venue'       => $venue,
					'city'        => $city,
				)
			);
			if ( is_wp_error( $result ) ) {
				set_transient( 'fresh_schedule_error_' . get_current_user_id(), $result->get_error_message(), 60 );
			}
		}
	}
}
add_action( 'save_post_training', 'fresh_core_save_training_meta' );

/**
 * Show admin notice if schedule validation failed on save.
 */
function fresh_core_schedule_admin_notice(): void {
	$key = 'fresh_schedule_error_' . get_current_user_id();
	$msg = get_transient( $key );
	if ( $msg ) {
		delete_transient( $key );
		printf(
			'<div class="notice notice-error is-dismissible"><p>%s</p></div>',
			esc_html( $msg )
		);
	}
}
add_action( 'admin_notices', 'fresh_core_schedule_admin_notice' );
