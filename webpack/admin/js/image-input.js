// Pratinjau gambar sebelum disimpan, dan tombol untuk menghapus atau mengembalikan ke bawaan.
export default function initImageInput() {
  document.querySelectorAll('[data-image-input]').forEach((wrapper) => {
    const input = wrapper.querySelector('input[type="file"]');
    const preview = wrapper.querySelector('img');
    const reset = wrapper.querySelector('input[type="checkbox"]');
    const original = preview.getAttribute('src');
    let objectUrl = null;

    const show = (src) => {
      if (objectUrl && objectUrl !== src) URL.revokeObjectURL(objectUrl);
      preview.src = src;
      preview.hidden = src === '';
    };

    input.addEventListener('change', () => {
      const [file] = input.files;

      if (file) {
        const url = URL.createObjectURL(file);
        show(url);
        objectUrl = url;
        if (reset) reset.checked = false;
      } else {
        show(original);
      }
    });

    reset?.addEventListener('change', () => {
      if (reset.checked) input.value = '';
      show(reset.checked ? reset.dataset.fallback : original);
    });
  });
}
