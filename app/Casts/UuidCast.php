<?php

namespace App\Casts;

use App\Libraries\Uuid;
use CodeIgniter\Database\RawSql;
use CodeIgniter\DataCaster\Cast\BaseCast;

class UuidCast extends BaseCast
{
    public static function get(mixed $value, array $params = [], ?object $helper = null): string
    {
        return Uuid::fromBinary($value);
    }

    public static function set(mixed $value, array $params = [], ?object $helper = null): RawSql
    {
        return $value instanceof RawSql ? $value : Uuid::toSql($value);
    }
}
