<?php
/**
 * Shared site header.
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_hero_header = is_post_type_archive( 'training' ) || is_tax( array( 'training_category', 'training_delivery', 'training_certification', 'training_location' ) );
$nav_items      = fresh_get_primary_nav_items();
$archive_url    = fresh_get_archive_url();
$pendaftaran    = fresh_get_registration_url();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<script>
		(function () {
			try {
				var saved = localStorage.getItem('fresh-theme');
				var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
				if (saved === 'dark' || (!saved && prefersDark)) {
					document.documentElement.classList.add('dark');
				}
			} catch (e) {}
		})();
	</script>
	<?php wp_head(); ?>
</head>
<body
	<?php body_class( 'bg-[#F3F5F8] text-[#1E293B] antialiased dark:bg-[#071121] dark:text-slate-100' ); ?>
	x-data="{
		mobileMenuOpen: false,
		darkMode: document.documentElement.classList.contains('dark'),
		toggleTheme() {
			const html = document.documentElement;
			html.classList.add('theme-transitioning');
			this.darkMode = !this.darkMode;
			html.classList.toggle('dark', this.darkMode);
			try { localStorage.setItem('fresh-theme', this.darkMode ? 'dark' : 'light'); } catch (e) {}
			window.setTimeout(() => html.classList.remove('theme-transitioning'), 380);
		}
	}"
	@keydown.escape.window="mobileMenuOpen = false"
>
<?php wp_body_open(); ?>

<a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-[#164A93] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
	<?php esc_html_e( 'Lewati ke konten utama', 'fresh' ); ?>
</a>

<header class="<?php echo $is_hero_header ? 'absolute inset-x-0 top-0 z-40 text-white' : 'relative z-40 border-b border-slate-200/70 bg-[#F3F5F8] text-[#0A1D37] dark:border-slate-800 dark:bg-[#0B1528] dark:text-slate-100'; ?>">
	<div class="mx-auto flex h-20 max-w-[1200px] items-center justify-between px-4 sm:px-6 lg:px-8">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#164A93] rounded-md" aria-label="<?php esc_attr_e( 'Fresh Consultant Beranda', 'fresh' ); ?>">
			<?php if ( $is_hero_header ) : ?>
				<img
					src="<?php echo esc_url( FRESH_THEME_URI . '/assets/images/logo-white.svg' ); ?>"
					alt="Fresh Consultant"
					class="h-10 w-auto"
					width="150"
					height="40"
				>
			<?php else : ?>
				<img
					src="<?php echo esc_url( FRESH_THEME_URI . '/assets/images/logo-dark.svg' ); ?>"
					alt="Fresh Consultant"
					class="h-10 w-auto dark:hidden"
					width="150"
					height="40"
				>
				<img
					src="<?php echo esc_url( FRESH_THEME_URI . '/assets/images/logo-white.svg' ); ?>"
					alt="Fresh Consultant"
					class="hidden h-10 w-auto dark:block"
					width="150"
					height="40"
				>
			<?php endif; ?>
		</a>

		<nav class="hidden lg:flex items-center gap-7" aria-label="<?php esc_attr_e( 'Navigasi Utama', 'fresh' ); ?>">
			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'flex items-center gap-7 text-sm font-medium',
						'fallback_cb'    => false,
					)
				);
				?>
			<?php else : ?>
				<?php foreach ( $nav_items as $item ) : ?>
					<a
						href="<?php echo esc_url( $item['url'] ); ?>"
						class="inline-flex items-center gap-1 text-sm font-medium transition-colors <?php echo ! empty( $item['is_current'] ) ? ( $is_hero_header ? 'text-white font-semibold' : 'text-[#164A93] dark:text-blue-400 font-semibold' ) : ( $is_hero_header ? 'text-white/90 hover:text-white' : 'text-[#0A1D37]/80 hover:text-[#164A93] dark:text-slate-200 dark:hover:text-blue-400' ); ?>"
					>
						<span><?php echo esc_html( $item['label'] ); ?></span>
						<?php if ( ! empty( $item['has_children'] ) ) : ?>
							<i data-lucide="chevron-down" class="h-3.5 w-3.5" aria-hidden="true"></i>
						<?php endif; ?>
					</a>
				<?php endforeach; ?>
			<?php endif; ?>
		</nav>

		<div class="flex items-center gap-2.5 sm:gap-3">
			<button
				type="button"
				@click="toggleTheme()"
				:aria-pressed="darkMode.toString()"
				aria-label="<?php esc_attr_e( 'Ubah mode gelap atau terang', 'fresh' ); ?>"
				class="inline-flex h-10 w-10 items-center justify-center rounded-full border transition-colors cursor-pointer <?php echo $is_hero_header ? 'border-white/25 bg-white/10 text-white hover:bg-white/20' : 'border-slate-200 bg-white text-[#0A1D37] hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700'; ?>"
			>
				<i x-show="!darkMode" data-lucide="moon" class="h-4 w-4" aria-hidden="true"></i>
				<i x-show="darkMode" x-cloak data-lucide="sun" class="h-4 w-4 text-amber-400" aria-hidden="true"></i>
			</button>

			<a
				href="<?php echo esc_url( $is_hero_header ? '#catalog-search' : $archive_url ); ?>"
				class="inline-flex h-10 w-10 items-center justify-center rounded-full border transition-colors <?php echo $is_hero_header ? 'border-white/25 bg-white/10 text-white hover:bg-white/20' : 'border-slate-200 bg-white text-[#0A1D37] hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700'; ?>"
				aria-label="<?php esc_attr_e( 'Cari Pelatihan', 'fresh' ); ?>"
			>
				<i data-lucide="search" class="h-4 w-4" aria-hidden="true"></i>
			</a>

			<a
				href="<?php echo esc_url( $pendaftaran ); ?>"
				class="hidden sm:inline-flex items-center justify-center rounded-full bg-[#164A93] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-[#113A75] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#2563EB] focus-visible:ring-offset-2"
			>
				<?php esc_html_e( 'Hubungi Kami', 'fresh' ); ?>
			</a>

			<button
				type="button"
				@click="mobileMenuOpen = !mobileMenuOpen"
				:aria-expanded="mobileMenuOpen.toString()"
				aria-controls="mobile-nav-drawer"
				aria-label="<?php esc_attr_e( 'Buka atau tutup menu navigasi', 'fresh' ); ?>"
				class="inline-flex h-10 w-10 items-center justify-center rounded-full border lg:hidden <?php echo $is_hero_header ? 'border-white/25 bg-white/10 text-white' : 'border-slate-200 bg-white text-[#0A1D37] dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100'; ?>"
			>
				<i x-show="!mobileMenuOpen" data-lucide="menu" class="h-5 w-5" aria-hidden="true"></i>
				<i x-show="mobileMenuOpen" x-cloak data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
			</button>
		</div>
	</div>

	<!-- Mobile Navigation Drawer -->
	<div
		id="mobile-nav-drawer"
		x-show="mobileMenuOpen"
		x-cloak
		x-transition
		class="border-t border-slate-200 bg-white px-4 py-4 text-[#0A1D37] shadow-lg lg:hidden dark:border-slate-800 dark:bg-[#0F1E36] dark:text-slate-100"
	>
		<nav class="flex flex-col gap-2" aria-label="<?php esc_attr_e( 'Navigasi Mobile', 'fresh' ); ?>">
			<?php foreach ( $nav_items as $item ) : ?>
				<a
					href="<?php echo esc_url( $item['url'] ); ?>"
					@click="mobileMenuOpen = false"
					class="rounded-lg px-3 py-2 text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-800 <?php echo ! empty( $item['is_current'] ) ? 'bg-slate-100 text-[#164A93] font-semibold dark:bg-slate-800 dark:text-blue-400' : ''; ?>"
				>
					<?php echo esc_html( $item['label'] ); ?>
				</a>
			<?php endforeach; ?>
			<a
				href="<?php echo esc_url( $pendaftaran ); ?>"
				class="mt-2 inline-flex items-center justify-center rounded-full bg-[#164A93] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#113A75]"
			>
				<?php esc_html_e( 'Hubungi Kami', 'fresh' ); ?>
			</a>
		</nav>
	</div>
</header>
