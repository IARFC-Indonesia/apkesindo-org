<?php

namespace App\Models;

/**
 * Urutan tampil lewat kolom sort_order.
 *
 * Semua method menghormati where() yang dipasang sebelumnya, misalnya untuk mengurutkan dalam satu kelompok saja.
 */
trait SortableTrait
{
    public function sorted(): static
    {
        return $this->orderBy('sort_order')->orderBy('id');
    }

    public function nextSortOrder(): int
    {
        $last = $this->orderBy('sort_order', 'DESC')->first();

        return $last === null ? 1 : (int) $last->sort_order + 1;
    }

    /**
     * Menukar posisi dengan data di atas atau di bawahnya. Tidak berbuat apa-apa di ujung daftar.
     */
    public function move(string $id, bool $up): void
    {
        $ids    = array_column($this->sorted()->findAll(), 'id');
        $index  = array_search($id, $ids, true);
        $target = $up ? $index - 1 : $index + 1;

        if ($index === false || ! isset($ids[$target])) {
            return;
        }

        [$ids[$index], $ids[$target]] = [$ids[$target], $ids[$index]];

        $this->db->transStart();

        foreach ($ids as $i => $sortedId) {
            $this->update($sortedId, ['sort_order' => $i + 1]);
        }

        $this->db->transComplete();
    }
}
