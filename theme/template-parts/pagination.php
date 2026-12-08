<?php
/**
 * Independent section pagination template part.
 *
 * Expects $args['current_page'], $args['total_pages'], $args['param_name'], $args['base_params'].
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_page = max( 1, (int) ( $args['current_page'] ?? 1 ) );
$total_pages  = max( 1, (int) ( $args['total_pages'] ?? 1 ) );
$param_name   = (string) ( $args['param_name'] ?? 'paged' );
$base_params  = is_array( $args['base_params'] ?? null ) ? $args['base_params'] : array();
$archive_url  = fresh_get_archive_url();

if ( $total_pages <= 1 ) {
	return;
}

$build_url = static function ( int $page ) use ( $archive_url, $base_params, $param_name ): string {
	$params               = $base_params;
	$params[ $param_name ] = $page;
	return add_query_arg( $params, $archive_url );
};
?>
<nav class="mt-10 flex items-center justify-center gap-2" aria-label="<?php echo esc_attr( 'Navigasi halaman ' . $param_name ); ?>">
	<?php if ( $current_page > 1 ) : ?>
		<a
			href="<?php echo esc_url( $build_url( $current_page - 1 ) ); ?>"
			aria-label="<?php esc_attr_e( 'Halaman sebelumnya', 'fresh' ); ?>"
			class="flex h-9 w-9 items-center justify-center rounded-full bg-fresh-blue text-white transition-colors hover:bg-fresh-blue-dark"
		>
			<i data-lucide="chevron-left" class="h-4 w-4" aria-hidden="true"></i>
		</a>
	<?php else : ?>
		<span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-200 text-slate-400 cursor-not-allowed" aria-disabled="true">
			<i data-lucide="chevron-left" class="h-4 w-4" aria-hidden="true"></i>
		</span>
	<?php endif; ?>

	<?php for ( $p = 1; $p <= $total_pages; $p++ ) : ?>
		<?php if ( $p === $current_page ) : ?>
			<span
				aria-current="page"
				class="flex h-9 w-9 items-center justify-center rounded-full bg-fresh-blue text-sm font-semibold text-white shadow-sm"
			>
				<?php echo (int) $p; ?>
			</span>
		<?php else : ?>
			<a
				href="<?php echo esc_url( $build_url( $p ) ); ?>"
				class="flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-sm font-medium text-slate-700 transition-colors hover:border-fresh-blue hover:text-fresh-blue"
			>
				<?php echo (int) $p; ?>
			</a>
		<?php endif; ?>
	<?php endfor; ?>

	<?php if ( $current_page < $total_pages ) : ?>
		<a
			href="<?php echo esc_url( $build_url( $current_page + 1 ) ); ?>"
			aria-label="<?php esc_attr_e( 'Halaman berikutnya', 'fresh' ); ?>"
			class="flex h-9 w-9 items-center justify-center rounded-full bg-fresh-blue text-white transition-colors hover:bg-fresh-blue-dark"
		>
			<i data-lucide="chevron-right" class="h-4 w-4" aria-hidden="true"></i>
		</a>
	<?php else : ?>
		<span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-200 text-slate-400 cursor-not-allowed" aria-disabled="true">
			<i data-lucide="chevron-right" class="h-4 w-4" aria-hidden="true"></i>
		</span>
	<?php endif; ?>
</nav>
