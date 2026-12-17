<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AccountModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class AccountController extends BaseController
{
    use AccountFormTrait;

    public function index(): string
    {
        $accounts = (new AccountModel())->orderBy('full_name');
        $search   = trim((string) $this->request->getGet('q'));

        if ($search !== '') {
            $accounts->groupStart()->like('full_name', $search)->orLike('email', $search)->orLike('phone', $search)->groupEnd();
        }

        return view('admin/accounts/index', [
            'title'    => 'Akun',
            'accounts' => $accounts->paginate(),
            'pager'    => $accounts->pager,
            'search'   => $search,
        ]);
    }

    public function create(): string
    {
        return view('admin/accounts/form', ['title' => 'Tambah Akun', 'account' => null]);
    }

    public function store(): RedirectResponse
    {
        return $this->save(null);
    }

    public function edit(string $id): RedirectResponse|string
    {
        if ($this->isSelf($id)) {
            return redirect()->to('admin/profile');
        }

        return view('admin/accounts/form', ['title' => 'Edit Akun', 'account' => $this->findOrFail($id)]);
    }

    public function update(string $id): RedirectResponse
    {
        // Akun sendiri hanya diubah lewat Edit Profil, sehingga admin tidak bisa mencabut perannya sendiri.
        if ($this->isSelf($id)) {
            return redirect()->to('admin/profile');
        }

        return $this->save($this->findOrFail($id));
    }

    public function delete(string $id): RedirectResponse
    {
        if ($this->isSelf($id)) {
            return redirect()->to('admin/accounts')->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $account = $this->findOrFail($id);
        (new AccountModel())->delete($account->id);

        return redirect()->to('admin/accounts')->with('success', "Akun \"{$account->full_name}\" dihapus.");
    }

    private function save(?object $account): RedirectResponse
    {
        $role = $this->request->getPost('role');

        if (! in_array($role, ['admin', 'user'], true)) {
            return $this->backWithErrors(['role' => 'Pilih peran akun.']);
        }

        $errors = $this->saveAccount($account, ['role' => $role]);

        return $errors === []
            ? redirect()->to('admin/accounts')->with('success', 'Akun tersimpan.')
            : $this->backWithErrors($errors);
    }

    private function isSelf(string $id): bool
    {
        return service('auth')->user()->id === $id;
    }

    private function findOrFail(string $id): object
    {
        return (new AccountModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }
}
