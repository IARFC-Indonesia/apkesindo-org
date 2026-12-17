<?php

namespace App\Models;

use App\Casts\UuidCast;
use App\Libraries\Uuid;
use CodeIgniter\Database\RawSql;
use CodeIgniter\Model;

/**
 * Model dasar dengan primary key UUIDv7 BINARY(16).
 *
 * find(), update(), delete(), dan insert() menerima serta mengembalikan UUID string.
 * Untuk where() pada kolom UUID gunakan Uuid::toSql().
 */
abstract class UuidModel extends Model
{
    protected $useAutoIncrement = false;
    protected $returnType       = 'object';
    protected $useTimestamps    = true;
    protected array $casts      = ['id' => 'uuid'];
    protected array $castHandlers = ['uuid' => UuidCast::class];

    protected function doFind(bool $singleton, $id = null)
    {
        if ($singleton && ! Uuid::isValid((string) $id)) {
            return null;
        }

        return parent::doFind($singleton, $this->toKey($id));
    }

    protected function doInsert(array $row)
    {
        $uuid                   = Uuid::v7();
        $row[$this->primaryKey] = Uuid::toSql($uuid);

        $result = parent::doInsert($row);

        if ($result) {
            $this->insertID = $uuid;
        }

        return $result;
    }

    protected function doUpdate($id = null, $row = null): bool
    {
        return parent::doUpdate($this->toKey($id), $row);
    }

    protected function doDelete($id = null, bool $purge = false)
    {
        return parent::doDelete($this->toKey($id), $purge);
    }

    private function toKey(mixed $id): mixed
    {
        if (is_array($id)) {
            return array_map($this->toKey(...), $id);
        }

        return $id === null || $id instanceof RawSql ? $id : Uuid::toSql((string) $id);
    }

    /**
     * Membuat slug unik di antara data yang belum dihapus.
     */
    public function uniqueSlug(string $text, ?string $ignoreId = null): string
    {
        helper(['url', 'text']);
        $base = rtrim(substr(url_title(convert_accented_characters($text), '-', true), 0, 170), '-') ?: 'tanpa-judul';
        $slug = $base;

        for ($i = 2; $this->slugExists($slug, $ignoreId); $i++) {
            $slug = $base . '-' . $i;
        }

        return $slug;
    }

    private function slugExists(string $slug, ?string $ignoreId): bool
    {
        $builder = $this->db->table($this->table)->where('slug', $slug);

        if ($this->useSoftDeletes) {
            $builder->where('deleted_at');
        }
        if ($ignoreId !== null) {
            $builder->where('id !=', Uuid::toSql($ignoreId));
        }

        return $builder->countAllResults() > 0;
    }
}
