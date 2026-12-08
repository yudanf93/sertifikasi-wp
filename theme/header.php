<?php
/**
 * Theme header template.
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_archive_hero = is_post_type_archive( 'training' );
$nav_items       = fresh_get_primary_nav_items();
$reg_url         = fresh_get_registration_url();
$archive_url     = fresh_get_archive_url();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-fresh-canvas text-fresh-ink antialiased' ); ?>>
<?php wp_body_open(); ?>

<header
	x-data="{ mobileOpen: false, searchOpen: false }"
	class="<?php echo $is_archive_hero ? 'absolute inset-x-0 top-0 z-40 text-white' : 'relative z-40 bg-fresh-canvas text-slate-800 border-b border-slate-200/70'; ?>"
>
	<div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2 shrink-0" aria-label="Fresh Consultant Beranda">
			<img
				src="<?php echo esc_url( FRESH_THEME_URI . '/assets/images/' . ( $is_archive_hero ? 'logo-white.svg' : 'logo-dark.svg' ) ); ?>"
				alt="Fresh Consultant"
				class="h-10 w-auto"
				width="160"
				height="40"
			>
		</a>

		<!-- Desktop Navigation -->
		<nav class="hidden lg:flex items-center gap-7 text-sm font-medium" aria-label="Navigasi Utama">
			<?php foreach ( $nav_items as $item ) : ?>
				<a
					href="<?php echo esc_url( $item['url'] ); ?>"
					class="inline-flex items-center gap-1 transition-colors <?php echo $is_archive_hero ? 'text-white/90 hover:text-white' : 'text-slate-700 hover:text-fresh-blue'; ?>"
				>
					<span><?php echo esc_html( $item['label'] ); ?></span>
					<?php if ( ! empty( $item['has_children'] ) ) : ?>
						<i data-lucide="chevron-down" class="h-3.5 w-3.5" aria-hidden="true"></i>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<!-- Desktop Actions -->
		<div class="hidden lg:flex items-center gap-3">
			<button
				type="button"
				@click="searchOpen = !searchOpen"
				:aria-expanded="searchOpen.toString()"
				aria-label="Cari pelatihan"
				class="flex h-10 w-10 items-center justify-center rounded-full border transition-colors <?php echo $is_archive_hero ? 'border-white/25 bg-white/10 text-white hover:bg-white/20' : 'border-slate-200 bg-white text-slate-700 hover:border-fresh-blue hover:text-fresh-blue'; ?>"
			>
				<i data-lucide="search" class="h-4 w-4" aria-hidden="true"></i>
			</button>

			<a
				href="<?php echo esc_url( $reg_url ); ?>"
				class="inline-flex items-center justify-center rounded-full bg-fresh-blue px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-fresh-blue-dark"
			>
				<?php esc_html_e( 'Hubungi Kami', 'fresh' ); ?>
			</a>
		</div>

		<!-- Mobile Menu Button -->
		<div class="flex items-center gap-2 lg:hidden">
			<button
				type="button"
				@click="searchOpen = !searchOpen"
				aria-label="Cari pelatihan"
				class="flex h-10 w-10 items-center justify-center rounded-full border <?php echo $is_archive_hero ? 'border-white/25 bg-white/10 text-white' : 'border-slate-200 bg-white text-slate-700'; ?>"
			>
				<i data-lucide="search" class="h-4 w-4" aria-hidden="true"></i>
			</button>
			<button
				type="button"
				@click="mobileOpen = !mobileOpen"
				:aria-expanded="mobileOpen.toString()"
				aria-label="Buka menu navigasi"
				class="flex h-10 w-10 items-center justify-center rounded-full border <?php echo $is_archive_hero ? 'border-white/25 bg-white/10 text-white' : 'border-slate-200 bg-white text-slate-700'; ?>"
			>
				<i data-lucide="menu" x-show="!mobileOpen" class="h-5 w-5" aria-hidden="true"></i>
				<i data-lucide="x" x-show="mobileOpen" x-cloak class="h-5 w-5" aria-hidden="true"></i>
			</button>
		</div>
	</div>

	<!-- Quick Search Drawer -->
	<div
		x-show="searchOpen"
		x-cloak
		@click.outside="searchOpen = false"
		class="border-t border-slate-200/20 bg-white px-4 py-3 text-slate-800 shadow-md"
	>
		<form action="<?php echo esc_url( $archive_url ); ?>" method="get" class="mx-auto flex max-w-3xl items-center gap-2">
			<input
				type="search"
				name="q"
				placeholder="Cari pelatihan atau kompetensi..."
				class="w-full rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-sm text-slate-800 focus:border-fresh-blue focus:outline-none"
			>
			<button type="submit" class="shrink-0 rounded-full bg-fresh-blue px-5 py-2 text-sm font-semibold text-white hover:bg-fresh-blue-dark">
				Cari
			</button>
		</form>
	</div>

	<!-- Mobile Navigation Drawer -->
	<div
		x-show="mobileOpen"
		x-cloak
		class="lg:hidden bg-white text-slate-800 border-t border-slate-200 shadow-lg"
	>
		<nav class="mx-auto max-w-7xl space-y-1 px-4 py-4" aria-label="Navigasi Mobile">
			<?php foreach ( $nav_items as $item ) : ?>
				<a
					href="<?php echo esc_url( $item['url'] ); ?>"
					@click="mobileOpen = false"
					class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-fresh-blue"
				>
					<?php echo esc_html( $item['label'] ); ?>
				</a>
			<?php endforeach; ?>
			<div class="pt-2">
				<a
					href="<?php echo esc_url( $reg_url ); ?>"
					class="block w-full rounded-full bg-fresh-blue px-5 py-2.5 text-center text-sm font-semibold text-white hover:bg-fresh-blue-dark"
				>
					<?php esc_html_e( 'Hubungi Kami', 'fresh' ); ?>
				</a>
			</div>
		</nav>
	</div>
</header>
