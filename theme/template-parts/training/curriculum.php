<?php
/**
 * Training curriculum accordion component.
 *
 * Expected $args:
 * - curriculum (array<int, array{title: string, items: string[]}>)
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$curriculum = $args['curriculum'] ?? array();
if ( empty( $curriculum ) ) {
	return;
}
?>
<div x-data="{ openGroups: [<?php echo esc_attr( implode( ',', array_keys( $curriculum ) ) ); ?>] }" class="space-y-4">
	<?php foreach ( $curriculum as $index => $group ) : ?>
		<?php
		$group_title = $group['title'] ?? __( 'Kelompok Materi', 'fresh' );
		$items       = isset( $group['items'] ) && is_array( $group['items'] ) ? $group['items'] : array();
		?>
		<div class="overflow-hidden rounded-xl border border-slate-200/80 bg-[#E9EDF4]/70 dark:border-slate-800 dark:bg-[#0F1E36]">
			<button
				type="button"
				@click="openGroups.includes(<?php echo (int) $index; ?>) ? openGroups = openGroups.filter(i => i !== <?php echo (int) $index; ?>) : openGroups.push(<?php echo (int) $index; ?>)"
				:aria-expanded="openGroups.includes(<?php echo (int) $index; ?>).toString()"
				class="flex w-full items-center justify-between px-5 py-3.5 text-left text-sm font-bold text-[#0A1D37] transition-colors hover:bg-slate-200/50 cursor-pointer dark:text-white dark:hover:bg-slate-800/70"
			>
				<span><?php echo esc_html( $group_title ); ?></span>
				<i
					data-lucide="chevron-down"
					class="h-4 w-4 text-slate-600 transition-transform duration-200 dark:text-slate-400"
					:class="openGroups.includes(<?php echo (int) $index; ?>) ? 'rotate-180' : ''"
					aria-hidden="true"
				></i>
			</button>

			<div x-show="openGroups.includes(<?php echo (int) $index; ?>)" x-collapse class="border-t border-slate-200/70 bg-white/80 dark:border-slate-800 dark:bg-[#0B1528]">
				<?php if ( ! empty( $items ) ) : ?>
					<ul class="divide-y divide-slate-200/70 dark:divide-slate-800">
						<?php foreach ( $items as $item ) : ?>
							<li class="flex items-start gap-3 px-5 py-3 text-xs sm:text-sm text-slate-700 dark:text-slate-300">
								<i data-lucide="check-circle-2" class="mt-0.5 h-4 w-4 shrink-0 text-slate-500 dark:text-blue-400" aria-hidden="true"></i>
								<span><?php echo esc_html( $item ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<p class="px-5 py-3 text-xs text-slate-500 dark:text-slate-400"><?php esc_html_e( 'Belum ada rincian materi.', 'fresh' ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	<?php endforeach; ?>
</div>
