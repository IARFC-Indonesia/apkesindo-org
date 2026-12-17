<?php

namespace App\Models;

class OrganizationPositionModel extends UuidModel
{
    use SortableTrait;

    protected $table         = 'organization_positions';
    protected $allowedFields = ['group_id', 'name', 'members', 'sort_order'];
    protected array $casts   = ['id' => 'uuid', 'group_id' => 'uuid'];

    /**
     * @return list<string> Nama per baris tanpa spasi berlebih dan baris kosong.
     */
    public static function splitMembers(string $members): array
    {
        return array_values(array_filter(array_map(trim(...), preg_split('/\R/', $members)), static fn (string $name): bool => $name !== ''));
    }
}
