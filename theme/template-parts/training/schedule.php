<?php
/**
 * Training schedules table component.
 *
 * Expected $args:
 * - schedules (array<int, object>)
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$schedules = $args['schedules'] ?? array();
?>
<?php if ( ! empty( $schedules ) ) : ?>
	<div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-[#0F1E36]">
		<table class="w-full min-w-[460px] text-left text-xs sm:text-sm">
			<thead>
				<tr class="bg-[#0A1D37] text-white dark:bg-[#061224]">
					<th class="px-5 py-3.5 font-semibold"><?php esc_html_e( 'Tanggal', 'fresh' ); ?></th>
					<th class="px-5 py-3.5 font-semibold"><?php esc_html_e( 'Tempat', 'fresh' ); ?></th>
					<th class="px-5 py-3.5 font-semibold"><?php esc_html_e( 'Kota', 'fresh' ); ?></th>
				</tr>
			</thead>
			<tbody class="divide-y divide-slate-200 dark:divide-slate-800">
				<?php foreach ( $schedules as $row ) : ?>
					<tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/50">
						<td class="px-5 py-3.5 font-medium text-[#0A1D37] dark:text-white">
							<?php
							echo esc_html(
								function_exists( 'fresh_core_format_date_range' )
									? fresh_core_format_date_range( $row->start_date, $row->end_date )
									: $row->start_date . ' - ' . $row->end_date
							);
							?>
						</td>
						<td class="px-5 py-3.5 text-slate-600 dark:text-slate-300">
							<?php echo esc_html( $row->venue ? $row->venue : '-' ); ?>
						</td>
						<td class="px-5 py-3.5 text-slate-600 dark:text-slate-300">
							<?php echo esc_html( $row->city ); ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
<?php else : ?>
	<div class="rounded-xl border border-slate-200 bg-white p-6 text-center text-sm text-slate-500 dark:border-slate-800 dark:bg-[#0F1E36] dark:text-slate-400">
		<?php esc_html_e( 'Jadwal pelatihan belum tersedia (TBA). Silakan ajukan permintaan jadwal melalui formulir pendaftaran.', 'fresh' ); ?>
	</div>
<?php endif; ?>
