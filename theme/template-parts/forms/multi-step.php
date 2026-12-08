<?php
/**
 * Multi-step registration form component for page-pendaftaran.php.
 *
 * @package Fresh
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$preselected_id    = isset( $_GET['training_id'] ) ? absint( $_GET['training_id'] ) : 0;
$preselected_title = '';
if ( $preselected_id > 0 ) {
	$post = get_post( $preselected_id );
	if ( $post && 'training' === $post->post_type && 'publish' === $post->post_status ) {
		$preselected_title = html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' );
	} else {
		$preselected_id = 0;
	}
}

$all_trainings = get_posts(
	array(
		'post_type'      => 'training',
		'post_status'    => 'publish',
		'posts_per_page' => 50,
		'orderby'        => 'title',
		'order'          => 'ASC',
	)
);
?>
<div
	class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm dark:border-slate-800 dark:bg-[#0F1E36]"
	x-data="multiStepRegistration({
		trainingId: <?php echo (int) $preselected_id; ?>,
		trainingTitle: '<?php echo esc_js( $preselected_title ); ?>'
	})"
>
	<div class="grid grid-cols-1 lg:grid-cols-12">
		<!-- Left Visual Panel -->
		<div class="relative flex flex-col justify-between overflow-hidden bg-gradient-to-b from-[#0A1D37] via-[#0F2F5F] to-[#164A93] p-8 text-white lg:col-span-4">
			<div class="relative z-10">
				<h1 data-word-reveal data-hero-reveal class="mb-3 text-2xl font-bold leading-snug sm:text-3xl">
					<?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh' ); ?>
				</h1>
				<p class="text-sm text-slate-200">
					<?php esc_html_e( 'Lengkapi data secara bertahap', 'fresh' ); ?>
				</p>
			</div>

			<div class="relative z-10 mt-8 flex justify-center lg:mt-12">
				<img
					src="<?php echo esc_url( FRESH_THEME_URI . '/assets/images/registration-panel.svg' ); ?>"
					alt="<?php esc_attr_e( 'Ilustrasi Pendaftaran Pelatihan', 'fresh' ); ?>"
					class="w-full max-w-[260px] rounded-xl object-contain"
				>
			</div>
		</div>

		<!-- Right Multi-Step Form -->
		<div class="p-6 sm:p-10 lg:col-span-8">
			<h2 class="mb-5 text-xl font-bold text-[#0A1D37] sm:text-2xl dark:text-white">
				<?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh' ); ?>
			</h2>

			<!-- 3-Segment Progress Indicator -->
			<div class="mb-2 grid grid-cols-3 gap-2" role="progressbar" :aria-valuenow="step" aria-valuemin="1" aria-valuemax="3">
				<div class="h-1.5 rounded-full transition-colors" :class="step >= 1 ? 'bg-emerald-500' : 'bg-slate-200 dark:bg-slate-700'"></div>
				<div class="h-1.5 rounded-full transition-colors" :class="step >= 2 ? 'bg-emerald-500' : 'bg-slate-200 dark:bg-slate-700'"></div>
				<div class="h-1.5 rounded-full transition-colors" :class="step >= 3 ? 'bg-emerald-500' : 'bg-slate-200 dark:bg-slate-700'"></div>
			</div>

			<div class="mb-7 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
				<span><?php esc_html_e( 'Langkah', 'fresh' ); ?> <strong x-text="step"></strong> <?php esc_html_e( 'dari 3', 'fresh' ); ?></span>
				<span x-text="stepLabel" class="font-medium text-slate-600 dark:text-slate-300"></span>
			</div>

			<form @submit.prevent="submit()" novalidate>
				<!-- Honeypot -->
				<div class="hidden" aria-hidden="true">
					<label for="ms_hp_website">Website</label>
					<input id="ms_hp_website" type="text" name="hp_website" x-model="form.hp_website" tabindex="-1" autocomplete="off">
				</div>

				<!-- STEP 1: Informasi Pelatihan -->
				<div x-show="step === 1" x-transition.opacity class="space-y-5">
					<h3 class="border-b border-slate-200 pb-2.5 text-sm font-bold text-[#164A93] dark:border-slate-700 dark:text-blue-400">
						<?php esc_html_e( 'Informasi Pelatihan', 'fresh' ); ?>
					</h3>

					<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
						<div>
							<label for="ms_training_title" class="mb-1.5 block text-xs font-semibold text-[#0A1D37] dark:text-slate-200">
								<?php esc_html_e( 'Judul Pelatihan', 'fresh' ); ?>
							</label>
							<input
								id="ms_training_title"
								type="text"
								list="fresh-training-titles"
								x-model="form.training_title"
								@input="form.training_id = 0"
								placeholder="<?php esc_attr_e( 'Masukan judul pelatihan', 'fresh' ); ?>"
								class="w-full rounded-full border border-slate-300 bg-[#F8FAFC] px-4 py-2.5 text-xs text-[#0A1D37] placeholder:text-slate-400 focus:border-[#164A93] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#164A93]/20 dark:border-slate-700 dark:bg-[#0B1528] dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-[#0B1528]"
								:aria-invalid="Boolean(errors.training_title).toString()"
							>
							<datalist id="fresh-training-titles">
								<?php foreach ( $all_trainings as $tr ) : ?>
									<option value="<?php echo esc_attr( $tr->post_title ); ?>"></option>
								<?php endforeach; ?>
							</datalist>
							<p x-show="errors.training_title" x-text="errors.training_title" class="mt-1 text-[11px] text-red-600 dark:text-red-400" role="alert"></p>
						</div>

						<div>
							<label for="ms_participant_count" class="mb-1.5 block text-xs font-semibold text-[#0A1D37] dark:text-slate-200">
								<?php esc_html_e( 'Jumlah Peserta', 'fresh' ); ?>
							</label>
							<input
								id="ms_participant_count"
								type="number"
								min="1"
								max="10000"
								x-model="form.participant_count"
								placeholder="<?php esc_attr_e( 'Contoh : 10 Peserta', 'fresh' ); ?>"
								class="w-full rounded-full border border-slate-300 bg-[#F8FAFC] px-4 py-2.5 text-xs text-[#0A1D37] placeholder:text-slate-400 focus:border-[#164A93] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#164A93]/20 dark:border-slate-700 dark:bg-[#0B1528] dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-[#0B1528]"
								:aria-invalid="Boolean(errors.participant_count).toString()"
							>
							<p x-show="errors.participant_count" x-text="errors.participant_count" class="mt-1 text-[11px] text-red-600 dark:text-red-400" role="alert"></p>
						</div>
					</div>

					<div>
						<label for="ms_company_name" class="mb-1.5 block text-xs font-semibold text-[#0A1D37] dark:text-slate-200">
							<?php esc_html_e( 'Nama Perusahaan', 'fresh' ); ?> <span class="text-red-500">*</span>
						</label>
						<input
							id="ms_company_name"
							type="text"
							x-model="form.company_name"
							placeholder="<?php esc_attr_e( 'Masukan nama perusahaan', 'fresh' ); ?>"
							class="w-full rounded-full border border-slate-300 bg-[#F8FAFC] px-4 py-2.5 text-xs text-[#0A1D37] placeholder:text-slate-400 focus:border-[#164A93] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#164A93]/20 dark:border-slate-700 dark:bg-[#0B1528] dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-[#0B1528]"
							:aria-invalid="Boolean(errors.company_name).toString()"
							required
						>
						<p x-show="errors.company_name" x-text="errors.company_name" class="mt-1 text-[11px] text-red-600 dark:text-red-400" role="alert"></p>
					</div>

					<div class="flex justify-end pt-3">
						<button
							type="button"
							@click="nextStep()"
							class="inline-flex items-center gap-2 rounded-full bg-[#164A93] px-6 py-2.5 text-xs font-semibold text-white shadow-sm transition-colors hover:bg-[#113A75] cursor-pointer"
						>
							<span><?php esc_html_e( 'Selanjutnya', 'fresh' ); ?></span>
							<i data-lucide="chevron-right" class="h-4 w-4" aria-hidden="true"></i>
						</button>
					</div>
				</div>

				<!-- STEP 2: Data Kontak (Interim Flow) -->
				<div x-show="step === 2" x-cloak x-transition.opacity class="space-y-5">
					<h3 class="border-b border-slate-200 pb-2.5 text-sm font-bold text-[#164A93] dark:border-slate-700 dark:text-blue-400">
						<?php esc_html_e( 'Data Kontak Penanggung Jawab', 'fresh' ); ?>
					</h3>

					<div>
						<label for="ms_full_name" class="mb-1.5 block text-xs font-semibold text-[#0A1D37] dark:text-slate-200">
							<?php esc_html_e( 'Nama Lengkap', 'fresh' ); ?> <span class="text-red-500">*</span>
						</label>
						<input
							id="ms_full_name"
							type="text"
							x-model="form.full_name"
							placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'fresh' ); ?>"
							class="w-full rounded-full border border-slate-300 bg-[#F8FAFC] px-4 py-2.5 text-xs text-[#0A1D37] placeholder:text-slate-400 focus:border-[#164A93] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#164A93]/20 dark:border-slate-700 dark:bg-[#0B1528] dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-[#0B1528]"
							:aria-invalid="Boolean(errors.full_name).toString()"
							required
						>
						<p x-show="errors.full_name" x-text="errors.full_name" class="mt-1 text-[11px] text-red-600 dark:text-red-400" role="alert"></p>
					</div>

					<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
						<div>
							<label for="ms_email" class="mb-1.5 block text-xs font-semibold text-[#0A1D37] dark:text-slate-200">
								<?php esc_html_e( 'Email', 'fresh' ); ?> <span class="text-red-500">*</span>
							</label>
							<input
								id="ms_email"
								type="email"
								x-model="form.email"
								placeholder="<?php esc_attr_e( 'nama@perusahaan.com', 'fresh' ); ?>"
								class="w-full rounded-full border border-slate-300 bg-[#F8FAFC] px-4 py-2.5 text-xs text-[#0A1D37] placeholder:text-slate-400 focus:border-[#164A93] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#164A93]/20 dark:border-slate-700 dark:bg-[#0B1528] dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-[#0B1528]"
								:aria-invalid="Boolean(errors.email).toString()"
								required
							>
							<p x-show="errors.email" x-text="errors.email" class="mt-1 text-[11px] text-red-600 dark:text-red-400" role="alert"></p>
						</div>

						<div>
							<label for="ms_phone" class="mb-1.5 block text-xs font-semibold text-[#0A1D37] dark:text-slate-200">
								<?php esc_html_e( 'Nomor HP / WhatsApp', 'fresh' ); ?> <span class="text-red-500">*</span>
							</label>
							<input
								id="ms_phone"
								type="tel"
								x-model="form.phone"
								placeholder="<?php esc_attr_e( '0812xxxxxxxx', 'fresh' ); ?>"
								class="w-full rounded-full border border-slate-300 bg-[#F8FAFC] px-4 py-2.5 text-xs text-[#0A1D37] placeholder:text-slate-400 focus:border-[#164A93] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#164A93]/20 dark:border-slate-700 dark:bg-[#0B1528] dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-[#0B1528]"
								:aria-invalid="Boolean(errors.phone).toString()"
								required
							>
							<p x-show="errors.phone" x-text="errors.phone" class="mt-1 text-[11px] text-red-600 dark:text-red-400" role="alert"></p>
						</div>
					</div>

					<div class="flex items-center justify-between pt-3">
						<button
							type="button"
							@click="prevStep()"
							class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-5 py-2.5 text-xs font-semibold text-[#0A1D37] transition-colors hover:bg-slate-50 cursor-pointer dark:border-slate-700 dark:bg-[#0B1528] dark:text-slate-200 dark:hover:bg-slate-800"
						>
							<i data-lucide="chevron-left" class="h-4 w-4" aria-hidden="true"></i>
							<span><?php esc_html_e( 'Kembali', 'fresh' ); ?></span>
						</button>
						<button
							type="button"
							@click="nextStep()"
							class="inline-flex items-center gap-2 rounded-full bg-[#164A93] px-6 py-2.5 text-xs font-semibold text-white shadow-sm transition-colors hover:bg-[#113A75] cursor-pointer"
						>
							<span><?php esc_html_e( 'Selanjutnya', 'fresh' ); ?></span>
							<i data-lucide="chevron-right" class="h-4 w-4" aria-hidden="true"></i>
						</button>
					</div>
				</div>

				<!-- STEP 3: Konfirmasi & Kirim (Interim Flow) -->
				<div x-show="step === 3" x-cloak x-transition.opacity class="space-y-5">
					<h3 class="border-b border-slate-200 pb-2.5 text-sm font-bold text-[#164A93] dark:border-slate-700 dark:text-blue-400">
						<?php esc_html_e( 'Pesan & Konfirmasi Pendaftaran', 'fresh' ); ?>
					</h3>

					<div>
						<label for="ms_message" class="mb-1.5 block text-xs font-semibold text-[#0A1D37] dark:text-slate-200">
							<?php esc_html_e( 'Pesan / Catatan Tambahan (Opsional)', 'fresh' ); ?>
						</label>
						<textarea
							id="ms_message"
							rows="3"
							x-model="form.message"
							placeholder="<?php esc_attr_e( 'Tuliskan preferensi tanggal, lokasi, atau kebutuhan khusus...', 'fresh' ); ?>"
							class="w-full rounded-2xl border border-slate-300 bg-[#F8FAFC] px-4 py-2.5 text-xs text-[#0A1D37] placeholder:text-slate-400 focus:border-[#164A93] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#164A93]/20 dark:border-slate-700 dark:bg-[#0B1528] dark:text-white dark:placeholder:text-slate-500 dark:focus:bg-[#0B1528]"
						></textarea>
					</div>

					<div class="rounded-xl border border-slate-200 bg-[#F8FAFC] p-4 text-xs dark:border-slate-800 dark:bg-[#0B1528]">
						<p class="mb-2 font-bold text-[#0A1D37] dark:text-white"><?php esc_html_e( 'Ringkasan Pendaftaran', 'fresh' ); ?></p>
						<dl class="grid grid-cols-1 gap-x-4 gap-y-2 sm:grid-cols-2">
							<div>
								<dt class="text-slate-500 dark:text-slate-400"><?php esc_html_e( 'Judul Pelatihan', 'fresh' ); ?></dt>
								<dd class="font-semibold text-[#0A1D37] dark:text-white" x-text="form.training_title || '-'"></dd>
							</div>
							<div>
								<dt class="text-slate-500 dark:text-slate-400"><?php esc_html_e( 'Jumlah Peserta', 'fresh' ); ?></dt>
								<dd class="font-semibold text-[#0A1D37] dark:text-white" x-text="form.participant_count ? form.participant_count + ' Peserta' : '-'"></dd>
							</div>
							<div>
								<dt class="text-slate-500 dark:text-slate-400"><?php esc_html_e( 'Perusahaan', 'fresh' ); ?></dt>
								<dd class="font-semibold text-[#0A1D37] dark:text-white" x-text="form.company_name || '-'"></dd>
							</div>
							<div>
								<dt class="text-slate-500 dark:text-slate-400"><?php esc_html_e( 'Nama Lengkap', 'fresh' ); ?></dt>
								<dd class="font-semibold text-[#0A1D37] dark:text-white" x-text="form.full_name || '-'"></dd>
							</div>
							<div>
								<dt class="text-slate-500 dark:text-slate-400"><?php esc_html_e( 'Email', 'fresh' ); ?></dt>
								<dd class="font-semibold text-[#0A1D37] dark:text-white" x-text="form.email || '-'"></dd>
							</div>
							<div>
								<dt class="text-slate-500 dark:text-slate-400"><?php esc_html_e( 'No HP', 'fresh' ); ?></dt>
								<dd class="font-semibold text-[#0A1D37] dark:text-white" x-text="form.phone || '-'"></dd>
							</div>
						</dl>
					</div>

					<div class="flex items-center justify-between pt-3">
						<button
							type="button"
							@click="prevStep()"
							:disabled="submitting"
							class="inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-5 py-2.5 text-xs font-semibold text-[#0A1D37] transition-colors hover:bg-slate-50 disabled:opacity-50 cursor-pointer dark:border-slate-700 dark:bg-[#0B1528] dark:text-slate-200 dark:hover:bg-slate-800"
						>
							<i data-lucide="chevron-left" class="h-4 w-4" aria-hidden="true"></i>
							<span><?php esc_html_e( 'Kembali', 'fresh' ); ?></span>
						</button>
						<button
							type="submit"
							:disabled="submitting"
							class="inline-flex items-center gap-2 rounded-full bg-[#164A93] px-7 py-2.5 text-xs font-semibold text-white shadow-sm transition-colors hover:bg-[#113A75] disabled:cursor-not-allowed disabled:opacity-60 cursor-pointer"
						>
							<span x-show="!submitting"><?php esc_html_e( 'Kirim Pendaftaran', 'fresh' ); ?></span>
							<span x-show="submitting" x-cloak><?php esc_html_e( 'Mengirim...', 'fresh' ); ?></span>
						</button>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
