<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RedirectResponse;

abstract class BaseController extends Controller
{
    /**
     * Kembali ke form dengan input lama dan pesan kesalahan per kolom.
     *
     * @param array<string, string> $errors
     */
    protected function backWithErrors(array $errors): RedirectResponse
    {
        return redirect()->back()->withInput()
            ->with('errors', $errors)
            ->with('error', 'Data belum tersimpan. Periksa kembali isian yang ditandai.');
    }
}
