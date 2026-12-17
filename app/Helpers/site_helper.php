<?php

/**
 * Helper untuk view: konfigurasi website, aset, dan format tampilan.
 */

if (! function_exists('setting')) {
    function setting(string $name): string
    {
        return service('siteSettings')->get($name);
    }
}

if (! function_exists('setting_image')) {
    function setting_image(string $name): string
    {
        return service('siteSettings')->imageUrl($name);
    }
}

if (! function_exists('webpack_asset')) {
    /**
     * URL hasil webpack. Nama file acak dibaca dari manifest.json.
     */
    function webpack_asset(string $name): string
    {
        static $manifest = null;

        if ($manifest === null) {
            $file     = FCPATH . 'assets/webpack/manifest.json';
            $manifest = is_file($file) ? json_decode((string) file_get_contents($file), true) : [];
        }

        if (! isset($manifest[$name])) {
            throw new RuntimeException("Aset webpack \"{$name}\" tidak ditemukan. Jalankan: npm run build");
        }

        return base_url('assets/webpack/' . $manifest[$name]);
    }
}

if (! function_exists('vendor_asset')) {
    /**
     * URL aset pihak ketiga. Versi di query string memaksa browser mengambil file baru.
     */
    function vendor_asset(string $path): string
    {
        $file = FCPATH . 'assets/vendors/' . $path;

        return base_url('assets/vendors/' . $path) . '?v=' . (is_file($file) ? filemtime($file) : 0);
    }
}

if (! function_exists('account_photo')) {
    function account_photo(?string $photo): string
    {
        return $photo ? base_url($photo) : webpack_asset('admin/images/avatar.svg');
    }
}

if (! function_exists('short_name')) {
    /**
     * Nama pendek untuk header: maksimal dua kata, dipotong bila masih panjang.
     */
    function short_name(string $name, int $length = 16): string
    {
        $words = preg_split('/\s+/u', trim($name));

        return mb_strimwidth(implode(' ', array_slice($words, 0, 2)), 0, $length, '…');
    }
}

if (! function_exists('format_date')) {
    function format_date(?string $datetime, bool $withTime = false): string
    {
        if (! $datetime) {
            return '-';
        }

        $formatter = new IntlDateFormatter('id_ID', IntlDateFormatter::LONG, IntlDateFormatter::NONE, app_timezone(), null, $withTime ? 'd MMM y, HH.mm' : 'd MMMM y');

        return $formatter->format(new DateTimeImmutable($datetime, new DateTimeZone(app_timezone())));
    }
}

if (! function_exists('field_error')) {
    /**
     * Pesan kesalahan satu kolom form, siap dipakai di bawah input Bootstrap.
     */
    function field_error(string $field): string
    {
        $error = session('errors')[$field] ?? null;

        return $error === null ? '' : '<div class="invalid-feedback d-block">' . esc($error) . '</div>';
    }
}

if (! function_exists('invalid_class')) {
    function invalid_class(string $field): string
    {
        return isset(session('errors')[$field]) ? ' is-invalid' : '';
    }
}
