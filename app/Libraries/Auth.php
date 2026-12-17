<?php

namespace App\Libraries;

use App\Models\AccountModel;
use CodeIgniter\Session\SessionInterface;

class Auth
{
    /** Hash acak; menyamakan waktu respons login saat email tidak terdaftar. */
    private const DUMMY_HASH = '$2y$12$.eJhg/oM4saoQRw4r6wu/.ELNbZOl5G8nNublNpxZRGV9BBAlhi1K';

    private ?object $account = null;
    private bool $resolved   = false;

    public function __construct(private AccountModel $accounts, private SessionInterface $session)
    {
    }

    /**
     * Memeriksa email dan password tanpa memulai sesi.
     */
    public function verify(string $email, string $password): ?object
    {
        $account = $this->accounts->findByEmail($email);
        $valid   = password_verify($password, $account->password ?? self::DUMMY_HASH);

        return $account !== null && $valid ? $account : null;
    }

    public function login(object $account): void
    {
        $this->session->regenerate(true);
        $this->remember($account);
    }

    public function logout(): void
    {
        $this->account  = null;
        $this->resolved = true;
        $this->session->destroy();
    }

    /**
     * Memuat ulang akun setelah profil berubah, sekaligus menjaga sesi ini tetap
     * aktif ketika password diganti. Sesi lain otomatis keluar.
     */
    public function refresh(): void
    {
        $account = $this->accounts->find((string) $this->session->get('account_id'));

        if ($account !== null) {
            $this->remember($account);
        }
    }

    public function user(): ?object
    {
        if ($this->resolved) {
            return $this->account;
        }

        $this->resolved = true;
        $id             = $this->session->get('account_id');

        if ($id === null) {
            return null;
        }

        $account = $this->accounts->find((string) $id);

        if ($account !== null && hash_equals($this->fingerprint($account), (string) $this->session->get('account_key'))) {
            $this->account = $account;
        }

        return $this->account;
    }

    public function isAdmin(): bool
    {
        return $this->user()?->role === 'admin';
    }

    private function remember(object $account): void
    {
        $this->session->set(['account_id' => $account->id, 'account_key' => $this->fingerprint($account)]);
        $this->account  = $account;
        $this->resolved = true;
    }

    private function fingerprint(object $account): string
    {
        return hash('sha256', $account->id . $account->password);
    }
}
