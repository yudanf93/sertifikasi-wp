<?php
/**
 * Theme footer template.
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$archive_url = fresh_get_archive_url();
$reg_url     = fresh_get_registration_url();
?>
<footer class="bg-fresh-navy text-white pt-14 pb-8">
	<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
		<div class="grid grid-cols-1 gap-10 md:grid-cols-12 pb-12 border-b border-white/10">
			<!-- Company Info & Badges -->
			<div class="md:col-span-6 space-y-4">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block" aria-label="Fresh Consultant">
					<img
						src="<?php echo esc_url( FRESH_THEME_URI . '/assets/images/logo-white.svg' ); ?>"
						alt="Fresh Consultant"
						class="h-10 w-auto"
						width="160"
						height="40"
					>
				</a>
				<h2 class="text-sm font-bold tracking-wide uppercase text-white">PT FRESH GALANG MANDIRI</h2>
				<p class="max-w-md text-xs sm:text-sm leading-relaxed text-slate-300">
					No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162
				</p>

				<div class="flex flex-wrap items-center gap-6 pt-2">
					<div>
						<p class="text-[11px] font-medium text-slate-400 mb-2">Terdaftar di</p>
						<img
							src="<?php echo esc_url( FRESH_THEME_URI . '/assets/images/badge-alpk3.svg' ); ?>"
							alt="ALPK3 Indonesia"
							class="h-10 w-auto"
							width="118"
							height="40"
						>
					</div>
					<div>
						<p class="text-[11px] font-medium text-slate-400 mb-2">Tersertifikasi</p>
						<div class="flex items-center gap-2">
							<img
								src="<?php echo esc_url( FRESH_THEME_URI . '/assets/images/badge-iso-9001.svg' ); ?>"
								alt="ISO 9001:2015"
								class="h-10 w-10"
								width="40"
								height="40"
							>
							<img
								src="<?php echo esc_url( FRESH_THEME_URI . '/assets/images/badge-iso-45001.svg' ); ?>"
								alt="ISO 45001:2018"
								class="h-10 w-10"
								width="40"
								height="40"
							>
						</div>
					</div>
				</div>
			</div>

			<!-- Navigation -->
			<div class="md:col-span-3">
				<h3 class="text-sm font-semibold text-white mb-4">Navigasi</h3>
				<ul class="space-y-2.5 text-sm text-slate-300">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white transition-colors">Beranda</a></li>
					<li><a href="#tentang-kami" class="hover:text-white transition-colors">Tentang Kami</a></li>
					<li><a href="<?php echo esc_url( $archive_url ); ?>" class="hover:text-white transition-colors">Pelatihan</a></li>
					<li><a href="<?php echo esc_url( $reg_url ); ?>" class="hover:text-white transition-colors">Kontak &amp; Pendaftaran</a></li>
					<li><a href="#artikel" class="hover:text-white transition-colors">Artikel</a></li>
					<li><a href="#aktivitas" class="hover:text-white transition-colors">Aktivitas</a></li>
				</ul>
			</div>

			<!-- Contact -->
			<div class="md:col-span-3">
				<h3 class="text-sm font-semibold text-white mb-4">Butuh bantuan?</h3>
				<div class="space-y-4">
					<div class="flex items-start gap-3">
						<span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-fresh-blue text-white">
							<i data-lucide="phone" class="h-4 w-4" aria-hidden="true"></i>
						</span>
						<div>
							<p class="text-xs font-semibold text-white">Kontak</p>
							<a href="tel:02744221986" class="text-xs text-slate-300 hover:text-white">(0274) 422-1986</a>
						</div>
					</div>
					<div class="flex items-start gap-3">
						<span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-fresh-blue text-white">
							<i data-lucide="mail" class="h-4 w-4" aria-hidden="true"></i>
						</span>
						<div>
							<p class="text-xs font-semibold text-white">Email</p>
							<a href="mailto:fresh_consultant@yahoo.com" class="text-xs text-slate-300 hover:text-white">fresh_consultant@yahoo.com</a>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Copyright & Social Brand Icons -->
		<div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
			<p class="text-xs text-slate-400">
				Copyright <?php echo esc_html( wp_date( 'Y' ) ); ?>. PT FRESH GALANG MANDIRI
			</p>
			<div class="flex items-center gap-2.5">
				<a href="#linkedin" aria-label="LinkedIn Fresh Consultant" class="flex h-8 w-8 items-center justify-center rounded-full bg-fresh-blue text-white hover:bg-fresh-blue-light transition-colors">
					<svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
				</a>
				<a href="#instagram" aria-label="Instagram Fresh Consultant" class="flex h-8 w-8 items-center justify-center rounded-full bg-fresh-blue text-white hover:bg-fresh-blue-light transition-colors">
					<svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/></svg>
				</a>
				<a href="#facebook" aria-label="Facebook Fresh Consultant" class="flex h-8 w-8 items-center justify-center rounded-full bg-fresh-blue text-white hover:bg-fresh-blue-light transition-colors">
					<svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.04c-5.5 0-10 4.49-10 10.02 0 5 3.66 9.15 8.44 9.9v-7H7.9v-2.9h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.23.19 2.23.19v2.47h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.9h-2.33v7a10 10 0 0 0 8.44-9.9c0-5.53-4.5-10.02-10-10.02z"/></svg>
				</a>
				<a href="#youtube" aria-label="YouTube Fresh Consultant" class="flex h-8 w-8 items-center justify-center rounded-full bg-fresh-blue text-white hover:bg-fresh-blue-light transition-colors">
					<svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 15l5.19-3L10 9v6m11.56-7.83c.13.47.22 1.1.28 1.9.07.8.1 1.49.1 2.09L22 12c0 2.19-.16 3.8-.44 4.83-.25.9-.83 1.48-1.73 1.73-.47.13-1.33.22-2.65.28-1.3.07-2.49.1-3.59.1L12 19c-4.19 0-6.8-.16-7.83-.44-.9-.25-1.48-.83-1.73-1.73-.13-.47-.22-1.1-.28-1.9-.07-.8-.1-1.49-.1-2.09L2 12c0-2.19.16-3.8.44-4.83.25-.9.83-1.48 1.73-1.73.47-.13 1.33-.22 2.65-.28 1.3-.07 2.49-.1 3.59-.1L12 5c4.19 0 6.8.16 7.83.44.9.25 1.48.83 1.73 1.73z"/></svg>
				</a>
				<a href="#tiktok" aria-label="TikTok Fresh Consultant" class="flex h-8 w-8 items-center justify-center rounded-full bg-fresh-blue text-white hover:bg-fresh-blue-light transition-colors">
					<svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M16.6 5.82s.51.5 0 0A4.278 4.278 0 0 1 15.54 3h-3.09v12.4a2.592 2.592 0 0 1-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64 0 3.33 2.76 5.7 5.69 5.7 3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3s-1.88.09-3.24-1.48z"/></svg>
				</a>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
