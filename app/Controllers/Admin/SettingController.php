<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ImageStorage;
use App\Models\AccountModel;
use App\Models\SettingModel;
use CodeIgniter\HTTP\RedirectResponse;
use RuntimeException;

class SettingController extends BaseController
{
    private const IMAGE_WIDTH = 1600;

    public function index(): string
    {
        return view('admin/settings', ['title' => 'Pengaturan Website', 'groups' => (new SettingModel())->grouped()]);
    }

    public function update(): RedirectResponse
    {
        $model    = new SettingModel();
        $settings = $model->findAll();

        if (! $this->validate($this->rulesFor($settings))) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $values = [];
        $images = [];

        foreach ($settings as $setting) {
            if ($setting->type === 'image') {
                $images[] = $setting;

                continue;
            }

            $value = trim(str_replace("\r\n", "\n", (string) $this->request->getPost($setting->name)));

            if ($setting->type === 'phone' && $value !== '') {
                $value = AccountModel::normalizePhone($value);

                if ($value === null) {
                    return $this->backWithErrors([$setting->name => 'Nomor tidak valid. Contoh: 6281234567890.']);
                }
            }

            $values[$setting->id] = $value === '' ? null : $value;
        }

        $obsolete = [];

        foreach ($images as $setting) {
            $file = $this->request->getFile($setting->name);

            if ($file !== null && $file->isValid()) {
                try {
                    $values[$setting->id] = service('imageStorage')->store($file, 'settings', self::IMAGE_WIDTH);
                } catch (RuntimeException $e) {
                    return $this->backWithErrors([$setting->name => $e->getMessage()]);
                }
                $obsolete[] = $setting->value;
            } elseif ($this->request->getPost('reset_' . $setting->name)) {
                $values[$setting->id] = null;
                $obsolete[]           = $setting->value;
            }
        }

        foreach ($settings as $setting) {
            if (array_key_exists($setting->id, $values) && $values[$setting->id] !== $setting->value) {
                $model->update($setting->id, ['value' => $values[$setting->id]]);
            }
        }

        service('siteSettings')->forget();

        foreach ($obsolete as $path) {
            service('imageStorage')->delete($path);
        }

        return redirect()->to('admin/settings')->with('success', 'Pengaturan tersimpan.');
    }

    /**
     * @param list<object> $settings
     */
    private function rulesFor(array $settings): array
    {
        $rules = [];

        foreach ($settings as $setting) {
            $rules[$setting->name] = ['label' => $setting->label, 'rules' => match ($setting->type) {
                'image' => ImageStorage::rules($setting->name),
                'email' => 'permit_empty|valid_email|max_length[150]',
                'url'   => 'permit_empty|valid_url_strict[https,http]|max_length[255]',
                'phone' => 'permit_empty|max_length[25]',
                default => 'permit_empty|max_length[2000]',
            }];
        }

        return $rules;
    }
}
