<?php
/**
 * Sidebar registration form component for single-training.php.
 *
 * Expected $args:
 * - training_id (int)
 * - training_title (string)
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$training_id    = absint( $args['training_id'] ?? get_the_ID() );
$training_title = (string) ( $args['training_title'] ?? get_the_title( $training_id ) );
?>
<div
	id="daftar-sidebar"
	class="fresh-section-anchor rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-[#0F1E36]"
	x-data="sidebarRegistrationForm({
		trainingId: <?php echo (int) $training_id; ?>,
		trainingTitle: '<?php echo esc_js( html_entity_decode( $training_title, ENT_QUOTES, 'UTF-8' ) ); ?>'
	})"
>
	<form @submit.prevent="submit()" novalidate class="space-y-4">
		<!-- Honeypot -->
		<div class="hidden" aria-hidden="true">
			<label for="sidebar_hp_website">Website</label>
			<input id="sidebar_hp_website" type="text" name="hp_website" x-model="form.hp_website" tabindex="-1" autocomplete="off">
		</div>

		<div>
			<label for="sb_full_name" class="mb-1.5 block text-xs font-semibold text-[#0A1D37] dark:text-slate-200">
				<?php esc_html_e( 'Nama Lengkap', 'fresh' ); ?> <span class="text-red-500">*</span>
			</label>
			<input
				id="sb_full_name"
				type="text"
				x-model="form.full_name"
				placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'fresh' ); ?>"
				class="w-full rounded-full border border-slate-300 bg-white px-4 py-2.5 text-xs text-[#0A1D37] placeholder:text-slate-400 focus:border-[#164A93] focus:outline-none focus:ring-2 focus:ring-[#164A93]/20 dark:border-slate-700 dark:bg-[#0B1528] dark:text-white dark:placeholder:text-slate-500"
				:aria-invalid="Boolean(errors.full_name).toString()"
				required
			>
			<p x-show="errors.full_name" x-text="errors.full_name" class="mt-1 text-[11px] text-red-600 dark:text-red-400" role="alert"></p>
		</div>

		<div>
			<label for="sb_company_name" class="mb-1.5 block text-xs font-semibold text-[#0A1D37] dark:text-slate-200">
				<?php esc_html_e( 'Nama Perusahaan', 'fresh' ); ?> <span class="text-red-500">*</span>
			</label>
			<input
				id="sb_company_name"
				type="text"
				x-model="form.company_name"
				placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh' ); ?>"
				class="w-full rounded-full border border-slate-300 bg-white px-4 py-2.5 text-xs text-[#0A1D37] placeholder:text-slate-400 focus:border-[#164A93] focus:outline-none focus:ring-2 focus:ring-[#164A93]/20 dark:border-slate-700 dark:bg-[#0B1528] dark:text-white dark:placeholder:text-slate-500"
				:aria-invalid="Boolean(errors.company_name).toString()"
				required
			>
			<p x-show="errors.company_name" x-text="errors.company_name" class="mt-1 text-[11px] text-red-600 dark:text-red-400" role="alert"></p>
		</div>

		<div>
			<label for="sb_email" class="mb-1.5 block text-xs font-semibold text-[#0A1D37] dark:text-slate-200">
				<?php esc_html_e( 'Email', 'fresh' ); ?> <span class="text-red-500">*</span>
			</label>
			<input
				id="sb_email"
				type="email"
				x-model="form.email"
				placeholder="<?php esc_attr_e( 'Masukkan email Anda', 'fresh' ); ?>"
				class="w-full rounded-full border border-slate-300 bg-white px-4 py-2.5 text-xs text-[#0A1D37] placeholder:text-slate-400 focus:border-[#164A93] focus:outline-none focus:ring-2 focus:ring-[#164A93]/20 dark:border-slate-700 dark:bg-[#0B1528] dark:text-white dark:placeholder:text-slate-500"
				:aria-invalid="Boolean(errors.email).toString()"
				required
			>
			<p x-show="errors.email" x-text="errors.email" class="mt-1 text-[11px] text-red-600 dark:text-red-400" role="alert"></p>
		</div>

		<div>
			<label for="sb_phone" class="mb-1.5 block text-xs font-semibold text-[#0A1D37] dark:text-slate-200">
				<?php esc_html_e( 'No Hp', 'fresh' ); ?> <span class="text-red-500">*</span>
			</label>
			<input
				id="sb_phone"
				type="tel"
				x-model="form.phone"
				placeholder="<?php esc_attr_e( 'Masukkan nomor HP Anda', 'fresh' ); ?>"
				class="w-full rounded-full border border-slate-300 bg-white px-4 py-2.5 text-xs text-[#0A1D37] placeholder:text-slate-400 focus:border-[#164A93] focus:outline-none focus:ring-2 focus:ring-[#164A93]/20 dark:border-slate-700 dark:bg-[#0B1528] dark:text-white dark:placeholder:text-slate-500"
				:aria-invalid="Boolean(errors.phone).toString()"
				required
			>
			<p x-show="errors.phone" x-text="errors.phone" class="mt-1 text-[11px] text-red-600 dark:text-red-400" role="alert"></p>
		</div>

		<div>
			<label for="sb_training_title" class="mb-1.5 block text-xs font-semibold text-[#0A1D37] dark:text-slate-200">
				<?php esc_html_e( 'Judul Pelatihan', 'fresh' ); ?> <span class="text-red-500">*</span>
			</label>
			<input
				id="sb_training_title"
				type="text"
				x-model="form.training_title"
				placeholder="<?php esc_attr_e( 'Masukkan judul pelatihan', 'fresh' ); ?>"
				class="w-full rounded-full border border-slate-300 bg-slate-50 px-4 py-2.5 text-xs text-[#0A1D37] placeholder:text-slate-400 focus:border-[#164A93] focus:outline-none focus:ring-2 focus:ring-[#164A93]/20 dark:border-slate-700 dark:bg-[#0B1528] dark:text-white dark:placeholder:text-slate-500"
				:aria-invalid="Boolean(errors.training_title).toString()"
				required
			>
			<p x-show="errors.training_title" x-text="errors.training_title" class="mt-1 text-[11px] text-red-600 dark:text-red-400" role="alert"></p>
		</div>

		<div>
			<label for="sb_message" class="mb-1.5 block text-xs font-semibold text-[#0A1D37] dark:text-slate-200">
				<?php esc_html_e( 'Pesan', 'fresh' ); ?> <span class="text-red-500">*</span>
			</label>
			<textarea
				id="sb_message"
				rows="3"
				x-model="form.message"
				placeholder="<?php esc_attr_e( 'Tulis pesan Anda', 'fresh' ); ?>"
				class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-2.5 text-xs text-[#0A1D37] placeholder:text-slate-400 focus:border-[#164A93] focus:outline-none focus:ring-2 focus:ring-[#164A93]/20 dark:border-slate-700 dark:bg-[#0B1528] dark:text-white dark:placeholder:text-slate-500"
				:aria-invalid="Boolean(errors.message).toString()"
				required
			></textarea>
			<p x-show="errors.message" x-text="errors.message" class="mt-1 text-[11px] text-red-600 dark:text-red-400" role="alert"></p>
		</div>

		<button
			type="submit"
			:disabled="submitting"
			class="w-full rounded-full bg-[#164A93] px-5 py-3 text-xs font-semibold text-white shadow-sm transition-colors hover:bg-[#113A75] disabled:cursor-not-allowed disabled:opacity-60 cursor-pointer"
		>
			<span x-show="!submitting"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh' ); ?></span>
			<span x-show="submitting" x-cloak><?php esc_html_e( 'Mengirim Pendaftaran...', 'fresh' ); ?></span>
		</button>
	</form>
</div>
