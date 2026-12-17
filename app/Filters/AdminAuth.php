<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (service('auth')->isAdmin()) {
            return null;
        }

        if ($request->isAJAX()) {
            return service('response')->setStatusCode(401)->setJSON(['error' => ['message' => 'Sesi berakhir. Silakan login kembali.']]);
        }

        if ($request->is('get')) {
            session()->set('intended_url', current_url());
        }

        return redirect()->to('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Halaman admin tidak boleh tersimpan di cache browser.
        $response->setHeader('Cache-Control', 'no-store, private');
    }
}
