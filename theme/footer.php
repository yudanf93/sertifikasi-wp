<?php

/**
 * Shared site footer.
 *
 * @package Fresh
 */

if (! defined('ABSPATH')) {
	exit;
}

$archive_url = fresh_get_archive_url();
$pendaftaran = fresh_get_registration_url();
?>
<footer class="bg-[#0A1D37] text-white dark:bg-[#050E1D]">
	<div class="mx-auto max-w-[1200px] px-4 pt-14 pb-8 sm:px-6 lg:px-8">
		<div class="grid grid-cols-1 gap-10 md:grid-cols-12">
			<!-- Company Info & Certifications -->
			<div class="md:col-span-6">
				<a href="<?php echo esc_url(home_url('/')); ?>" class="inline-block mb-5">
					<img
						src="<?php echo esc_url(FRESH_THEME_URI . '/assets/images/logo-white.svg'); ?>"
						alt="Fresh Consultant"
						class="h-10 w-auto"
						width="150"
						height="40">
				</a>
				<p class="text-sm font-bold tracking-wide text-white mb-2">PT FRESH GALANG MANDIRI</p>
				<p class="max-w-md text-xs leading-relaxed text-slate-300 mb-6">
					No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162
				</p>

				<div class="flex flex-wrap items-start gap-6">
					<div>
						<p class="text-[11px] font-medium text-slate-300 mb-2"><?php esc_html_e('Terdaftar di', 'fresh'); ?></p>
						<div class="inline-flex h-11 items-center justify-center rounded-full bg-white px-4 py-1.5">
							<img
								src="<?php echo esc_url(FRESH_THEME_URI . '/assets/images/badge-alpk3.png'); ?>"
								alt="ALPK3 Indonesia"
								class="h-7 w-auto object-contain"
								width="100"
								height="28">
						</div>
					</div>
					<div>
						<p class="text-[11px] font-medium text-slate-300 mb-2"><?php esc_html_e('Tersertifikasi', 'fresh'); ?></p>
						<div class="flex items-center gap-2.5">
							<div class="flex h-11 w-11 items-center justify-center rounded-full bg-white p-1.5">
								<img
									src="<?php echo esc_url(FRESH_THEME_URI . '/assets/images/badge-iso-9001.png'); ?>"
									alt="ISO 9001:2015"
									class="h-full w-full object-contain"
									width="32"
									height="32">
							</div>
							<div class="flex h-11 w-11 items-center justify-center rounded-full bg-white p-1.5">
								<img
									src="<?php echo esc_url(FRESH_THEME_URI . '/assets/images/badge-iso-45001.png'); ?>"
									alt="ISO 45001:2018"
									class="h-full w-full object-contain"
									width="32"
									height="32">
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Navigation Column -->
			<div class="md:col-span-3">
				<h2 class="text-sm font-semibold text-white mb-4"><?php esc_html_e('Navigasi', 'fresh'); ?></h2>
				<?php if (has_nav_menu('footer')) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'space-y-2.5 text-xs text-slate-300',
							'fallback_cb'    => false,
						)
					);
					?>
				<?php else : ?>
					<ul class="space-y-2.5 text-xs text-slate-300">
						<li><a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-white transition-colors"><?php esc_html_e('Beranda', 'fresh'); ?></a></li>
						<li><a href="<?php echo esc_url($archive_url); ?>" class="hover:text-white transition-colors"><?php esc_html_e('Program Pelatihan', 'fresh'); ?></a></li>
						<li><a href="<?php echo esc_url($pendaftaran); ?>" class="hover:text-white transition-colors"><?php esc_html_e('Kontak & Pendaftaran', 'fresh'); ?></a></li>
						<li><a href="#artikel" class="hover:text-white transition-colors"><?php esc_html_e('Artikel', 'fresh'); ?></a></li>
						<li><a href="#aktivitas" class="hover:text-white transition-colors"><?php esc_html_e('Aktivitas', 'fresh'); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<!-- Contact Column -->
			<div class="md:col-span-3">
				<h2 class="text-sm font-semibold text-white mb-4"><?php esc_html_e('Butuh bantuan?', 'fresh'); ?></h2>
				<div class="space-y-4">
					<a href="tel:02744221986" class="flex items-start gap-3 group">
						<span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#164A93] text-white">
							<i data-lucide="phone" class="h-4 w-4" aria-hidden="true"></i>
						</span>
						<span class="text-xs">
							<span class="block text-slate-400"><?php esc_html_e('Kontak', 'fresh'); ?></span>
							<span class="font-medium text-white group-hover:underline">(0274) 422-1986</span>
						</span>
					</a>

					<a href="mailto:fresh_consultant@yahoo.com" class="flex items-start gap-3 group">
						<span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#164A93] text-white">
							<i data-lucide="mail" class="h-4 w-4" aria-hidden="true"></i>
						</span>
						<span class="text-xs">
							<span class="block text-slate-400"><?php esc_html_e('Email', 'fresh'); ?></span>
							<span class="font-medium text-white group-hover:underline">fresh_consultant@yahoo.com</span>
						</span>
					</a>
				</div>
			</div>
		</div>

		<!-- Bottom Bar -->
		<div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-white/15 pt-6 sm:flex-row">
			<p class="text-[11px] text-slate-400">
				Copyright <?php echo esc_html(gmdate('Y')); ?>. PT FRESH GALANG MANDIRI
			</p>
			<div class="flex items-center gap-2.5">
				<a href="#linkedin" aria-label="LinkedIn" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#164A93] text-white transition-colors hover:bg-[#2563EB]">
					<svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
						<path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z" />
					</svg>
				</a>
				<a href="#instagram" aria-label="Instagram" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#164A93] text-white transition-colors hover:bg-[#2563EB]">
					<svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
						<path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z" />
					</svg>
				</a>
				<a href="#facebook" aria-label="Facebook" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#164A93] text-white transition-colors hover:bg-[#2563EB]">
					<svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
						<path d="M12 2.04c-5.5 0-10 4.49-10 10.02 0 5 3.66 9.15 8.44 9.9v-7H7.9v-2.9h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.23.19 2.23.19v2.47h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.9h-2.33v7a10 10 0 0 0 8.44-9.9c0-5.53-4.5-10.02-10-10.02z" />
					</svg>
				</a>
				<a href="#youtube" aria-label="YouTube" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#164A93] text-white transition-colors hover:bg-[#2563EB]">
					<svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
						<path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.3 31.3 0 0 0 0 12a31.3 31.3 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.3 31.3 0 0 0 24 12a31.3 31.3 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z" />
					</svg>
				</a>
				<a href="#tiktok" aria-label="TikTok" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#164A93] text-white transition-colors hover:bg-[#2563EB]">
					<svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
						<path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07z" />
					</svg>
				</a>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>

</html>