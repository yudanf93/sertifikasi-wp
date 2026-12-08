<?php

/**
 * Hero section for Training Archive page.
 *
 * @package Fresh
 */

if (! defined('ABSPATH')) {
	exit;
}
?>
<section class="relative flex min-h-[420px] items-center overflow-hidden bg-[#0A1D37] pt-24 pb-12 sm:min-h-[480px] sm:pt-28 sm:pb-14 lg:min-h-[520px]">
	<img
		src="<?php echo esc_url(FRESH_THEME_URI . '/assets/images/bg-objek.jpg'); ?>"
		alt=""
		aria-hidden="true"
		class="pointer-events-none absolute inset-0 h-full w-full object-cover object-top">
	<div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0A1D37]/75 via-[#0A1D37]/25 to-[#0A1D37]/45"></div>
	<div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-[#0A1D37]/65 via-[#0A1D37]/25 to-transparent"></div>

	<div class="relative z-10 mx-auto w-full max-w-[1200px] px-4 sm:px-6 lg:px-8">
		<div class="max-w-[680px]">
			<p class="mb-2.5 text-sm font-medium tracking-wide text-white/90">
				<?php esc_html_e('Program Pelatihan', 'fresh'); ?>
			</p>
			<div class="flex items-stretch gap-4">
				<span class="my-1 w-1.5 shrink-0 rounded-sm bg-[#1D63D8]" aria-hidden="true"></span>
				<h1
					data-word-reveal
					data-hero-reveal
					class="text-2xl font-bold leading-[1.22] text-white sm:text-4xl lg:text-[38px]">
					<?php esc_html_e('Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh'); ?>
				</h1>
			</div>
		</div>
	</div>
</section>