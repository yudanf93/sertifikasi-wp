<?php
/**
 * Training Catalog Archive Template (/pelatihan/).
 *
 * @package Fresh
 */

get_header();

$q           = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$kategori    = isset( $_GET['kategori'] ) ? sanitize_title( wp_unslash( $_GET['kategori'] ) ) : '';
$metode      = isset( $_GET['metode'] ) ? sanitize_title( wp_unslash( $_GET['metode'] ) ) : '';
$sertifikasi = isset( $_GET['sertifikasi'] ) ? sanitize_title( wp_unslash( $_GET['sertifikasi'] ) ) : '';
$lokasi      = isset( $_GET['lokasi'] ) ? sanitize_title( wp_unslash( $_GET['lokasi'] ) ) : '';
$urutkan     = isset( $_GET['urutkan'] ) ? sanitize_key( wp_unslash( $_GET['urutkan'] ) ) : 'terbaru';

$cert_page     = isset( $_GET['cert_page'] ) ? max( 1, absint( $_GET['cert_page'] ) ) : 1;
$non_cert_page = isset( $_GET['non_cert_page'] ) ? max( 1, absint( $_GET['non_cert_page'] ) ) : 1;

$sort_map = array(
	'terbaru'    => array( 'orderby' => 'date', 'order' => 'DESC' ),
	'terlama'    => array( 'orderby' => 'date', 'order' => 'ASC' ),
	'judul_asc'  => array( 'orderby' => 'title', 'order' => 'ASC' ),
	'judul_desc' => array( 'orderby' => 'title', 'order' => 'DESC' ),
);
$sort     = $sort_map[ $urutkan ] ?? $sort_map['terbaru'];

$base_tax_query = array();
if ( '' !== $kategori ) {
	$base_tax_query[] = array( 'taxonomy' => 'training_category', 'field' => 'slug', 'terms' => $kategori );
}
if ( '' !== $metode ) {
	$base_tax_query[] = array( 'taxonomy' => 'training_delivery', 'field' => 'slug', 'terms' => $metode );
}
if ( '' !== $lokasi ) {
	$base_tax_query[] = array( 'taxonomy' => 'training_location', 'field' => 'slug', 'terms' => $lokasi );
}

$show_cert     = ( '' === $sertifikasi || 'sertifikasi' === $sertifikasi );
$show_non_cert = ( '' === $sertifikasi || 'non-sertifikasi' === $sertifikasi );

$build_query = static function ( string $cert_slug, int $paged ) use ( $q, $base_tax_query, $sort ): WP_Query {
	$tax_query   = $base_tax_query;
	$tax_query[] = array(
		'taxonomy' => 'training_certification',
		'field'    => 'slug',
		'terms'    => $cert_slug,
	);
	if ( count( $tax_query ) > 1 ) {
		$tax_query['relation'] = 'AND';
	}

	$args = array(
		'post_type'      => 'training',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'paged'          => $paged,
		'orderby'        => $sort['orderby'],
		'order'          => $sort['order'],
		'tax_query'      => $tax_query,
	);

	if ( '' !== $q ) {
		$args['s'] = $q;
	}

	return new WP_Query( $args );
};

$cert_query     = $show_cert ? $build_query( 'sertifikasi', $cert_page ) : null;
$non_cert_query = $show_non_cert ? $build_query( 'non-sertifikasi', $non_cert_page ) : null;

// Batch-fetch upcoming schedules for all displayed trainings to prevent N+1 queries.
$all_ids = array();
if ( $cert_query && ! empty( $cert_query->posts ) ) {
	$all_ids = array_merge( $all_ids, wp_list_pluck( $cert_query->posts, 'ID' ) );
}
if ( $non_cert_query && ! empty( $non_cert_query->posts ) ) {
	$all_ids = array_merge( $all_ids, wp_list_pluck( $non_cert_query->posts, 'ID' ) );
}
$schedules_map = function_exists( 'fresh_core_get_upcoming_schedules_batch' )
	? fresh_core_get_upcoming_schedules_batch( $all_ids )
	: array();
?>

<main id="main-content">
	<?php get_template_part( 'template-parts/hero' ); ?>

	<?php
	get_template_part(
		'template-parts/training/filters',
		null,
		compact( 'q', 'kategori', 'metode', 'sertifikasi', 'lokasi', 'urutkan' )
	);
	?>

	<?php if ( $show_cert ) : ?>
		<section id="sertifikasi" class="mx-auto max-w-[1200px] px-4 pt-6 pb-14 sm:px-6 lg:px-8">
			<h2 data-word-reveal class="mb-6 text-2xl font-bold text-[#0A1D37] sm:text-3xl dark:text-white">
				<?php esc_html_e( 'Sertifikasi', 'fresh' ); ?>
			</h2>

			<?php if ( $cert_query && $cert_query->have_posts() ) : ?>
				<div data-card-grid class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
					<?php
					foreach ( $cert_query->posts as $training_post ) :
						get_template_part(
							'template-parts/training/card',
							null,
							array(
								'post_id'  => $training_post->ID,
								'schedule' => $schedules_map[ $training_post->ID ] ?? null,
							)
						);
					endforeach;
					?>
				</div>

				<?php
				get_template_part(
					'template-parts/pagination',
					null,
					array(
						'current_page'   => $cert_page,
						'total_pages'    => (int) $cert_query->max_num_pages,
						'page_param'     => 'cert_page',
						'section_anchor' => '#sertifikasi',
					)
				);
				?>
			<?php else : ?>
				<div class="rounded-2xl border border-slate-200 bg-white p-10 text-center dark:border-slate-800 dark:bg-[#0F1E36]">
					<p class="mb-2 text-base font-semibold text-[#0A1D37] dark:text-white">
						<?php esc_html_e( 'Program pelatihan sertifikasi tidak ditemukan.', 'fresh' ); ?>
					</p>
					<p class="mb-5 text-sm text-slate-500 dark:text-slate-400">
						<?php esc_html_e( 'Coba ubah kata kunci pencarian atau reset filter yang aktif.', 'fresh' ); ?>
					</p>
					<a href="<?php echo esc_url( fresh_get_archive_url() ); ?>" class="inline-flex items-center rounded-full bg-[#164A93] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#113A75]">
						<?php esc_html_e( 'Reset Filter', 'fresh' ); ?>
					</a>
				</div>
			<?php endif; ?>
		</section>
	<?php endif; ?>

	<?php if ( $show_non_cert ) : ?>
		<section id="non-sertifikasi" class="bg-[#DCE3EE] py-14 dark:bg-[#0B172B]">
			<div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
				<h2 data-word-reveal class="mb-6 text-2xl font-bold text-[#0A1D37] sm:text-3xl dark:text-white">
					<?php esc_html_e( 'Non Sertifikasi', 'fresh' ); ?>
				</h2>

				<?php if ( $non_cert_query && $non_cert_query->have_posts() ) : ?>
					<div data-card-grid class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
						<?php
						foreach ( $non_cert_query->posts as $training_post ) :
							get_template_part(
								'template-parts/training/card',
								null,
								array(
									'post_id'  => $training_post->ID,
									'schedule' => $schedules_map[ $training_post->ID ] ?? null,
								)
							);
						endforeach;
						?>
					</div>

					<?php
					get_template_part(
						'template-parts/pagination',
						null,
						array(
							'current_page'   => $non_cert_page,
							'total_pages'    => (int) $non_cert_query->max_num_pages,
							'page_param'     => 'non_cert_page',
							'section_anchor' => '#non-sertifikasi',
						)
					);
					?>
				<?php else : ?>
					<div class="rounded-2xl border border-slate-200 bg-white p-10 text-center dark:border-slate-800 dark:bg-[#0F1E36]">
						<p class="mb-2 text-base font-semibold text-[#0A1D37] dark:text-white">
							<?php esc_html_e( 'Program pelatihan non sertifikasi tidak ditemukan.', 'fresh' ); ?>
						</p>
						<p class="mb-5 text-sm text-slate-500 dark:text-slate-400">
							<?php esc_html_e( 'Coba ubah kata kunci pencarian atau reset filter yang aktif.', 'fresh' ); ?>
						</p>
						<a href="<?php echo esc_url( fresh_get_archive_url() ); ?>" class="inline-flex items-center rounded-full bg-[#164A93] px-5 py-2.5 text-xs font-semibold text-white hover:bg-[#113A75]">
							<?php esc_html_e( 'Reset Filter', 'fresh' ); ?>
						</a>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php
get_footer();
