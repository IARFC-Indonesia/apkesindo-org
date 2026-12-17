import Modal from 'bootstrap/js/dist/modal';

// Satu dialog dipakai untuk menambah dan mengedit kategori.
export default function initCategoryModal() {
  const element = document.getElementById('category-modal');

  if (!element) return;

  const modal = new Modal(element);
  const form = element.querySelector('form');

  document.querySelectorAll('[data-category-form]').forEach((button) => {
    button.addEventListener('click', () => {
      form.action = button.dataset.action;
      form.elements.name.value = button.dataset.name ?? '';
      element.querySelector('.modal-title').textContent = button.dataset.name ? 'Edit Kategori' : 'Tambah Kategori';
      modal.show();
    });
  });

  element.addEventListener('shown.bs.modal', () => form.elements.name.focus());
}
