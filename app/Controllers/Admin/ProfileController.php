<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;

class ProfileController extends BaseController
{
    use AccountFormTrait;

    public function edit(): string
    {
        return view('admin/profile', ['title' => 'Edit Profil', 'account' => service('auth')->user()]);
    }

    public function update(): RedirectResponse
    {
        $account = service('auth')->user();

        // Mengganti password wajib menyertakan password lama.
        if ($this->request->getPost('password') && ! password_verify((string) $this->request->getPost('current_password'), $account->password)) {
            return $this->backWithErrors(['current_password' => 'Password saat ini salah.']);
        }

        $errors = $this->saveAccount($account);
        service('auth')->refresh();

        return $errors === []
            ? redirect()->to('admin/profile')->with('success', 'Profil tersimpan.')
            : $this->backWithErrors($errors);
    }
}
