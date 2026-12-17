<?php

namespace App\Controllers\Admin;

use App\Libraries\ImageStorage;
use App\Models\AccountModel;
use RuntimeException;

/**
 * Validasi dan penyimpanan akun yang dipakai bersama oleh menu Akun dan Edit Profil.
 */
trait AccountFormTrait
{
    private const PHOTO_WIDTH = 400;

    /**
     * @param array<string, string> $extra Nilai tambahan yang sudah divalidasi, misalnya role.
     *
     * @return array<string, string> Pesan kesalahan per kolom; kosong bila berhasil.
     */
    private function saveAccount(?object $account, array $extra = []): array
    {
        $rules = [
            'full_name'        => ['label' => 'Nama lengkap', 'rules' => 'required|max_length[100]'],
            'email'            => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[150]'],
            'phone'            => ['label' => 'Nomor telepon', 'rules' => 'permit_empty|max_length[25]'],
            'password'         => ['label' => 'Password', 'rules' => ($account === null ? 'required' : 'permit_empty') . '|min_length[8]|max_length[72]'],
            'password_confirm' => ['label' => 'Ulangi password', 'rules' => 'matches[password]'],
            'photo'            => ['label' => 'Foto', 'rules' => ImageStorage::rules('photo')],
        ];

        if (! $this->validate($rules)) {
            return $this->validator->getErrors();
        }

        $input = $this->validator->getValidated();
        $model = new AccountModel();
        $data  = $extra + [
            'full_name' => trim($input['full_name']),
            'email'     => mb_strtolower(trim($input['email'])),
            'phone'     => null,
        ];

        if ($input['phone']) {
            $data['phone'] = AccountModel::normalizePhone($input['phone']);

            if ($data['phone'] === null) {
                return ['phone' => 'Nomor telepon tidak valid. Contoh: 6281234567890.'];
            }
        }

        if ($model->emailTaken($data['email'], $account?->id)) {
            return ['email' => 'Email sudah dipakai akun lain.'];
        }

        if ($input['password']) {
            $data['password'] = password_hash($input['password'], PASSWORD_DEFAULT);
        }

        $file        = $this->request->getFile('photo');
        $hasNewPhoto = $file !== null && $file->isValid();

        if ($account === null) {
            $id = $model->insert($data);
        } else {
            $id = $account->id;
            $model->update($id, $data);
        }

        if ($hasNewPhoto) {
            try {
                $path = service('imageStorage')->store($file, "accounts/profiles/{$id}", self::PHOTO_WIDTH, true);
            } catch (RuntimeException $e) {
                return ['photo' => $e->getMessage()];
            }
        } elseif ($this->request->getPost('remove_photo')) {
            $path = null;
        } else {
            return [];
        }

        $model->update($id, ['photo' => $path]);
        service('imageStorage')->delete($account?->photo);

        return [];
    }
}
