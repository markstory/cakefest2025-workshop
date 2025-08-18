<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * IssuesLabelsFixture
 */
class IssuesLabelsFixture extends TestFixture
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
                'label_id' => 1,
                'created' => '2025-08-18 03:43:41',
                'modified' => '2025-08-18 03:43:41',
            ],
        ];
        parent::init();
    }
}
