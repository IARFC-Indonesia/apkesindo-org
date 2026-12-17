# Website APKESINDO

Website company profile dan blog APKESINDO. Dibangun dengan CodeIgniter 4.7, Bootstrap 5.3, SCSS, dan Webpack.

## Kebutuhan

- PHP 8.4 atau 8.5 dengan ekstensi `intl`, `mbstring`, `mysqli`, `gd`, `fileinfo`, dan `exif`
- MySQL 8+ atau MariaDB 10.5+
- Composer
- Node.js 20+ (hanya di komputer development)

## Menjalankan di komputer lokal

1. Buat database kosong, misalnya `apkesindo` (utf8mb4).
2. Salin `env` menjadi `.env`, lalu isi koneksi database.
3. Jalankan:

```bash
composer install
npm install
php spark migrate
php spark db:seed SettingSeeder
php spark db:seed OrganizationSeeder
php spark account:admin
php spark serve
```

Website terbuka di http://localhost:8080 dan halaman admin di http://localhost:8080/login.

`account:admin` membuat akun admin. Jika emailnya sudah terdaftar, perintah ini mengganti password akun tersebut.

## Mengubah CSS dan JavaScript

```bash
npm run dev     # build otomatis setiap file disimpan
npm run build   # build untuk production; jalankan sebelum commit
```

Nama file hasil build acak dan berubah setiap isinya berubah. PHP mencari nama terbarunya di `public/assets/webpack/manifest.json` lewat helper `webpack_asset('app.css')`, jadi view tidak perlu diubah.

Commit juga isi `public/assets/webpack` dan `public/assets/vendors`. Server production tidak menjalankan Node.js.

| Folder | Isi |
| --- | --- |
| `webpack/app.js`, `webpack/app/` | JS, SCSS, dan gambar website publik |
| `webpack/admin.js`, `webpack/admin/` | JS, SCSS, dan gambar halaman admin |
| `webpack/component/` | Dipakai bersama: warna, font, tombol |
| `public/assets/webpack/` | Hasil build, jangan diedit langsung |
| `public/assets/vendors/` | CKEditor 5 dan Bootstrap Icons, disalin otomatis saat build |
| `public/assets/contents/` | Gambar unggahan, tidak masuk git |

## Deploy ke production

1. Arahkan document root domain ke folder `public/`.
2. Pada `.env`: `CI_ENVIRONMENT = production`, `app.baseURL` berisi domain asli, `app.forceGlobalSecureRequests = true`, dan `cookie.secure = true`.
3. Pastikan `writable/` dan `public/assets/contents/` bisa ditulis oleh web server.
4. Jalankan dari folder proyek:

```bash
composer install --no-dev --optimize-autoloader
php spark migrate
php spark db:seed SettingSeeder
php spark db:seed OrganizationSeeder
php spark account:admin
```

5. Sertakan `public/assets/contents/` dan database dalam backup rutin.

Setiap kali memperbarui website, backup database dulu, ambil kode terbaru, lalu jalankan:

```bash
composer install --no-dev --optimize-autoloader
php spark migrate
php spark db:seed SettingSeeder
```

`--no-dev` melewati paket yang hanya dipakai untuk tes. Di server gunakan `composer install`, bukan `composer update`, supaya versi paketnya sama dengan `composer.lock`.

`public/assets/contents/.htaccess` mencegah skrip dijalankan dari folder unggahan. Jika memakai Nginx, buat aturan yang sama di konfigurasi server.

## Database

| Tabel | Isi |
| --- | --- |
| `accounts` | Akun dan peran (`admin`, `user`). Telepon berformat 62xxx. |
| `settings` | Konfigurasi website: teks, logo, gambar, dan kontak |
| `blog_categories` | Kategori blog |
| `blogs` | Postingan blog |
| `organization_groups` | Kelompok jabatan di halaman Struktur Organisasi. `OrganizationSeeder` hanya berjalan jika tabel ini masih kosong. |
| `organization_positions` | Jabatan dan nama pengurus di tiap kelompok |

- Semua ID adalah UUIDv7 dalam `BINARY(16)`. Di kode PHP bentuknya selalu string; konversinya ditangani `App\Models\UuidModel`. Untuk `where()` pada kolom UUID, gunakan `Uuid::toSql($id)`.
- `accounts` dan `blogs` memakai soft delete. Kolom `active_email` dan `active_slug` menjaga agar nilai hanya unik di antara data yang belum dihapus.
- Untuk menambah konfigurasi baru, tambahkan di `SettingSeeder`, jalankan seeder, lalu panggil `setting('nama')` di view. Kolomnya otomatis muncul di halaman Pengaturan. Untuk tipe `image`, daftarkan juga gambar bawaannya di `SiteSettings::DEFAULT_IMAGES`.
- Kelompok yang masih berisi jabatan tidak bisa dihapus, baik dari admin maupun langsung di database (`RESTRICT`).

## Tes

```bash
composer test
```
