<?php
/**
 * Catalog search and filter bar component.
 *
 * Expected $args:
 * - q, kategori, metode, sertifikasi, lokasi, urutkan (strings)
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$q           = (string) ( $args['q'] ?? '' );
$kategori    = (string) ( $args['kategori'] ?? '' );
$metode      = (string) ( $args['metode'] ?? '' );
$sertifikasi = (string) ( $args['sertifikasi'] ?? '' );
$lokasi      = (string) ( $args['lokasi'] ?? '' );
$urutkan     = (string) ( $args['urutkan'] ?? 'terbaru' );

$categories     = get_terms( array( 'taxonomy' => 'training_category', 'hide_empty' => false ) );
$deliveries     = get_terms( array( 'taxonomy' => 'training_delivery', 'hide_empty' => false ) );
$certifications = get_terms( array( 'taxonomy' => 'training_certification', 'hide_empty' => false ) );
$locations      = get_terms( array( 'taxonomy' => 'training_location', 'hide_empty' => false ) );

$sort_options = array(
	'terbaru'    => __( 'Terbaru', 'fresh' ),
	'terlama'    => __( 'Terlama', 'fresh' ),
	'judul_asc'  => __( 'Judul A - Z', 'fresh' ),
	'judul_desc' => __( 'Judul Z - A', 'fresh' ),
);

$has_active_filters = ( '' !== $q || '' !== $kategori || '' !== $metode || '' !== $sertifikasi || '' !== $lokasi || 'terbaru' !== $urutkan );

$find_term_name = static function ( $terms, string $slug, string $fallback ): string {
	if ( '' === $slug || is_wp_error( $terms ) || ! is_array( $terms ) ) {
		return $fallback;
	}
	foreach ( $terms as $term ) {
		if ( $term->slug === $slug ) {
			return $term->name;
		}
	}
	return $fallback;
};
?>
<section id="catalog-search" class="mx-auto max-w-[1200px] px-4 pt-10 pb-4 sm:px-6 lg:px-8">
	<form
		x-ref="filterForm"
		x-data="catalogFilters({
			kategori: '<?php echo esc_js( $kategori ); ?>',
			metode: '<?php echo esc_js( $metode ); ?>',
			sertifikasi: '<?php echo esc_js( $sertifikasi ); ?>',
			lokasi: '<?php echo esc_js( $lokasi ); ?>',
			urutkan: '<?php echo esc_js( $urutkan ); ?>'
		})"
		@click.outside="closeDropdowns()"
		@keydown.escape.window="closeDropdowns()"
		method="get"
		action="<?php echo esc_url( fresh_get_archive_url() ); ?>"
		class="space-y-4"
	>
		<!-- Hidden inputs synced with Alpine dropdowns -->
		<input type="hidden" name="kategori" :value="selected.kategori">
		<input type="hidden" name="metode" :value="selected.metode">
		<input type="hidden" name="sertifikasi" :value="selected.sertifikasi">
		<input type="hidden" name="lokasi" :value="selected.lokasi">
		<input type="hidden" name="urutkan" :value="selected.urutkan">

		<!-- Search bar -->
		<div class="flex flex-col gap-3 sm:flex-row sm:items-center">
			<div class="relative flex-1">
				<span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-slate-400">
					<i data-lucide="search" class="h-4 w-4" aria-hidden="true"></i>
				</span>
				<label for="fresh-catalog-q" class="sr-only"><?php esc_html_e( 'Cari pelatihan atau kompetensi', 'fresh' ); ?></label>
				<input
					id="fresh-catalog-q"
					type="search"
					name="q"
					value="<?php echo esc_attr( $q ); ?>"
					placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh' ); ?>"
					class="h-11 w-full rounded-full border border-slate-200 bg-white pl-11 pr-5 text-sm text-[#0A1D37] placeholder:text-slate-400 shadow-xs focus:border-[#164A93] focus:outline-none focus:ring-2 focus:ring-[#164A93]/20 dark:border-slate-700 dark:bg-[#0F1E36] dark:text-white dark:placeholder:text-slate-400"
				>
			</div>
			<button
				type="submit"
				class="inline-flex h-11 shrink-0 items-center justify-center rounded-full bg-[#164A93] px-7 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-[#113A75] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#164A93] focus-visible:ring-offset-2 cursor-pointer"
			>
				<?php esc_html_e( 'Cari Pelatihan', 'fresh' ); ?>
			</button>
		</div>

		<!-- Filter dropdown pills -->
		<div class="flex flex-wrap items-center gap-2.5">
			<?php
			$dropdowns = array(
				array(
					'key'     => 'kategori',
					'label'   => $find_term_name( $categories, $kategori, __( 'Kategori', 'fresh' ) ),
					'all'     => __( 'Semua Kategori', 'fresh' ),
					'active'  => '' !== $kategori,
					'options' => is_array( $categories ) ? array_map( fn( $t ) => array( 'value' => $t->slug, 'label' => $t->name ), $categories ) : array(),
				),
				array(
					'key'     => 'metode',
					'label'   => $find_term_name( $deliveries, $metode, __( 'Metode', 'fresh' ) ),
					'all'     => __( 'Semua Metode', 'fresh' ),
					'active'  => '' !== $metode,
					'options' => is_array( $deliveries ) ? array_map( fn( $t ) => array( 'value' => $t->slug, 'label' => $t->name ), $deliveries ) : array(),
				),
				array(
					'key'     => 'sertifikasi',
					'label'   => $find_term_name( $certifications, $sertifikasi, __( 'Sertifikasi', 'fresh' ) ),
					'all'     => __( 'Semua Jenis', 'fresh' ),
					'active'  => '' !== $sertifikasi,
					'options' => is_array( $certifications ) ? array_map( fn( $t ) => array( 'value' => $t->slug, 'label' => $t->name ), $certifications ) : array(),
				),
				array(
					'key'     => 'lokasi',
					'label'   => $find_term_name( $locations, $lokasi, __( 'Lokasi', 'fresh' ) ),
					'all'     => __( 'Semua Lokasi', 'fresh' ),
					'active'  => '' !== $lokasi,
					'options' => is_array( $locations ) ? array_map( fn( $t ) => array( 'value' => $t->slug, 'label' => $t->name ), $locations ) : array(),
				),
			);

			foreach ( $dropdowns as $dd ) :
				$key = $dd['key'];
				?>
				<div class="relative">
					<button
						type="button"
						@click="toggleDropdown('<?php echo esc_attr( $key ); ?>')"
						:aria-expanded="(openDropdown === '<?php echo esc_attr( $key ); ?>').toString()"
						class="inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer <?php echo $dd['active'] ? 'border-[#164A93] bg-[#164A93]/10 text-[#164A93] dark:border-blue-500 dark:bg-blue-500/20 dark:text-blue-300' : 'border-slate-300 bg-transparent text-[#0A1D37] hover:border-slate-400 dark:border-slate-700 dark:text-slate-200 dark:hover:border-slate-500'; ?>"
					>
						<span><?php echo esc_html( $dd['label'] ); ?></span>
						<i data-lucide="chevron-down" class="h-3.5 w-3.5 text-slate-500 dark:text-slate-400" aria-hidden="true"></i>
					</button>

					<div
						x-show="openDropdown === '<?php echo esc_attr( $key ); ?>'"
						x-cloak
						x-transition
						class="absolute left-0 z-30 mt-1.5 min-w-[190px] rounded-xl border border-slate-200 bg-white py-1.5 shadow-lg dark:border-slate-700 dark:bg-[#0F1E36]"
						role="menu"
					>
						<button
							type="button"
							@click="selectOption('<?php echo esc_attr( $key ); ?>', '')"
							class="flex w-full items-center justify-between px-4 py-2 text-left text-xs hover:bg-slate-50 dark:hover:bg-slate-800 <?php echo ! $dd['active'] ? 'font-semibold text-[#164A93] dark:text-blue-400' : 'text-slate-700 dark:text-slate-200'; ?>"
							role="menuitem"
						>
							<span><?php echo esc_html( $dd['all'] ); ?></span>
						</button>
						<?php foreach ( $dd['options'] as $opt ) : ?>
							<button
								type="button"
								@click="selectOption('<?php echo esc_attr( $key ); ?>', '<?php echo esc_js( $opt['value'] ); ?>')"
								class="flex w-full items-center justify-between px-4 py-2 text-left text-xs hover:bg-slate-50 dark:hover:bg-slate-800 <?php echo ( ${$key} === $opt['value'] ) ? 'font-semibold text-[#164A93] dark:text-blue-400' : 'text-slate-700 dark:text-slate-200'; ?>"
								role="menuitem"
							>
								<span><?php echo esc_html( $opt['label'] ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>

			<!-- Sort Dropdown -->
			<div class="relative">
				<button
					type="button"
					@click="toggleDropdown('urutkan')"
					:aria-expanded="(openDropdown === 'urutkan').toString()"
					class="inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-xs font-medium transition-colors cursor-pointer <?php echo 'terbaru' !== $urutkan ? 'border-[#164A93] bg-[#164A93]/10 text-[#164A93] dark:border-blue-500 dark:bg-blue-500/20 dark:text-blue-300' : 'border-slate-300 bg-transparent text-[#0A1D37] hover:border-slate-400 dark:border-slate-700 dark:text-slate-200 dark:hover:border-slate-500'; ?>"
				>
					<span><?php echo esc_html( 'terbaru' === $urutkan ? __( 'Urutkan', 'fresh' ) : ( $sort_options[ $urutkan ] ?? __( 'Urutkan', 'fresh' ) ) ); ?></span>
					<i data-lucide="chevron-down" class="h-3.5 w-3.5 text-slate-500 dark:text-slate-400" aria-hidden="true"></i>
				</button>

				<div
					x-show="openDropdown === 'urutkan'"
					x-cloak
					x-transition
					class="absolute left-0 z-30 mt-1.5 min-w-[170px] rounded-xl border border-slate-200 bg-white py-1.5 shadow-lg dark:border-slate-700 dark:bg-[#0F1E36]"
					role="menu"
				>
					<?php foreach ( $sort_options as $val => $label ) : ?>
						<button
							type="button"
							@click="selectOption('urutkan', '<?php echo esc_js( $val ); ?>')"
							class="flex w-full items-center justify-between px-4 py-2 text-left text-xs hover:bg-slate-50 dark:hover:bg-slate-800 <?php echo ( $urutkan === $val ) ? 'font-semibold text-[#164A93] dark:text-blue-400' : 'text-slate-700 dark:text-slate-200'; ?>"
							role="menuitem"
						>
							<span><?php echo esc_html( $label ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			</div>

			<?php if ( $has_active_filters ) : ?>
				<a
					href="<?php echo esc_url( fresh_get_archive_url() ); ?>"
					class="inline-flex items-center gap-1 rounded-full px-3 py-1.5 text-xs font-semibold text-[#164A93] hover:underline"
				>
					<i data-lucide="x" class="h-3.5 w-3.5" aria-hidden="true"></i>
					<span><?php esc_html_e( 'Reset Filter', 'fresh' ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</form>
</section>
