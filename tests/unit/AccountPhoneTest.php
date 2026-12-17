<?php

use App\Models\AccountModel;
use CodeIgniter\Test\CIUnitTestCase;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * @internal
 */
final class AccountPhoneTest extends CIUnitTestCase
{
    #[DataProvider('phones')]
    public function testNormalizesTo62(string $input, ?string $expected): void
    {
        $this->assertSame($expected, AccountModel::normalizePhone($input));
    }

    public static function phones(): iterable
    {
        yield ['081234567890', '6281234567890'];
        yield ['+62 812-3456-7890', '6281234567890'];
        yield ['81234567890', '6281234567890'];
        yield ['0217654321', '62217654321'];
        yield ['123', null];
        yield ['6200000000000', null];
        yield ['+1 202 555 0100', null];
    }
}
