<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * IssueActivitiesFixture
 */
class IssueActivitiesFixture extends TestFixture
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
                'issue_id' => 1,
                'activity_type' => 'Lorem ipsum dolor sit amet',
                'created' => '2025-08-18 03:43:41',
                'modified' => '2025-08-18 03:43:41',
            ],
        ];
        parent::init();
    }
}
