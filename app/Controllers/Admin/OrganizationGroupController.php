<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrganizationGroupModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Kelompok jabatan. Daftarnya tampil bersama jabatan di OrganizationController::index().
 */
class OrganizationGroupController extends BaseController
{
    public function create(): string
    {
        return view('admin/organization/group_form', ['title' => 'Tambah Kelompok', 'group' => null]);
    }

    public function store(): RedirectResponse
    {
        return $this->save(null);
    }

    public function edit(string $id): string
    {
        return view('admin/organization/group_form', ['title' => 'Edit Kelompok', 'group' => $this->findOrFail($id)]);
    }

    public function update(string $id): RedirectResponse
    {
        return $this->save($this->findOrFail($id));
    }

    public function move(string $id): RedirectResponse
    {
        (new OrganizationGroupModel())->move($this->findOrFail($id)->id, $this->request->getPost('direction') === 'up');

        return redirect()->to('admin/organization');
    }

    public function delete(string $id): RedirectResponse
    {
        $group = $this->findOrFail($id);
        $model = new OrganizationGroupModel();

        if ($model->hasPositions($group->id)) {
            return redirect()->to('admin/organization')->with('error', "Kelompok \"{$group->name}\" masih berisi jabatan. Pindahkan atau hapus jabatannya dulu.");
        }

        $model->delete($group->id);

        return redirect()->to('admin/organization')->with('success', "Kelompok \"{$group->name}\" dihapus.");
    }

    private function findOrFail(string $id): object
    {
        return (new OrganizationGroupModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function save(?object $group): RedirectResponse
    {
        $rules = [
            'name'          => ['label' => 'Nama kelompok', 'rules' => 'required|max_length[100]'],
            'cards_per_row' => ['label' => 'Kartu per baris', 'rules' => 'required|in_list[2,3]'],
        ];

        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $model = new OrganizationGroupModel();
        $input = $this->validator->getValidated();
        $data  = ['name' => trim($input['name']), 'cards_per_row' => (int) $input['cards_per_row']];

        if ($model->nameTaken($data['name'], $group?->id)) {
            return $this->backWithErrors(['name' => 'Nama kelompok sudah dipakai.']);
        }

        if ($group === null) {
            $model->insert($data + ['sort_order' => $model->nextSortOrder()]);
        } else {
            $model->update($group->id, $data);
        }

        return redirect()->to('admin/organization')->with('success', "Kelompok \"{$data['name']}\" tersimpan.");
    }
}
