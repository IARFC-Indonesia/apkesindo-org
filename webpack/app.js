import 'bootstrap/js/dist/collapse';
import './app/scss/app.scss';
import initMediaEmbed from './app/js/media-embed';
import initPasswordToggle from './component/js/password-toggle';

// Mendaftarkan gambar ke manifest agar bisa dipanggil dari PHP dengan webpack_asset().
require.context('./app/images', false, /\.(png|jpe?g|webp|svg)$/);

initMediaEmbed();
initPasswordToggle();
