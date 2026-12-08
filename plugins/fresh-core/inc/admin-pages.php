<?php
/**
 * Admin pages for managing Training Registrations and Schedules.
 *
 * @package FreshCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register admin submenus under Pelatihan.
 */
function fresh_core_register_admin_menus(): void {
	add_submenu_page(
		'edit.php?post_type=training',
		__( 'Pendaftaran Pelatihan', 'fresh-core' ),
		__( 'Pendaftaran', 'fresh-core' ),
		'manage_options',
		'fresh-registrations',
		'fresh_core_render_registrations_admin_page'
	);

	add_submenu_page(
		'edit.php?post_type=training',
		__( 'Semua Jadwal Pelatihan', 'fresh-core' ),
		__( 'Jadwal Pelatihan', 'fresh-core' ),
		'manage_options',
		'fresh-schedules',
		'fresh_core_render_schedules_admin_page'
	);
}
add_action( 'admin_menu', 'fresh_core_register_admin_menus' );

/**
 * Render Pendaftaran admin page with status filter and status update actions.
 */
function fresh_core_render_registrations_admin_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'fresh-core' ) );
	}

	global $wpdb;
	$tables = fresh_core_table_names();
	$table  = $tables['registrations'];

	// Handle status update.
	if ( isset( $_POST['fresh_update_status_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fresh_update_status_nonce'] ) ), 'fresh_update_registration_status' ) ) {
		$reg_id     = absint( $_POST['registration_id'] ?? 0 );
		$new_status = sanitize_key( (string) ( $_POST['new_status'] ?? '' ) );
		$allowed    = array( 'pending', 'processed', 'rejected' );

		if ( $reg_id > 0 && in_array( $new_status, $allowed, true ) ) {
			$wpdb->update(
				$table,
				array(
					'status'     => $new_status,
					'updated_at' => current_time( 'mysql' ),
				),
				array( 'id' => $reg_id ),
				array( '%s', '%s' ),
				array( '%d' )
			);
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Status pendaftaran diperbarui.', 'fresh-core' ) . '</p></div>';
		}
	}

	$status_filter = isset( $_GET['status'] ) ? sanitize_key( (string) wp_unslash( $_GET['status'] ) ) : 'all';
	$allowed_tabs  = array( 'all', 'pending', 'processed', 'rejected' );
	if ( ! in_array( $status_filter, $allowed_tabs, true ) ) {
		$status_filter = 'all';
	}

	$where = '1=1';
	$args  = array();
	if ( 'all' !== $status_filter ) {
		$where = 'status = %s';
		$args[] = $status_filter;
	}

	$sql = "SELECT * FROM {$table} WHERE {$where} ORDER BY created_at DESC, id DESC LIMIT 100";
	if ( ! empty( $args ) ) {
		$sql = $wpdb->prepare( $sql, ...$args );
	}
	$rows = $wpdb->get_results( $sql );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Daftar Pendaftaran Pelatihan', 'fresh-core' ); ?></h1>

		<ul class="subsubsub">
			<?php
			$labels = array(
				'all'       => __( 'Semua', 'fresh-core' ),
				'pending'   => __( 'Pending', 'fresh-core' ),
				'processed' => __( 'Processed', 'fresh-core' ),
				'rejected'  => __( 'Rejected', 'fresh-core' ),
			);
			$i = 0;
			foreach ( $labels as $key => $label ) :
				$url   = add_query_arg(
					array(
						'post_type' => 'training',
						'page'      => 'fresh-registrations',
						'status'    => $key,
					),
					admin_url( 'edit.php' )
				);
				$class = ( $status_filter === $key ) ? 'current' : '';
				?>
				<li>
					<a href="<?php echo esc_url( $url ); ?>" class="<?php echo esc_attr( $class ); ?>"><?php echo esc_html( $label ); ?></a>
					<?php echo ( ++$i < count( $labels ) ) ? ' | ' : ''; ?>
				</li>
			<?php endforeach; ?>
		</ul>

		<table class="widefat striped" style="margin-top:12px;">
			<thead>
				<tr>
					<th>ID</th>
					<th><?php esc_html_e( 'Pelatihan', 'fresh-core' ); ?></th>
					<th><?php esc_html_e( 'Peserta', 'fresh-core' ); ?></th>
					<th><?php esc_html_e( 'Perusahaan', 'fresh-core' ); ?></th>
					<th><?php esc_html_e( 'Nama & Kontak', 'fresh-core' ); ?></th>
					<th><?php esc_html_e( 'Pesan', 'fresh-core' ); ?></th>
					<th><?php esc_html_e( 'Status', 'fresh-core' ); ?></th>
					<th><?php esc_html_e( 'Tanggal', 'fresh-core' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $rows ) ) : ?>
					<tr><td colspan="8"><?php esc_html_e( 'Belum ada data pendaftaran.', 'fresh-core' ); ?></td></tr>
				<?php else : ?>
					<?php foreach ( $rows as $row ) : ?>
						<tr>
							<td>#<?php echo (int) $row->id; ?></td>
							<td>
								<strong><?php echo esc_html( $row->training_title ); ?></strong>
								<?php if ( $row->training_id ) : ?>
									<br><small>ID: <?php echo (int) $row->training_id; ?></small>
								<?php endif; ?>
							</td>
							<td><?php echo $row->participant_count ? (int) $row->participant_count . ' org' : '-'; ?></td>
							<td><?php echo esc_html( $row->company_name ); ?></td>
							<td>
								<strong><?php echo esc_html( $row->full_name ); ?></strong><br>
								<?php echo esc_html( $row->email ); ?><br>
								<?php echo esc_html( $row->phone ); ?>
							</td>
							<td><?php echo esc_html( $row->message ? $row->message : '-' ); ?></td>
							<td>
								<form method="post" style="display:flex;gap:4px;align-items:center;">
									<?php wp_nonce_field( 'fresh_update_registration_status', 'fresh_update_status_nonce' ); ?>
									<input type="hidden" name="registration_id" value="<?php echo (int) $row->id; ?>">
									<select name="new_status">
										<option value="pending" <?php selected( $row->status, 'pending' ); ?>>Pending</option>
										<option value="processed" <?php selected( $row->status, 'processed' ); ?>>Processed</option>
										<option value="rejected" <?php selected( $row->status, 'rejected' ); ?>>Rejected</option>
									</select>
									<button type="submit" class="button button-small"><?php esc_html_e( 'Simpan', 'fresh-core' ); ?></button>
								</form>
							</td>
							<td><?php echo esc_html( $row->created_at ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}

/**
 * Render global Schedules admin page.
 */
function fresh_core_render_schedules_admin_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'fresh-core' ) );
	}

	global $wpdb;
	$tables = fresh_core_table_names();

	if ( isset( $_POST['fresh_admin_schedule_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fresh_admin_schedule_nonce'] ) ), 'fresh_admin_schedule_action' ) ) {
		if ( isset( $_POST['delete_schedule_id'] ) ) {
			fresh_core_delete_schedule( absint( $_POST['delete_schedule_id'] ) );
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Jadwal dihapus.', 'fresh-core' ) . '</p></div>';
		} elseif ( isset( $_POST['training_id'], $_POST['start_date'], $_POST['end_date'], $_POST['city'] ) ) {
			$res = fresh_core_insert_schedule(
				array(
					'training_id' => absint( $_POST['training_id'] ),
					'start_date'  => sanitize_text_field( wp_unslash( $_POST['start_date'] ) ),
					'end_date'    => sanitize_text_field( wp_unslash( $_POST['end_date'] ) ),
					'venue'       => sanitize_text_field( wp_unslash( $_POST['venue'] ?? '' ) ),
					'city'        => sanitize_text_field( wp_unslash( $_POST['city'] ) ),
				)
			);
			if ( is_wp_error( $res ) ) {
				echo '<div class="notice notice-error is-dismissible"><p>' . esc_html( $res->get_error_message() ) . '</p></div>';
			} else {
				echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Jadwal berhasil ditambahkan.', 'fresh-core' ) . '</p></div>';
			}
		}
	}

	$trainings = get_posts(
		array(
			'post_type'      => 'training',
			'posts_per_page' => 100,
			'post_status'    => array( 'publish', 'draft' ),
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);

	$rows = $wpdb->get_results(
		"SELECT s.*, p.post_title
		 FROM {$tables['schedules']} s
		 LEFT JOIN {$wpdb->posts} p ON p.ID = s.training_id
		 ORDER BY s.start_date ASC, s.id DESC
		 LIMIT 200"
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Jadwal Pelatihan', 'fresh-core' ); ?></h1>

		<h2><?php esc_html_e( 'Tambah Jadwal Baru', 'fresh-core' ); ?></h2>
		<form method="post" style="background:#fff;padding:14px;border:1px solid #ccd0d4;margin-bottom:20px;display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;">
			<?php wp_nonce_field( 'fresh_admin_schedule_action', 'fresh_admin_schedule_nonce' ); ?>
			<div>
				<label><?php esc_html_e( 'Pelatihan', 'fresh-core' ); ?></label><br>
				<select name="training_id" required>
					<option value=""><?php esc_html_e( '-- Pilih Pelatihan --', 'fresh-core' ); ?></option>
					<?php foreach ( $trainings as $tr ) : ?>
						<option value="<?php echo (int) $tr->ID; ?>"><?php echo esc_html( $tr->post_title ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div>
				<label><?php esc_html_e( 'Tanggal Mulai', 'fresh-core' ); ?></label><br>
				<input type="date" name="start_date" required>
			</div>
			<div>
				<label><?php esc_html_e( 'Tanggal Selesai', 'fresh-core' ); ?></label><br>
				<input type="date" name="end_date" required>
			</div>
			<div>
				<label><?php esc_html_e( 'Tempat / Venue', 'fresh-core' ); ?></label><br>
				<input type="text" name="venue" placeholder="Opsional">
			</div>
			<div>
				<label><?php esc_html_e( 'Kota', 'fresh-core' ); ?></label><br>
				<input type="text" name="city" required placeholder="Yogyakarta">
			</div>
			<button type="submit" class="button button-primary"><?php esc_html_e( 'Tambah Jadwal', 'fresh-core' ); ?></button>
		</form>

		<table class="widefat striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Pelatihan', 'fresh-core' ); ?></th>
					<th><?php esc_html_e( 'Tanggal', 'fresh-core' ); ?></th>
					<th><?php esc_html_e( 'Tempat', 'fresh-core' ); ?></th>
					<th><?php esc_html_e( 'Kota', 'fresh-core' ); ?></th>
					<th><?php esc_html_e( 'Aksi', 'fresh-core' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $rows ) ) : ?>
					<tr><td colspan="5"><?php esc_html_e( 'Belum ada jadwal.', 'fresh-core' ); ?></td></tr>
				<?php else : ?>
					<?php foreach ( $rows as $row ) : ?>
						<tr>
							<td><?php echo esc_html( $row->post_title ? $row->post_title : 'Training #' . $row->training_id ); ?></td>
							<td><?php echo esc_html( fresh_core_format_date_range( $row->start_date, $row->end_date ) ); ?></td>
							<td><?php echo esc_html( $row->venue ? $row->venue : '-' ); ?></td>
							<td><?php echo esc_html( $row->city ); ?></td>
							<td>
								<form method="post" onsubmit="return confirm('Hapus jadwal ini?');">
									<?php wp_nonce_field( 'fresh_admin_schedule_action', 'fresh_admin_schedule_nonce' ); ?>
									<input type="hidden" name="delete_schedule_id" value="<?php echo (int) $row->id; ?>">
									<button type="submit" class="button button-small"><?php esc_html_e( 'Hapus', 'fresh-core' ); ?></button>
								</form>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}
