<?php
/**
 * Reusable training card component.
 *
 * Expected $args:
 * - post_id (int)
 * - schedule (object|null) Optional pre-fetched upcoming schedule object.
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$training_id = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
$schedule    = $args['schedule'] ?? null;

$permalink  = get_permalink( $training_id );
$title      = get_the_title( $training_id );
$thumb_url  = get_the_post_thumbnail_url( $training_id, 'medium' );
if ( ! $thumb_url ) {
	$thumb_url = FRESH_THEME_URI . '/assets/images/training-placeholder.svg';
}

$deliveries = wp_get_post_terms( $training_id, 'training_delivery', array( 'fields' => 'names' ) );
$categories = wp_get_post_terms( $training_id, 'training_category', array( 'fields' => 'names' ) );
$locations  = wp_get_post_terms( $training_id, 'training_location', array( 'fields' => 'names' ) );

$delivery_label = ! is_wp_error( $deliveries ) && ! empty( $deliveries ) ? $deliveries[0] : 'Online';
$category_label = ! is_wp_error( $categories ) && ! empty( $categories ) ? $categories[0] : __( 'Umum', 'fresh' );
$location_label = $schedule && ! empty( $schedule->city )
	? $schedule->city
	: ( ! is_wp_error( $locations ) && ! empty( $locations ) ? $locations[0] : __( 'Yogyakarta', 'fresh' ) );

$date_label = $schedule && function_exists( 'fresh_core_format_date_range' )
	? fresh_core_format_date_range( $schedule->start_date, $schedule->end_date )
	: __( 'Jadwal TBA', 'fresh' );
?>
<div data-card-reveal class="h-full">
	<a
		href="<?php echo esc_url( $permalink ); ?>"
		data-card-hover
		class="group flex h-full items-center gap-3.5 rounded-2xl border border-slate-200/70 bg-white p-3 shadow-[0_2px_10px_rgba(15,23,42,0.04)] transition-shadow hover:shadow-[0_10px_25px_rgba(22,74,147,0.1)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#164A93] dark:border-slate-800 dark:bg-[#0F1E36] dark:hover:shadow-[0_10px_25px_rgba(37,99,235,0.2)]"
	>
		<div class="relative h-24 w-28 shrink-0 overflow-hidden rounded-xl bg-slate-100 sm:w-[116px] dark:bg-slate-800">
			<img
				src="<?php echo esc_url( $thumb_url ); ?>"
				alt="<?php echo esc_attr( $title ); ?>"
				class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
				loading="lazy"
			>
			<span class="absolute left-1.5 top-1.5 rounded-full bg-[#164A93] px-2.5 py-0.5 text-[10px] font-semibold tracking-wide text-white shadow-sm">
				<?php echo esc_html( $delivery_label ); ?>
			</span>
		</div>

		<div class="min-w-0 flex-1 py-0.5">
			<h3 class="mb-1.5 line-clamp-2 text-sm font-bold leading-snug text-[#0A1D37] transition-colors group-hover:text-[#164A93] dark:text-white dark:group-hover:text-blue-400">
				<?php echo esc_html( $title ); ?>
			</h3>
			<p class="mb-1 truncate text-xs text-slate-500 dark:text-slate-400">
				<?php echo esc_html( $category_label . ' | ' . $location_label ); ?>
			</p>
			<p class="flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
				<i data-lucide="calendar" class="h-3.5 w-3.5 shrink-0 text-slate-400 dark:text-slate-500" aria-hidden="true"></i>
				<span class="truncate"><?php echo esc_html( $date_label ); ?></span>
			</p>
		</div>
	</a>
</div>
