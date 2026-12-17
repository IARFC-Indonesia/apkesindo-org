<?php

namespace App\Models;

class SettingModel extends UuidModel
{
    protected $table         = 'settings';
    protected $allowedFields = ['group_name', 'name', 'label', 'hint', 'type', 'value', 'sort_order'];

    /**
     * @return array<string, list<object>> Dikelompokkan per group_name sesuai urutan tampil.
     */
    public function grouped(): array
    {
        $groups = [];

        foreach ($this->orderBy('sort_order')->findAll() as $setting) {
            $groups[$setting->group_name][] = $setting;
        }

        return $groups;
    }
}
