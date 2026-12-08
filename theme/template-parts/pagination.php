<?php
/**
 * Reusable circular pagination component.
 *
 * Expected $args:
 * - current_page (int)
 * - total_pages (int)
 * - page_param (string) Query parameter name (e.g. 'cert_page' or 'non_cert_page')
 * - section_anchor (string) Optional fragment id (e.g. '#sertifikasi')
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_page   = max( 1, (int) ( $args['current_page'] ?? 1 ) );
$total_pages    = max( 1, (int) ( $args['total_pages'] ?? 1 ) );
$page_param     = sanitize_key( (string) ( $args['page_param'] ?? 'paged' ) );
$section_anchor = (string) ( $args['section_anchor'] ?? '' );

if ( $total_pages <= 1 ) {
	return;
}

$build_url = static function ( int $page ) use ( $page_param, $section_anchor ): string {
	$params = array();
	foreach ( $_GET as $k => $v ) {
		$clean_k = sanitize_key( (string) $k );
		if ( '' !== $clean_k && is_scalar( $v ) ) {
			$params[ $clean_k ] = sanitize_text_field( wp_unslash( (string) $v ) );
		}
	}
	$params[ $page_param ] = $page;
	return add_query_arg( $params, fresh_get_archive_url() ) . $section_anchor;
};
?>
<nav class="mt-10 flex items-center justify-center gap-2" aria-label="<?php esc_attr_e( 'Navigasi Halaman', 'fresh' ); ?>">
	<?php if ( $current_page > 1 ) : ?>
		<a
			href="<?php echo esc_url( $build_url( $current_page - 1 ) ); ?>"
			class="flex h-9 w-9 items-center justify-center rounded-full bg-[#164A93] text-white transition-colors hover:bg-[#113A75]"
			aria-label="<?php esc_attr_e( 'Halaman sebelumnya', 'fresh' ); ?>"
		>
			<i data-lucide="chevron-left" class="h-4 w-4" aria-hidden="true"></i>
		</a>
	<?php else : ?>
		<span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-200 text-slate-400 cursor-not-allowed dark:bg-slate-800 dark:text-slate-600" aria-disabled="true">
			<i data-lucide="chevron-left" class="h-4 w-4" aria-hidden="true"></i>
		</span>
	<?php endif; ?>

	<?php for ( $i = 1; $i <= $total_pages; $i++ ) : ?>
		<?php if ( $i === $current_page ) : ?>
			<span
				aria-current="page"
				class="flex h-9 w-9 items-center justify-center rounded-full bg-[#164A93] text-xs font-bold text-white shadow-sm"
			>
				<?php echo (int) $i; ?>
			</span>
		<?php else : ?>
			<a
				href="<?php echo esc_url( $build_url( $i ) ); ?>"
				class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-xs font-medium text-slate-600 transition-colors hover:border-[#164A93] hover:text-[#164A93] dark:border-slate-700 dark:bg-[#0F1E36] dark:text-slate-300 dark:hover:border-blue-400 dark:hover:text-blue-400"
			>
				<?php echo (int) $i; ?>
			</a>
		<?php endif; ?>
	<?php endfor; ?>

	<?php if ( $current_page < $total_pages ) : ?>
		<a
			href="<?php echo esc_url( $build_url( $current_page + 1 ) ); ?>"
			class="flex h-9 w-9 items-center justify-center rounded-full bg-[#164A93] text-white transition-colors hover:bg-[#113A75]"
			aria-label="<?php esc_attr_e( 'Halaman berikutnya', 'fresh' ); ?>"
		>
			<i data-lucide="chevron-right" class="h-4 w-4" aria-hidden="true"></i>
		</a>
	<?php else : ?>
		<span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-200 text-slate-400 cursor-not-allowed dark:bg-slate-800 dark:text-slate-600" aria-disabled="true">
			<i data-lucide="chevron-right" class="h-4 w-4" aria-hidden="true"></i>
		</span>
	<?php endif; ?>
</nav>
