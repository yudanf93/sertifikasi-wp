import Swal from 'sweetalert2';

async function submitRegistration(payload) {
  const restUrl = window.freshConfig?.restUrl || '/wp-json/fresh/v1/registrations';
  const response = await fetch(restUrl, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(payload),
  });

  const data = await response.json().catch(() => ({}));
  if (!response.ok || !data.success) {
    const err = new Error(data.message || 'Gagal mengirim pendaftaran. Silakan periksa data Anda.');
    err.fieldErrors = data.errors || {};
    throw err;
  }
  return data;
}

export function registerFormComponents(Alpine) {
  // Sidebar form on single-training.php
  Alpine.data('sidebarRegistrationForm', (config = {}) => ({
    submitting: false,
    errors: {},
    form: {
      training_id: config.trainingId || 0,
      training_title: config.trainingTitle || '',
      full_name: '',
      company_name: '',
      email: '',
      phone: '',
      message: '',
      hp_website: '',
      source_form: 'sidebar',
    },
    validate() {
      const errs = {};
      if (!this.form.full_name.trim() || this.form.full_name.trim().length < 2) {
        errs.full_name = 'Nama lengkap wajib diisi.';
      }
      if (!this.form.company_name.trim() || this.form.company_name.trim().length < 2) {
        errs.company_name = 'Nama perusahaan wajib diisi.';
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email.trim())) {
        errs.email = 'Alamat email tidak valid.';
      }
      if (!/^[0-9+\-\s()]{7,30}$/.test(this.form.phone.trim())) {
        errs.phone = 'Nomor HP tidak valid.';
      }
      if (!this.form.training_title.trim()) {
        errs.training_title = 'Judul pelatihan wajib diisi.';
      }
      if (!this.form.message.trim() || this.form.message.trim().length < 3) {
        errs.message = 'Pesan wajib diisi.';
      }
      this.errors = errs;
      return Object.keys(errs).length === 0;
    },
    async submit() {
      if (this.submitting || !this.validate()) return;
      this.submitting = true;
      this.errors = {};
      try {
        const res = await submitRegistration(this.form);
        await Swal.fire({
          icon: 'success',
          title: 'Pendaftaran Terkirim',
          text: res.message,
          confirmButtonColor: '#164A93',
        });
        this.form.full_name = '';
        this.form.company_name = '';
        this.form.email = '';
        this.form.phone = '';
        this.form.message = '';
      } catch (err) {
        this.errors = err.fieldErrors || {};
        await Swal.fire({
          icon: 'error',
          title: 'Pendaftaran Gagal',
          text: err.message,
          confirmButtonColor: '#164A93',
        });
      } finally {
        this.submitting = false;
      }
    },
  }));

  // Multi-step form on page-pendaftaran.php
  Alpine.data('multiStepRegistration', (config = {}) => ({
    step: 1,
    submitting: false,
    errors: {},
    form: {
      training_id: config.trainingId || 0,
      training_title: config.trainingTitle || '',
      participant_count: '',
      company_name: '',
      full_name: '',
      email: '',
      phone: '',
      message: '',
      hp_website: '',
      source_form: 'pendaftaran',
    },
    get stepLabel() {
      if (this.step === 1) return 'Kebutuhan Pelatihan';
      if (this.step === 2) return 'Data Kontak';
      return 'Konfirmasi & Kirim';
    },
    validateStep(targetStep) {
      const errs = {};
      if (targetStep === 1) {
        if (!this.form.training_title.trim() || this.form.training_title.trim().length < 3) {
          errs.training_title = 'Judul pelatihan wajib diisi (minimal 3 karakter).';
        }
        if (this.form.participant_count !== '' && this.form.participant_count !== null) {
          const count = Number(this.form.participant_count);
          if (!Number.isInteger(count) || count < 1 || count > 10000) {
            errs.participant_count = 'Jumlah peserta harus berupa angka 1 - 10.000.';
          }
        }
        if (!this.form.company_name.trim() || this.form.company_name.trim().length < 2) {
          errs.company_name = 'Nama perusahaan wajib diisi.';
        }
      } else if (targetStep === 2) {
        if (!this.form.full_name.trim() || this.form.full_name.trim().length < 2) {
          errs.full_name = 'Nama lengkap wajib diisi.';
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email.trim())) {
          errs.email = 'Alamat email tidak valid.';
        }
        if (!/^[0-9+\-\s()]{7,30}$/.test(this.form.phone.trim())) {
          errs.phone = 'Nomor HP tidak valid (7-30 digit).';
        }
      }
      this.errors = errs;
      return Object.keys(errs).length === 0;
    },
    nextStep() {
      if (this.validateStep(this.step) && this.step < 3) {
        this.step++;
      }
    },
    prevStep() {
      if (this.step > 1) {
        this.errors = {};
        this.step--;
      }
    },
    async submit() {
      if (this.submitting) return;
      if (!this.validateStep(1)) {
        this.step = 1;
        return;
      }
      if (!this.validateStep(2)) {
        this.step = 2;
        return;
      }
      this.submitting = true;
      this.errors = {};

      const payload = {
        ...this.form,
        participant_count: this.form.participant_count ? Number(this.form.participant_count) : null,
      };

      try {
        const res = await submitRegistration(payload);
        await Swal.fire({
          icon: 'success',
          title: 'Pendaftaran Berhasil!',
          text: res.message,
          confirmButtonColor: '#164A93',
        });
        this.step = 1;
        this.form.training_id = 0;
        this.form.training_title = '';
        this.form.participant_count = '';
        this.form.company_name = '';
        this.form.full_name = '';
        this.form.email = '';
        this.form.phone = '';
        this.form.message = '';
      } catch (err) {
        this.errors = err.fieldErrors || {};
        await Swal.fire({
          icon: 'error',
          title: 'Pendaftaran Gagal',
          text: err.message,
          confirmButtonColor: '#164A93',
        });
      } finally {
        this.submitting = false;
      }
    },
  }));
}
