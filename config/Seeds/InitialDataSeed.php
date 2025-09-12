<?php
declare(strict_types=1);

use App\Model\Enum\OrganizationMemberRole;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\I18n\DateTime;
use Migrations\BaseSeed;

/**
 * InitialData seed.
 */
class InitialDataSeed extends BaseSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeds is available here:
     * https://book.cakephp.org/migrations/4/en/seeding.html
     *
     * @return void
     */
    public function run(): void
    {
        $hasher = new DefaultPasswordHasher();
        $now = DateTime::now()->getTimestamp();
        $users = [
            [
                'email' => 'mark@example.com',
                'email_verified' => 1,
                'password' => $hasher->hash('cakefest2025'),
                'name' => 'Mark',
                'created' => $now,
                'modified' => $now,
            ],
            [
                'email' => 'tina@example.com',
                'email_verified' => 1,
                'password' => $hasher->hash('cakefest2025'),
                'name' => 'Tina',
                'created' => $now,
                'modified' => $now,
            ],
        ];
        $this->table('users')
            ->insert($users)
            ->save();

        $organizations = [
            [
                'name' => 'Acme',
                'slug' => 'acme',
                'created' => $now,
                'modified' => $now,
            ],
        ];
        $this->table('organizations')
            ->insert($organizations)
            ->save();

        $organizationMembers = [
            [
                'user_id' => 1,
                'organization_id' => 1,
                'role' => OrganizationMemberRole::Owner->value,
                'created' => $now,
                'modified' => $now,
            ],
        ];
        $this->table('organization_members')
            ->insert($organizationMembers)
            ->save();

        $labels = [
            [
                'organization_id' => 1,
                'slug' => 'design',
                'title' => 'Design',
                'color' => 'red',
                'created' => $now,
                'modified' => $now,
            ],
            [
                'organization_id' => 1,
                'slug' => 'website',
                'title' => 'Website',
                'color' => 'blue',
                'created' => $now,
                'modified' => $now,
            ],
        ];
        $this->table('labels')
            ->insert($labels)
            ->save();

        $projects = [
            [
                'organization_id' => 1,
                'slug' => 'website-redesign',
                'name' => 'Website Redesign',
                'created' => $now,
                'modified' => $now,
            ],
            [
                'organization_id' => 1,
                'slug' => 'mobile-app',
                'name' => 'Mobile App',
                'created' => $now,
                'modified' => $now,
            ],
        ];
        $this->table('projects')
            ->insert($projects)
            ->save();

        $issues = [
            [
                'project_id' => 1,
                'title' => 'Pick colours',
                'slug' => 'pick-colours',
                'description' => 'Pick the colours for the website',
                'created' => $now,
                'modified' => $now,
            ],
            [
                'project_id' => 1,
                'title' => 'Design logo',
                'slug' => 'design-logo',
                'description' => 'Design the logo and branding',
                'created' => $now,
                'modified' => $now,
            ],
            [
                'project_id' => 1,
                'title' => 'design website',
                'slug' => 'design-website',
                'description' => 'Design a website!',
                'created' => $now,
                'modified' => $now,
            ],
            [
                'project_id' => 1,
                'title' => 'Create wireframes',
                'slug' => 'create-wireframes',
                'description' => 'Create wireframes for the new website',
                'created' => $now,
                'modified' => $now,
            ],
            [
                'project_id' => 1,
                'title' => 'Develop frontend',
                'slug' => 'develop-frontend',
                'description' => 'Develop the frontend of the website',
                'created' => $now,
                'modified' => $now,
            ],
            [
                'project_id' => 2,
                'title' => 'Design mobile app',
                'slug' => 'design-mobile-app',
                'description' => 'Design the mobile app',
                'created' => $now,
                'modified' => $now,
            ],
            [
                'project_id' => 2,
                'title' => 'Develop mobile app',
                'slug' => 'develop-mobile-app',
                'description' => 'Develop the mobile app',
                'created' => $now,
                'modified' => $now,
            ],
        ];
        $this->table('issues')
            ->insert($issues)
            ->save();

        $issuesLabels = [
            ['issue_id' => 1, 'label_id' => 1],
            ['issue_id' => 3, 'label_id' => 2],
            ['issue_id' => 2, 'label_id' => 1],
            ['issue_id' => 2, 'label_id' => 2],
            ['issue_id' => 3, 'label_id' => 1],
            ['issue_id' => 4, 'label_id' => 1],
            ['issue_id' => 5, 'label_id' => 2],
        ];
        $this->table('issues_labels')
            ->insert($issuesLabels)
            ->save();
    }
}
