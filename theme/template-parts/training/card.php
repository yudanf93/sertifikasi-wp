<?php
/**
 * Reusable Training Card template part.
 *
 * Expects $args['post_id'] and optional $args['schedule'] (object|null).
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id  = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
$schedule = $args['schedule'] ?? null;

$categories = get_the_terms( $post_id, 'training_category' );
$deliveries = get_the_terms( $post_id, 'training_delivery' );
$locations  = get_the_terms( $post_id, 'training_location' );

$category_name = ( ! is_wp_error( $categories ) && ! empty( $categories ) ) ? $categories[0]->name : __( 'Umum', 'fresh' );
$delivery_name = ( ! is_wp_error( $deliveries ) && ! empty( $deliveries ) ) ? $deliveries[0]->name : __( 'Offline', 'fresh' );
$location_name = $schedule && ! empty( $schedule->city )
	? $schedule->city
	: ( ( ! is_wp_error( $locations ) && ! empty( $locations ) ) ? $locations[0]->name : __( 'Yogyakarta', 'fresh' ) );

$date_label = $schedule
	? fresh_core_format_date_range( $schedule->start_date, $schedule->end_date )
	: __( 'Jadwal TBA', 'fresh' );

$thumb_url = get_the_post_thumbnail_url( $post_id, 'fresh-card-thumb' );
if ( ! $thumb_url ) {
	$thumb_url = FRESH_THEME_URI . '/assets/images/training-placeholder.svg';
}
?>
<div data-card-reveal>
	<a
		href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"
		data-card-hover
		class="group flex items-center gap-3.5 rounded-2xl border border-slate-100 bg-white p-3.5 shadow-[0_2px_12px_rgba(15,23,42,0.05)] transition-colors hover:border-blue-200 focus:outline-none focus:ring-2 focus:ring-fresh-blue"
	>
		<div class="relative h-24 w-24 sm:h-28 sm:w-28 shrink-0 overflow-hidden rounded-xl bg-slate-100">
			<img
				src="<?php echo esc_url( $thumb_url ); ?>"
				alt="<?php echo esc_attr( get_the_title( $post_id ) ); ?>"
				class="h-full w-full object-cover"
				loading="lazy"
			>
			<span class="absolute top-1.5 left-1.5 rounded-full bg-fresh-blue px-2.5 py-0.5 text-[11px] font-semibold text-white shadow-sm">
				<?php echo esc_html( $delivery_name ); ?>
			</span>
		</div>

		<div class="min-w-0 flex-1">
			<h3 class="text-sm sm:text-[15px] font-bold leading-snug text-slate-900 line-clamp-2 group-hover:text-fresh-blue transition-colors">
				<?php echo esc_html( get_the_title( $post_id ) ); ?>
			</h3>
			<p class="mt-1.5 truncate text-xs text-slate-500">
				<?php echo esc_html( $category_name . '  |  ' . $location_name ); ?>
			</p>
			<p class="mt-1 flex items-center gap-1.5 text-xs text-slate-500">
				<i data-lucide="calendar" class="h-3.5 w-3.5 shrink-0 text-slate-400" aria-hidden="true"></i>
				<span class="truncate"><?php echo esc_html( $date_label ); ?></span>
			</p>
		</div>
	</a>
</div>
