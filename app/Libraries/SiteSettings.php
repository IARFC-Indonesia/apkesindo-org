<?php

namespace App\Libraries;

use App\Models\SettingModel;
use CodeIgniter\Cache\CacheInterface;

/**
 * Membaca konfigurasi website dari tabel settings dengan cache.
 */
class SiteSettings
{
    private const CACHE_KEY = 'site_settings';

    /** Gambar bawaan (hasil webpack) ketika admin belum mengunggah gambar sendiri. */
    public const DEFAULT_IMAGES = [
        'logo_header'          => 'app/images/logo-horizontal.png',
        'logo_footer'          => 'app/images/logo-horizontal.png',
        'favicon'              => 'app/images/favicon.png',
        'share_image'          => 'app/images/logo-stacked.png',
        'home_image'           => 'app/images/logo-stacked.png',
        'home_history_1_image' => 'app/images/history-books.jpg',
        'home_history_2_image' => 'app/images/history-people.jpg',
    ];

    /** @var array<string, string|null>|null */
    private ?array $values = null;

    public function __construct(private SettingModel $model, private CacheInterface $cache)
    {
    }

    public function get(string $name): string
    {
        return (string) ($this->all()[$name] ?? '');
    }

    public function imageUrl(string $name): string
    {
        $path = $this->get($name);

        return $path !== '' ? base_url($path) : webpack_asset(self::DEFAULT_IMAGES[$name]);
    }

    public function forget(): void
    {
        $this->values = null;
        $this->cache->delete(self::CACHE_KEY);
    }

    /**
     * @return array<string, string|null>
     */
    private function all(): array
    {
        if ($this->values === null) {
            $cached = $this->cache->get(self::CACHE_KEY);

            if (! is_array($cached)) {
                $cached = array_column($this->model->asArray()->findAll(), 'value', 'name');
                $this->cache->save(self::CACHE_KEY, $cached, DAY);
            }

            $this->values = $cached;
        }

        return $this->values;
    }
}
