<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use GdImage;
use RuntimeException;

/**
 * Menyimpan gambar unggahan ke public/assets/contents.
 *
 * Setiap gambar digambar ulang dengan GD: ukurannya diperkecil, metadata (EXIF, lokasi)
 * dibuang, dan isi berbahaya yang diselipkan ke dalam file ikut hilang.
 */
class ImageStorage
{
    public const ROOT       = 'assets/contents/';
    public const MAX_KB     = 5120;
    private const MAX_PIXEL = 25_000_000;

    /** Aturan validasi untuk $this->validate(), tanpa aturan "uploaded". */
    public const RULES = 'is_image[%1$s]|mime_in[%1$s,image/jpeg,image/png,image/webp]|ext_in[%1$s,jpg,jpeg,png,webp]|max_size[%1$s,' . self::MAX_KB . ']';

    public function __construct(private string $publicPath)
    {
    }

    public static function rules(string $field, bool $required = false): string
    {
        return ($required ? "uploaded[{$field}]|" : '') . sprintf(self::RULES, $field);
    }

    /**
     * @param string $folder Folder di bawah assets/contents, misalnya "blogs/2026".
     *
     * @return string Path relatif terhadap public/, untuk disimpan di database.
     */
    public function store(UploadedFile $file, string $folder, int $maxWidth, bool $square = false): string
    {
        $info = @getimagesize($file->getTempName());

        if ($info === false || $info[0] * $info[1] > self::MAX_PIXEL) {
            throw new RuntimeException('Dimensi gambar terlalu besar atau file gambar rusak. Maksimal 25 megapiksel.');
        }

        $extension = match ($info[2]) {
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG  => 'png',
            IMAGETYPE_WEBP => 'webp',
            default        => throw new RuntimeException('Format gambar harus JPG, PNG, atau WebP.'),
        };

        ini_set('memory_limit', '512M');
        $source = @imagecreatefromstring((string) file_get_contents($file->getTempName()));

        if ($source === false) {
            throw new RuntimeException('File gambar rusak dan tidak bisa dibaca.');
        }

        if ($extension === 'jpg') {
            $source = $this->fixOrientation($source, $file->getTempName());
        }

        $path   = self::ROOT . trim($folder, '/') . '/' . bin2hex(random_bytes(12)) . '.' . $extension;
        $target = $this->publicPath . $path;

        if (! is_dir(dirname($target)) && ! mkdir(dirname($target), 0755, true) && ! is_dir(dirname($target))) {
            throw new RuntimeException('Folder penyimpanan gambar tidak bisa dibuat.');
        }

        $image = $this->resize($source, $maxWidth, $square);
        $saved = match ($extension) {
            'jpg'  => imagejpeg($image, $target, 85),
            'png'  => imagepng($image, $target, 9),
            'webp' => imagewebp($image, $target, 85),
        };

        if (! $saved) {
            throw new RuntimeException('Gambar gagal disimpan ke server.');
        }

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path === null || ! str_starts_with($path, self::ROOT)) {
            return;
        }

        $root = realpath($this->publicPath . self::ROOT);
        $file = realpath($this->publicPath . $path);

        if ($root !== false && $file !== false && str_starts_with($file, $root . DIRECTORY_SEPARATOR) && is_file($file)) {
            unlink($file);
        }
    }

    private function resize(GdImage $source, int $maxWidth, bool $square): GdImage
    {
        $width  = imagesx($source);
        $height = imagesy($source);
        $x      = $y = 0;

        if ($square) {
            $side  = min($width, $height);
            $x     = intdiv($width - $side, 2);
            $y     = intdiv($height - $side, 2);
            $width = $height = $side;
        }

        $scale     = min(1, $maxWidth / $width);
        $newWidth  = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));
        $canvas    = imagecreatetruecolor($newWidth, $newHeight);

        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 255, 255, 255, 127));
        imagecopyresampled($canvas, $source, 0, 0, $x, $y, $newWidth, $newHeight, $width, $height);

        return $canvas;
    }

    private function fixOrientation(GdImage $image, string $path): GdImage
    {
        $exif  = function_exists('exif_read_data') ? @exif_read_data($path) : false;
        $angle = match ((int) ($exif['Orientation'] ?? 1)) {
            3       => 180,
            6       => -90,
            8       => 90,
            default => 0,
        };

        return $angle === 0 ? $image : (imagerotate($image, $angle, 0) ?: $image);
    }
}
