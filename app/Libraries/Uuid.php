<?php

namespace App\Libraries;

use CodeIgniter\Database\RawSql;
use InvalidArgumentException;
use Symfony\Component\Uid\Uuid as SymfonyUuid;

/**
 * UUIDv7 di aplikasi selalu berupa string (RFC 4122), di database selalu BINARY(16).
 */
final class Uuid
{
    public static function v7(): string
    {
        return SymfonyUuid::v7()->toRfc4122();
    }

    public static function isValid(string $uuid): bool
    {
        return SymfonyUuid::isValid($uuid);
    }

    public static function fromBinary(string $bytes): string
    {
        return SymfonyUuid::fromBinary($bytes)->toRfc4122();
    }

    /**
     * Literal heksadesimal untuk query builder, misalnya 0x0193... Byte mentah
     * tidak dipakai karena bukan teks utf8mb4 yang valid pada koneksi.
     */
    public static function toSql(string $uuid): RawSql
    {
        if (! self::isValid($uuid)) {
            throw new InvalidArgumentException('UUID tidak valid.');
        }

        return new RawSql('0x' . bin2hex(SymfonyUuid::fromString($uuid)->toBinary()));
    }
}
