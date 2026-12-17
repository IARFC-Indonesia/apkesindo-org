<?php

use App\Libraries\Uuid;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class UuidTest extends CIUnitTestCase
{
    public function testGeneratesOrderedVersion7(): void
    {
        $ids    = array_map(static fn () => Uuid::v7(), range(1, 200));
        $sorted = $ids;
        sort($sorted);

        $this->assertSame($sorted, $ids);
        $this->assertCount(200, array_unique($ids));
        $this->assertSame('7', $ids[0][14]);
    }

    public function testBinaryRoundTrip(): void
    {
        $uuid = Uuid::v7();
        $hex  = substr((string) Uuid::toSql($uuid), 2);

        $this->assertSame(16, strlen(hex2bin($hex)));
        $this->assertSame($uuid, Uuid::fromBinary(hex2bin($hex)));
    }

    public function testRejectsInvalidValueBeforeItReachesSql(): void
    {
        $this->expectException(InvalidArgumentException::class);
        Uuid::toSql("1' OR 1=1");
    }
}
