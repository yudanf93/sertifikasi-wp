<?php
/**
 * Fallback index template.
 *
 * @package Fresh
 */

get_header();
?>
<main class="mx-auto max-w-5xl px-4 py-16">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article class="rounded-2xl bg-white p-8 shadow-sm">
				<h1 class="text-2xl font-bold text-fresh-navy"><?php the_title(); ?></h1>
				<div class="mt-4 text-fresh-ink"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<p class="text-fresh-muted"><?php esc_html_e( 'Konten tidak ditemukan.', 'fresh' ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();
