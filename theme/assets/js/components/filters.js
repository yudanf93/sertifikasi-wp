export function initCatalogFilters(Alpine) {
  Alpine.data('catalogFilters', (initialState = {}) => ({
    openDropdown: null,
    selected: {
      kategori: initialState.kategori || '',
      metode: initialState.metode || '',
      sertifikasi: initialState.sertifikasi || '',
      lokasi: initialState.lokasi || '',
      urutkan: initialState.urutkan || 'terbaru',
    },
    toggleDropdown(name) {
      this.openDropdown = this.openDropdown === name ? null : name;
    },
    closeDropdowns() {
      this.openDropdown = null;
    },
    selectOption(field, value) {
      this.selected[field] = value;
      this.openDropdown = null;
      this.$nextTick(() => {
        const form = this.$refs.filterForm;
        if (form) {
          form.submit();
        }
      });
    },
  }));
}
