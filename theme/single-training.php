<?php
/**
 * Single Training Detail Template (/pelatihan/{slug}/).
 *
 * @package Fresh
 */

get_header();

while ( have_posts() ) :
	the_post();

	$training_id = get_the_ID();
	$meta        = function_exists( 'fresh_core_get_training_meta' )
		? fresh_core_get_training_meta( $training_id )
		: array(
			'certification_note' => '',
			'curriculum'         => array(),
			'requirements'       => array(),
			'facilities'         => array(),
			'training_methods'   => array(),
		);

	$schedules = function_exists( 'fresh_core_get_training_schedules' )
		? fresh_core_get_training_schedules( $training_id, false )
		: array();

	$upcoming_schedules = function_exists( 'fresh_core_get_training_schedules' )
		? fresh_core_get_training_schedules( $training_id, true )
		: array();

	$first_schedule = ! empty( $upcoming_schedules ) ? $upcoming_schedules[0] : ( ! empty( $schedules ) ? $schedules[0] : null );
	$date_strip     = $first_schedule && function_exists( 'fresh_core_format_date_range' )
		? fresh_core_format_date_range( $first_schedule->start_date, $first_schedule->end_date )
		: __( 'Jadwal TBA', 'fresh' );

	$deliveries = wp_get_post_terms( $training_id, 'training_delivery', array( 'fields' => 'names' ) );
	$locations  = wp_get_post_terms( $training_id, 'training_location', array( 'fields' => 'names' ) );
	$categories = wp_get_post_terms( $training_id, 'training_category', array( 'fields' => 'ids' ) );

	$delivery_strip = ! is_wp_error( $deliveries ) && ! empty( $deliveries ) ? $deliveries[0] : __( 'Offline', 'fresh' );
	if ( 'Offline' === $delivery_strip ) {
		$delivery_strip = __( 'Tatap Muka (Offline)', 'fresh' );
	}
	$location_strip = $first_schedule && ! empty( $first_schedule->city )
		? $first_schedule->city
		: ( ! is_wp_error( $locations ) && ! empty( $locations ) ? $locations[0] : __( 'Yogyakarta', 'fresh' ) );

	$thumb_url = get_the_post_thumbnail_url( $training_id, 'fresh-detail-hero' );
	if ( ! $thumb_url ) {
		$thumb_url = FRESH_THEME_URI . '/assets/images/training-placeholder.svg';
	}

	// Related trainings (same category, exclude current, up to 3).
	$related_args = array(
		'post_type'      => 'training',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'post__not_in'   => array( $training_id ),
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) {
		$related_args['tax_query'] = array(
			array(
				'taxonomy' => 'training_category',
				'field'    => 'term_id',
				'terms'    => $categories,
			),
		);
	}
	$related_query   = new WP_Query( $related_args );
	$related_ids     = ! empty( $related_query->posts ) ? wp_list_pluck( $related_query->posts, 'ID' ) : array();
	$related_scheds  = function_exists( 'fresh_core_get_upcoming_schedules_batch' )
		? fresh_core_get_upcoming_schedules_batch( $related_ids )
		: array();
	?>

	<main id="main-content">
		<!-- Hero Detail Header -->
		<section class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
			<div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
				<div class="lg:col-span-7">
					<h1 data-word-reveal data-hero-reveal class="mb-5 text-2xl font-bold leading-snug text-[#0A1D37] sm:text-4xl sm:leading-tight dark:text-white">
						<?php the_title(); ?>
					</h1>

					<?php if ( ! empty( $meta['certification_note'] ) ) : ?>
						<div class="mb-6 inline-flex items-center gap-2.5 rounded-lg bg-[#E2E8F0]/80 px-4 py-2.5 text-xs font-medium text-[#0A1D37] sm:text-sm dark:bg-slate-800/90 dark:text-slate-200">
							<i data-lucide="check-circle-2" class="h-4 w-4 shrink-0 text-[#164A93] dark:text-blue-400" aria-hidden="true"></i>
							<span><?php echo esc_html( $meta['certification_note'] ); ?></span>
						</div>
					<?php endif; ?>

					<div>
						<a
							href="#daftar-sidebar"
							class="inline-flex items-center justify-center rounded-full bg-[#164A93] px-6 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-[#113A75] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#164A93]"
						>
							<?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh' ); ?>
						</a>
					</div>
				</div>

				<div class="lg:col-span-5">
					<div class="overflow-hidden rounded-2xl bg-white shadow-sm dark:bg-[#0F1E36]">
						<img
							src="<?php echo esc_url( $thumb_url ); ?>"
							alt="<?php echo esc_attr( get_the_title() ); ?>"
							class="aspect-[4/3] w-full object-cover"
						>
					</div>
				</div>
			</div>
		</section>

		<!-- Quick Metadata Strip -->
		<section class="bg-[#DCE3EE]/70 py-5 dark:bg-[#0B172B]">
			<div class="mx-auto grid max-w-[1200px] grid-cols-1 divide-y divide-slate-300/70 px-4 sm:grid-cols-3 sm:divide-x sm:divide-y-0 sm:px-6 lg:px-8 dark:divide-slate-800">
				<div class="flex flex-col items-center justify-center py-2 text-center">
					<i data-lucide="calendar" class="mb-1.5 h-5 w-5 text-[#0A1D37] dark:text-blue-400" aria-hidden="true"></i>
					<span class="text-xs font-medium text-[#0A1D37] sm:text-sm dark:text-slate-100"><?php echo esc_html( $date_strip ); ?></span>
				</div>
				<div class="flex flex-col items-center justify-center py-2 text-center">
					<i data-lucide="monitor" class="mb-1.5 h-5 w-5 text-[#0A1D37] dark:text-blue-400" aria-hidden="true"></i>
					<span class="text-xs font-medium text-[#0A1D37] sm:text-sm dark:text-slate-100"><?php echo esc_html( $delivery_strip ); ?></span>
				</div>
				<div class="flex flex-col items-center justify-center py-2 text-center">
					<i data-lucide="map-pin" class="mb-1.5 h-5 w-5 text-[#0A1D37] dark:text-blue-400" aria-hidden="true"></i>
					<span class="text-xs font-medium text-[#0A1D37] sm:text-sm dark:text-slate-100"><?php echo esc_html( $location_strip ); ?></span>
				</div>
			</div>
		</section>

		<!-- Sticky Section Navigation -->
		<nav
			x-data="{ activeTab: 'overview' }"
			aria-label="<?php esc_attr_e( 'Navigasi Bagian Pelatihan', 'fresh' ); ?>"
			class="sticky top-0 z-30 border-b border-slate-200 bg-[#F3F5F8]/95 backdrop-blur dark:border-slate-800 dark:bg-[#071121]/95"
		>
			<div class="mx-auto flex max-w-[1200px] items-center gap-6 overflow-x-auto px-4 sm:px-6 lg:px-8">
				<?php
				$tabs = array(
					'overview'        => __( 'Overview', 'fresh' ),
					'kurikulum'       => __( 'Kurikulum', 'fresh' ),
					'persyaratan'     => __( 'Persyaratan', 'fresh' ),
					'fasilitas'       => __( 'Fasilitas', 'fresh' ),
					'training-method' => __( 'Training Method', 'fresh' ),
					'jadwal'          => __( 'Jadwal', 'fresh' ),
				);
				foreach ( $tabs as $tab_id => $tab_label ) :
					?>
					<a
						href="#<?php echo esc_attr( $tab_id ); ?>"
						@click="activeTab = '<?php echo esc_attr( $tab_id ); ?>'"
						:class="activeTab === '<?php echo esc_attr( $tab_id ); ?>' ? 'border-[#164A93] text-[#164A93] dark:border-blue-400 dark:text-blue-400 font-semibold' : 'border-transparent text-slate-600 hover:text-[#0A1D37] dark:text-slate-400 dark:hover:text-white'"
						class="shrink-0 border-b-2 py-3.5 text-xs transition-colors sm:text-sm"
					>
						<?php echo esc_html( $tab_label ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</nav>

		<!-- Main Content + Sidebar Form -->
		<section class="mx-auto max-w-[1200px] px-4 py-10 sm:px-6 lg:px-8">
			<div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
				<!-- Left Content -->
				<div class="space-y-10 lg:col-span-8">
					<!-- Overview -->
					<div id="overview" class="fresh-section-anchor">
						<h2 data-word-reveal class="mb-4 text-xl font-bold text-[#0A1D37] sm:text-2xl dark:text-white">
							<?php esc_html_e( 'Tentang Pelatihan', 'fresh' ); ?>
						</h2>
						<div class="prose prose-slate max-w-none text-sm leading-relaxed text-slate-700 dark:prose-invert dark:text-slate-300">
							<?php the_content(); ?>
						</div>
					</div>

					<!-- Kurikulum -->
					<div id="kurikulum" class="fresh-section-anchor">
						<h2 data-word-reveal class="mb-4 text-xl font-bold text-[#0A1D37] sm:text-2xl dark:text-white">
							<?php esc_html_e( 'Modul yang Dipelajari', 'fresh' ); ?>
						</h2>
						<?php
						get_template_part(
							'template-parts/training/curriculum',
							null,
							array( 'curriculum' => $meta['curriculum'] )
						);
						?>
					</div>

					<!-- Persyaratan -->
					<?php if ( ! empty( $meta['requirements'] ) ) : ?>
						<div id="persyaratan" class="fresh-section-anchor">
							<h2 data-word-reveal class="mb-4 text-xl font-bold text-[#0A1D37] sm:text-2xl dark:text-white">
								<?php esc_html_e( 'Persyaratan Peserta', 'fresh' ); ?>
							</h2>
							<ul class="divide-y divide-slate-200/70 overflow-hidden rounded-xl border border-slate-200/80 bg-[#E9EDF4]/55 dark:divide-slate-800 dark:border-slate-800 dark:bg-[#0F1E36]">
								<?php foreach ( $meta['requirements'] as $req ) : ?>
									<li class="flex items-start gap-3 px-5 py-3 text-xs text-slate-700 sm:text-sm dark:text-slate-300">
										<i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-slate-500 dark:text-blue-400" aria-hidden="true"></i>
										<span><?php echo esc_html( $req ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<!-- Fasilitas -->
					<?php if ( ! empty( $meta['facilities'] ) ) : ?>
						<div id="fasilitas" class="fresh-section-anchor">
							<h2 data-word-reveal class="mb-4 text-xl font-bold text-[#0A1D37] sm:text-2xl dark:text-white">
								<?php esc_html_e( 'Fasilitas', 'fresh' ); ?>
							</h2>
							<ul class="divide-y divide-slate-200/70 overflow-hidden rounded-xl border border-slate-200/80 bg-[#E9EDF4]/55 dark:divide-slate-800 dark:border-slate-800 dark:bg-[#0F1E36]">
								<?php foreach ( $meta['facilities'] as $fac ) : ?>
									<li class="flex items-start gap-3 px-5 py-3 text-xs text-slate-700 sm:text-sm dark:text-slate-300">
										<i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-slate-500 dark:text-blue-400" aria-hidden="true"></i>
										<span><?php echo esc_html( $fac ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<!-- Training Method -->
					<?php if ( ! empty( $meta['training_methods'] ) ) : ?>
						<div id="training-method" class="fresh-section-anchor">
							<h2 data-word-reveal class="mb-4 text-xl font-bold text-[#0A1D37] sm:text-2xl dark:text-white">
								<?php esc_html_e( 'Training Method', 'fresh' ); ?>
							</h2>
							<ul class="divide-y divide-slate-200/70 overflow-hidden rounded-xl border border-slate-200/80 bg-[#E9EDF4]/55 dark:divide-slate-800 dark:border-slate-800 dark:bg-[#0F1E36]">
								<?php foreach ( $meta['training_methods'] as $method ) : ?>
									<li class="flex items-start gap-3 px-5 py-3 text-xs text-slate-700 sm:text-sm dark:text-slate-300">
										<i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-slate-500 dark:text-blue-400" aria-hidden="true"></i>
										<span><?php echo esc_html( $method ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endif; ?>

					<!-- Jadwal -->
					<div id="jadwal" class="fresh-section-anchor">
						<h2 data-word-reveal class="mb-4 text-xl font-bold text-[#0A1D37] sm:text-2xl dark:text-white">
							<?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh' ); ?>
						</h2>
						<?php
						get_template_part(
							'template-parts/training/schedule',
							null,
							array( 'schedules' => $schedules )
						);
						?>
					</div>
				</div>

				<!-- Right Sticky Sidebar Form -->
				<aside class="lg:col-span-4">
					<div class="lg:sticky lg:top-20">
						<?php
						get_template_part(
							'template-parts/forms/registration',
							null,
							array(
								'training_id'    => $training_id,
								'training_title' => get_the_title(),
							)
						);
						?>
					</div>
				</aside>
			</div>
		</section>

		<!-- Related Trainings -->
		<?php if ( $related_query->have_posts() ) : ?>
			<section class="mx-auto max-w-[1200px] px-4 pt-4 pb-16 sm:px-6 lg:px-8">
				<h2 data-word-reveal class="mb-6 text-xl font-bold text-[#0A1D37] sm:text-2xl dark:text-white">
					<?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh' ); ?>
				</h2>
				<div data-card-grid class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
					<?php
					foreach ( $related_query->posts as $rel_post ) :
						get_template_part(
							'template-parts/training/card',
							null,
							array(
								'post_id'  => $rel_post->ID,
								'schedule' => $related_scheds[ $rel_post->ID ] ?? null,
							)
						);
					endforeach;
					?>
				</div>
			</section>
		<?php endif; ?>
	</main>

<?php
endwhile;

get_footer();
