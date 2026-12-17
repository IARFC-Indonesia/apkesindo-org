<?php

use App\Models\OrganizationPositionModel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class OrganizationMembersTest extends CIUnitTestCase
{
    public function testSplitsOneNamePerLine(): void
    {
        $this->assertSame(
            ['Budi, S.E., M.M.', 'Siti, Ph.D.*'],
            OrganizationPositionModel::splitMembers("  Budi, S.E., M.M. \r\n\r\n   \nSiti, Ph.D.*\n"),
        );
    }

    public function testEmptyTextHasNoMembers(): void
    {
        $this->assertSame([], OrganizationPositionModel::splitMembers(" \n "));
    }
}
