import 'bootstrap/js/dist/dropdown';
import './admin/scss/admin.scss';
import initPasswordToggle from './component/js/password-toggle';
import initConfirm from './admin/js/confirm';
import initEditor from './admin/js/editor';
import initImageInput from './admin/js/image-input';
import initCategoryModal from './admin/js/category-modal';
import initSidebar from './admin/js/sidebar';

// Mendaftarkan gambar ke manifest agar bisa dipanggil dari PHP dengan webpack_asset().
require.context('./admin/images', false, /\.(png|jpe?g|webp|svg)$/);

initSidebar();
initPasswordToggle();
initConfirm();
initImageInput();
initCategoryModal();
initEditor();
