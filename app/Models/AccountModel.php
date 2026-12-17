<?php

namespace App\Models;

class AccountModel extends UuidModel
{
    protected $table          = 'accounts';
    protected $useSoftDeletes = true;
    protected $allowedFields  = ['full_name', 'email', 'phone', 'photo', 'password', 'role'];

    public function findByEmail(string $email): ?object
    {
        return $this->where('email', mb_strtolower(trim($email)))->first();
    }

    public function emailTaken(string $email, ?string $ignoreId = null): bool
    {
        $account = $this->findByEmail($email);

        return $account !== null && $account->id !== $ignoreId;
    }

    /**
     * Menyeragamkan nomor telepon ke format 62xxx. Mengembalikan null bila tidak valid.
     */
    public static function normalizePhone(string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return preg_match('/^62[1-9]\d{7,12}$/', $digits) === 1 ? $digits : null;
    }
}
