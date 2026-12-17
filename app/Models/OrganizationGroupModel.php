<?php

namespace App\Models;

use App\Libraries\Uuid;

class OrganizationGroupModel extends UuidModel
{
    use SortableTrait;

    protected $table         = 'organization_groups';
    protected $allowedFields = ['name', 'cards_per_row', 'sort_order'];

    /**
     * @return list<object> Semua kelompok sesuai urutan tampil. Kolom positions berisi jabatan, dan members tiap jabatan berupa array.
     */
    public function withPositions(): array
    {
        $positions = [];

        foreach ((new OrganizationPositionModel())->sorted()->findAll() as $position) {
            $position->members                = OrganizationPositionModel::splitMembers($position->members);
            $positions[$position->group_id][] = $position;
        }

        $groups = $this->sorted()->findAll();

        foreach ($groups as $group) {
            $group->positions = $positions[$group->id] ?? [];
        }

        return $groups;
    }

    public function nameTaken(string $name, ?string $ignoreId = null): bool
    {
        $group = $this->where('name', $name)->first();

        return $group !== null && $group->id !== $ignoreId;
    }

    public function hasPositions(string $id): bool
    {
        return (new OrganizationPositionModel())->where('group_id', Uuid::toSql($id))->countAllResults() > 0;
    }
}
