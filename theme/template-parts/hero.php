<?php
/**
 * Hero section for Training Archive page.
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="relative overflow-hidden bg-[#0A1D37] pt-28 pb-16 sm:pt-36 sm:pb-24">
	<img
		src="<?php echo esc_url( FRESH_THEME_URI . '/assets/images/hero-bg.svg' ); ?>"
		alt=""
		aria-hidden="true"
		class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-55"
	>
	<div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-[#0A1D37]/90 via-[#0A1D37]/75 to-[#0A1D37]/60"></div>

	<div class="relative z-10 mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
		<div class="max-w-2xl">
			<p class="mb-3 text-sm font-medium tracking-wide text-slate-200">
				<?php esc_html_e( 'Program Pelatihan', 'fresh' ); ?>
			</p>
			<div class="flex items-stretch gap-4">
				<span class="mt-1.5 mb-1.5 w-1 shrink-0 rounded-full bg-[#2563EB]" aria-hidden="true"></span>
				<h1
					data-word-reveal
					data-hero-reveal
					class="text-2xl font-bold leading-snug text-white sm:text-4xl sm:leading-tight"
				>
					<?php esc_html_e( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh' ); ?>
				</h1>
			</div>
		</div>
	</div>
</section>
