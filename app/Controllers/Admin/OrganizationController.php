<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Uuid;
use App\Models\OrganizationGroupModel;
use App\Models\OrganizationPositionModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class OrganizationController extends BaseController
{
    public function index(): string
    {
        return view('admin/organization/index', [
            'title'  => 'Struktur Organisasi',
            'groups' => (new OrganizationGroupModel())->withPositions(),
        ]);
    }

    public function create(): RedirectResponse|string
    {
        if ((new OrganizationGroupModel())->countAllResults() === 0) {
            return redirect()->to('admin/organization/groups/create')->with('error', 'Buat kelompok dulu sebelum menambah jabatan.');
        }

        return $this->form(null);
    }

    public function store(): RedirectResponse
    {
        return $this->save(null);
    }

    public function edit(string $id): string
    {
        return $this->form($this->findOrFail($id));
    }

    public function update(string $id): RedirectResponse
    {
        return $this->save($this->findOrFail($id));
    }

    public function move(string $id): RedirectResponse
    {
        $position = $this->findOrFail($id);

        (new OrganizationPositionModel())
            ->where('group_id', Uuid::toSql($position->group_id))
            ->move($position->id, $this->request->getPost('direction') === 'up');

        return redirect()->to('admin/organization');
    }

    public function delete(string $id): RedirectResponse
    {
        $position = $this->findOrFail($id);
        (new OrganizationPositionModel())->delete($position->id);

        return redirect()->to('admin/organization')->with('success', "Jabatan \"{$position->name}\" dihapus.");
    }

    private function findOrFail(string $id): object
    {
        return (new OrganizationPositionModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function form(?object $position): string
    {
        return view('admin/organization/form', [
            'title'    => $position === null ? 'Tambah Jabatan' : 'Edit Jabatan',
            'position' => $position,
            'groups'   => (new OrganizationGroupModel())->sorted()->findAll(),
        ]);
    }

    private function save(?object $position): RedirectResponse
    {
        $rules = [
            'group_id' => ['label' => 'Kelompok', 'rules' => 'required|max_length[36]'],
            'name'     => ['label' => 'Nama jabatan', 'rules' => 'required|max_length[100]'],
            'members'  => ['label' => 'Nama pengurus', 'rules' => 'required|max_length[5000]'],
        ];

        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $input = $this->validator->getValidated();
        $group = (new OrganizationGroupModel())->find($input['group_id']);

        if ($group === null) {
            return $this->backWithErrors(['group_id' => 'Kelompok tidak ditemukan.']);
        }

        $model = new OrganizationPositionModel();
        $data  = [
            'group_id' => $group->id,
            'name'     => trim($input['name']),
            'members'  => implode("\n", OrganizationPositionModel::splitMembers($input['members'])),
        ];

        // Jabatan baru atau yang pindah kelompok ditempatkan paling akhir.
        if ($position?->group_id !== $group->id) {
            $data['sort_order'] = $model->where('group_id', Uuid::toSql($group->id))->nextSortOrder();
        }

        if ($position === null) {
            $model->insert($data);
        } else {
            $model->update($position->id, $data);
        }

        return redirect()->to('admin/organization')->with('success', "Jabatan \"{$data['name']}\" tersimpan.");
    }
}
