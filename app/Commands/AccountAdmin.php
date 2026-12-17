<?php

namespace App\Commands;

use App\Models\AccountModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class AccountAdmin extends BaseCommand
{
    protected $group       = 'Apkesindo';
    protected $name        = 'account:admin';
    protected $description = 'Membuat akun admin, atau mengganti password bila email sudah terdaftar.';
    protected $usage       = 'account:admin [email] [nama lengkap]';

    public function run(array $params)
    {
        $model = new AccountModel();
        $email = mb_strtolower(trim($params[0] ?? CLI::prompt('Email')));

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            CLI::error('Email tidak valid.');

            return EXIT_ERROR;
        }

        $account  = $model->findByEmail($email);
        $name     = $account->full_name ?? trim($params[1] ?? CLI::prompt('Nama lengkap'));
        $password = CLI::prompt('Password baru (8-72 karakter)');

        if ($name === '' || mb_strlen($password) < 8 || strlen($password) > 72) {
            CLI::error('Nama wajib diisi dan password harus 8-72 karakter.');

            return EXIT_ERROR;
        }

        $data = ['password' => password_hash($password, PASSWORD_DEFAULT), 'role' => 'admin'];

        if ($account === null) {
            $model->insert($data + ['full_name' => $name, 'email' => $email]);
            CLI::write('Akun admin dibuat. Silakan login di ' . site_url('login'), 'green');
        } else {
            $model->update($account->id, $data);
            CLI::write('Password diganti dan akun dijadikan admin.', 'green');
        }

        return EXIT_SUCCESS;
    }
}
