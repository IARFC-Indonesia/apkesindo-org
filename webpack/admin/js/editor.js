// CKEditor 5 dimuat terpisah dari assets/vendors dan hanya ada di halaman form postingan.
export default function initEditor() {
  const textarea = document.querySelector('[data-editor]');

  if (!textarea || !window.CKEDITOR) return;

  const {
    ClassicEditor, Alignment, AutoImage, AutoLink, Autoformat, BlockQuote, Bold, Essentials, Heading, HorizontalLine,
    Image, ImageCaption, ImageInsertViaUrl, ImageResize, ImageStyle, ImageTextAlternative, ImageToolbar, ImageUpload,
    Indent, Italic, Link, LinkImage, List, MediaEmbed, Paragraph, PasteFromOffice, RemoveFormat, SimpleUploadAdapter,
    Strikethrough, Table, TableToolbar, Underline,
  } = window.CKEDITOR;

  const config = {
    licenseKey: 'GPL',
    language: 'id',
    translations: [window.CKEDITOR_TRANSLATIONS],
    plugins: [
      Alignment, AutoImage, AutoLink, Autoformat, BlockQuote, Bold, Essentials, Heading, HorizontalLine,
      Image, ImageCaption, ImageInsertViaUrl, ImageResize, ImageStyle, ImageTextAlternative, ImageToolbar, ImageUpload,
      Indent, Italic, Link, LinkImage, List, MediaEmbed, Paragraph, PasteFromOffice, RemoveFormat, SimpleUploadAdapter,
      Strikethrough, Table, TableToolbar, Underline,
    ],
    toolbar: {
      items: [
        'undo', 'redo', '|', 'heading', '|', 'bold', 'italic', 'underline', 'strikethrough', 'removeFormat', '|',
        'link', 'uploadImage', 'mediaEmbed', 'insertTable', 'blockQuote', 'horizontalLine', '|',
        'alignment', 'bulletedList', 'numberedList', 'outdent', 'indent',
      ],
      shouldNotGroupWhenFull: true,
    },
    heading: {
      options: [
        { model: 'paragraph', title: 'Paragraf', class: 'ck-heading_paragraph' },
        { model: 'heading2', view: 'h2', title: 'Judul 2', class: 'ck-heading_heading2' },
        { model: 'heading3', view: 'h3', title: 'Judul 3', class: 'ck-heading_heading3' },
        { model: 'heading4', view: 'h4', title: 'Judul 4', class: 'ck-heading_heading4' },
      ],
    },
    image: {
      toolbar: ['imageStyle:inline', 'imageStyle:block', 'imageStyle:side', '|', 'toggleImageCaption', 'imageTextAlternative', 'linkImage'],
      upload: { types: ['jpeg', 'png', 'webp'] },
    },
    table: { contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells'] },
    link: { defaultProtocol: 'https://', addTargetToExternalLinks: true },
    simpleUpload: {
      uploadUrl: textarea.dataset.uploadUrl,
      headers: { 'X-CSRF-TOKEN': textarea.dataset.csrf, 'X-Requested-With': 'XMLHttpRequest' },
    },
  };

  ClassicEditor.create(textarea, config)
    .then((editor) => {
      const form = textarea.form;
      let dirty = false;

      editor.model.document.on('change:data', () => {
        dirty = true;
      });

      form.addEventListener('submit', (event) => {
        // Isi belum boleh dikirim selama masih ada gambar yang sedang diunggah.
        if (editor.plugins.get('PendingActions').hasAny) {
          event.preventDefault();
          window.alert('Tunggu sampai semua gambar selesai diunggah.');
          return;
        }
        dirty = false;
      });

      window.addEventListener('beforeunload', (event) => {
        if (dirty) event.preventDefault();
      });
    })
    .catch((error) => {
      // Tanpa editor, textarea biasa tetap bisa dipakai.
      console.error('CKEditor gagal dimuat.', error);
    });
}
