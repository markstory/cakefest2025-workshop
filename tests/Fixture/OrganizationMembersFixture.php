<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * OrganizationMembersFixture
 */
class OrganizationMembersFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'organization_id' => 1,
                'user_id' => 1,
                'role' => 'Lorem ipsum dolor sit amet',
                'created' => '2025-08-18 03:43:41',
                'modified' => '2025-08-18 03:43:41',
            ],
        ];
        parent::init();
    }
}
