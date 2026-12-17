<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    private const MAX_ATTEMPTS = 5;

    public function index(): RedirectResponse|string
    {
        return service('auth')->isAdmin() ? redirect()->to('admin') : view('auth/login', ['title' => 'Login']);
    }

    public function login(): RedirectResponse
    {
        if (! $this->validate(['email' => 'required|valid_email|max_length[150]', 'password' => 'required|max_length[72]'])) {
            return $this->failed('Masukkan email dan password yang benar.');
        }

        ['email' => $email, 'password' => $password] = $this->validator->getValidated();

        $throttler = service('throttler');
        $keys      = ['login-ip-' . md5($this->request->getIPAddress()), 'login-email-' . md5(mb_strtolower($email))];

        foreach ($keys as $key) {
            if (! $throttler->check($key, self::MAX_ATTEMPTS, MINUTE)) {
                return $this->failed('Terlalu banyak percobaan login. Coba lagi dalam satu menit.');
            }
        }

        $account = service('auth')->verify($email, $password);

        if ($account === null) {
            return $this->failed('Email atau password salah.');
        }

        if ($account->role !== 'admin') {
            return $this->failed('Akun Anda tidak memiliki akses ke halaman admin.');
        }

        $intended = session('intended_url');
        session()->remove('intended_url');
        array_map($throttler->remove(...), $keys);
        service('auth')->login($account);

        return redirect()->to($intended ?? 'admin');
    }

    public function logout(): RedirectResponse
    {
        service('auth')->logout();

        return redirect()->to('login');
    }

    private function failed(string $message): RedirectResponse
    {
        return redirect()->to('login')->with('error', $message)->with('email', (string) $this->request->getPost('email'));
    }
}
