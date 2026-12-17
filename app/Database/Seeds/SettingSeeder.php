<?php

namespace App\Database\Seeds;

use App\Models\SettingModel;
use CodeIgniter\Database\Seeder;

/**
 * Daftar konfigurasi website beserta nilai awal dari situs WordPress lama.
 *
 * Aman dijalankan berulang kali: nilai yang sudah diubah admin tidak ditimpa.
 * Gambar yang nilainya kosong memakai gambar bawaan (lihat SiteSettings::DEFAULT_IMAGES).
 */
class SettingSeeder extends Seeder
{
    public function run()
    {
        $model = new SettingModel();
        $order = 0;

        foreach ($this->definitions() as $group => $settings) {
            foreach ($settings as $name => [$type, $label, $value, $hint]) {
                $data = [
                    'group_name' => $group,
                    'name'       => $name,
                    'type'       => $type,
                    'label'      => $label,
                    'hint'       => $hint,
                    'sort_order' => ++$order,
                ];
                $existing = $model->where('name', $name)->first();

                if ($existing === null) {
                    $model->insert($data + ['value' => $value]);
                } else {
                    $model->update($existing->id, $data);
                }
            }
        }

        service('siteSettings')->forget();
    }

    /**
     * @return array<string, array<string, array{string, string, string|null, string|null}>>
     */
    private function definitions(): array
    {
        return [
            'Identitas' => [
                'site_name'        => ['text', 'Nama singkat', 'APKESINDO', 'Tampil di judul tab browser.'],
                'site_full_name'   => ['text', 'Nama lengkap', 'Asosiasi Profesi Perencana Keuangan Syariah Indonesia', null],
                'site_description' => ['textarea', 'Deskripsi', 'APKESINDO adalah asosiasi profesi perencana keuangan Syariah yang dibentuk oleh praktisi perencana keuangan dan penggiat ekonomi Syariah dari berbagai lembaga di Indonesia.', 'Tampil di hasil pencarian Google, idealnya di bawah 160 karakter.'],
            ],
            'Logo & Gambar' => [
                'logo_header' => ['image', 'Logo header', null, 'Logo mendatar, latar transparan.'],
                'logo_footer' => ['image', 'Logo footer', null, 'Logo mendatar, latar transparan.'],
                'favicon'     => ['image', 'Favicon', null, 'Gambar persegi, minimal 180 x 180 px.'],
                'share_image' => ['image', 'Gambar saat dibagikan', null, 'Tampil saat tautan dibagikan ke media sosial, idealnya 1200 x 630 px.'],
            ],
            'Beranda' => [
                'home_title'            => ['textarea', 'Judul utama', 'Asosiasi Profesi Perencana Keuangan Syariah Indonesia (APKESINDO)', null],
                'home_button'           => ['text', 'Teks tombol', 'Tentang Kami', 'Tombol mengarah ke halaman Tentang Kami.'],
                'home_image'            => ['image', 'Gambar utama', null, null],
                'home_history_1_title'  => ['text', 'Judul sejarah ilmu', 'Sejarah Perkembangan Ilmu Perencana Keuangan Syariah di Indonesia', null],
                'home_history_1_image'  => ['image', 'Gambar sejarah ilmu', null, null],
                'home_history_2_title'  => ['text', 'Judul sejarah profesi', 'Sejarah Perkembangan Profesi dan Asosiasi Perencana Keuangan Syariah di Indonesia', null],
                'home_history_2_image'  => ['image', 'Gambar sejarah profesi', null, null],
                'home_blog_title'       => ['text', 'Judul blog terbaru', 'Kabar Terbaru', 'Bagian ini hanya tampil jika sudah ada postingan terbit.'],
            ],
            'Blog' => [
                'blog_title'       => ['text', 'Judul halaman blog', 'Blog', null],
                'blog_description' => ['textarea', 'Pengantar halaman blog', 'Artikel dan kabar seputar perencanaan keuangan Syariah di Indonesia.', null],
            ],
            'Kontak' => [
                'address'       => ['textarea', 'Alamat', "Rumah Qur'an Tibyan Center\nJl. H. Nawi Raya No.191, RT.3/RW.1, Gandaria Utara, Kebayoran Baru, Jakarta Selatan, Jakarta 12420", null],
                'contact_email' => ['email', 'Email', null, 'Kosongkan jika tidak ingin ditampilkan.'],
                'contact_phone' => ['phone', 'WhatsApp', null, 'Format 62xxx. Kosongkan jika tidak ingin ditampilkan.'],
                'instagram_url' => ['url', 'Instagram', 'https://instagram.com/apkesindo', null],
                'facebook_url'  => ['url', 'Facebook', null, null],
                'youtube_url'   => ['url', 'YouTube', null, null],
                'linkedin_url'  => ['url', 'LinkedIn', null, null],
            ],
            'Footer' => [
                'footer_copyright' => ['text', 'Teks hak cipta', 'All rights reserved', 'Tahun dan nama singkat ditambahkan otomatis di depannya.'],
            ],
        ];
    }
}
