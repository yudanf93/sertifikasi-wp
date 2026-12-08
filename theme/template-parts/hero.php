<?php
/**
 * Archive hero banner template part.
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="relative overflow-hidden bg-fresh-navy pt-32 pb-20 sm:pt-40 sm:pb-24 lg:min-h-[420px] flex items-end">
	<img
		src="<?php echo esc_url( FRESH_THEME_URI . '/assets/images/hero-bg.svg' ); ?>"
		alt=""
		aria-hidden="true"
		class="absolute inset-0 h-full w-full object-cover"
	>
	<div class="absolute inset-0 bg-gradient-to-r from-[#08162C]/90 via-[#0C2142]/75 to-[#0A1D37]/60"></div>

	<div class="relative z-10 mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8">
		<p class="text-sm font-medium text-slate-200 mb-3">
			<?php esc_html_e( 'Program Pelatihan', 'fresh' ); ?>
		</p>
		<h1
			data-word-reveal
			data-hero-reveal
			class="max-w-2xl border-l-4 border-fresh-blue pl-4 text-2xl sm:text-3xl lg:text-4xl font-bold leading-tight text-white"
		>
			<?php esc_html_e( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh' ); ?>
		</h1>
	</div>
</section>
