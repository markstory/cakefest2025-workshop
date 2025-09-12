<?php
declare(strict_types=1);

use Migrations\BaseMigration;
use Migrations\Db\Table\Index;

class Initial extends BaseMigration
{
    /**
     * Up Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-up-method
     * @return void
     */
    public function up(): void
    {
        $this->table('issue_activities')
            ->addColumn('issue_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('activity_type', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('issue_comments')
            ->addColumn('issue_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('user_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('description', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('issues')
            ->addColumn('project_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('assigned_user_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('slug', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('title', 'string', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('description', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'project_id',
                        'slug',
                    ])
                    ->setName('sqlite_autoindex_issues_1')
                    ->setType('unique')
            )
            ->create();

        $this->table('issues_labels')
            ->addColumn('issue_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('label_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('labels')
            ->addColumn('organization_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('slug', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('color', 'string', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('organization_members')
            ->addColumn('organization_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('user_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('role', 'string', [
                'default' => 'member',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'organization_id',
                        'user_id',
                    ])
                    ->setName('sqlite_autoindex_organization_members_1')
                    ->setType('unique')
            )
            ->create();

        $this->table('organizations')
            ->addColumn('slug', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('slug')
                    ->setName('sqlite_autoindex_organizations_1')
                    ->setType('unique')
            )
            ->create();

        $this->table('projects')
            ->addColumn('organization_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('slug', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index([
                        'organization_id',
                        'slug',
                    ])
                    ->setName('sqlite_autoindex_projects_1')
                    ->setType('unique')
            )
            ->create();

        $this->table('users')
            ->addColumn('email', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('email_verified', 'boolean', [
                'default' => true,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('password', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('last_active', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('email')
                    ->setName('sqlite_autoindex_users_1')
                    ->setType('unique')
            )
            ->create();

        $this->table('issue_activities')
            ->addForeignKey(
                $this->foreignKey('issue_id')
                    ->setReferencedTable('issues')
                    ->setReferencedColumns('id')
                    ->setOnDelete('CASCADE')
                    ->setOnUpdate('NO_ACTION')
                    ->setName('issue_id_0_fk')
            )
            ->update();

        $this->table('issue_comments')
            ->addForeignKey(
                $this->foreignKey('issue_id')
                    ->setReferencedTable('issues')
                    ->setReferencedColumns('id')
                    ->setOnDelete('CASCADE')
                    ->setOnUpdate('NO_ACTION')
                    ->setName('issue_id_0_fk')
            )
            ->update();

        $this->table('issues')
            ->addForeignKey(
                $this->foreignKey('project_id')
                    ->setReferencedTable('projects')
                    ->setReferencedColumns('id')
                    ->setOnDelete('CASCADE')
                    ->setOnUpdate('NO_ACTION')
                    ->setName('project_id_0_fk')
            )
            ->update();

        $this->table('issues_labels')
            ->addForeignKey(
                $this->foreignKey('issue_id')
                    ->setReferencedTable('issues')
                    ->setReferencedColumns('id')
                    ->setOnDelete('CASCADE')
                    ->setOnUpdate('NO_ACTION')
                    ->setName('issue_id_0_fk')
            )
            ->addForeignKey(
                $this->foreignKey('label_id')
                    ->setReferencedTable('labels')
                    ->setReferencedColumns('id')
                    ->setOnDelete('CASCADE')
                    ->setOnUpdate('NO_ACTION')
                    ->setName('label_id_1_fk')
            )
            ->addIndex(
                $this->index(['issue_id', 'label_id'])
                    ->setName('issues_labels_uniq')
                    ->setType(Index::UNIQUE)
            )
            ->update();

        $this->table('labels')
            ->addForeignKey(
                $this->foreignKey('organization_id')
                    ->setReferencedTable('organizations')
                    ->setReferencedColumns('id')
                    ->setOnDelete('CASCADE')
                    ->setOnUpdate('NO_ACTION')
                    ->setName('organization_id_0_fk')
            )
            ->update();

        $this->table('organization_members')
            ->addForeignKey(
                $this->foreignKey('organization_id')
                    ->setReferencedTable('organizations')
                    ->setReferencedColumns('id')
                    ->setOnDelete('CASCADE')
                    ->setOnUpdate('NO_ACTION')
                    ->setName('organization_id_0_fk')
            )
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setOnDelete('CASCADE')
                    ->setOnUpdate('NO_ACTION')
                    ->setName('user_id_1_fk')
            )
            ->update();

        $this->table('projects')
            ->addForeignKey(
                $this->foreignKey('organization_id')
                    ->setReferencedTable('organizations')
                    ->setReferencedColumns('id')
                    ->setOnDelete('CASCADE')
                    ->setOnUpdate('NO_ACTION')
                    ->setName('organization_id_0_fk')
            )
            ->update();
    }

    /**
     * Down Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-down-method
     * @return void
     */
    public function down(): void
    {
        $this->table('issue_activities')
            ->dropForeignKey(
                'issue_id'
            )->save();

        $this->table('issue_comments')
            ->dropForeignKey(
                'issue_id'
            )->save();

        $this->table('issues')
            ->dropForeignKey(
                'project_id'
            )->save();

        $this->table('issues_labels')
            ->dropForeignKey(
                'issue_id'
            )
            ->dropForeignKey(
                'label_id'
            )->save();

        $this->table('labels')
            ->dropForeignKey(
                'organization_id'
            )->save();

        $this->table('organization_members')
            ->dropForeignKey(
                'organization_id'
            )
            ->dropForeignKey(
                'user_id'
            )->save();

        $this->table('projects')
            ->dropForeignKey(
                'organization_id'
            )->save();

        $this->table('issue_activities')->drop()->save();
        $this->table('issue_comments')->drop()->save();
        $this->table('issues')->drop()->save();
        $this->table('issues_labels')->drop()->save();
        $this->table('labels')->drop()->save();
        $this->table('organization_members')->drop()->save();
        $this->table('organizations')->drop()->save();
        $this->table('projects')->drop()->save();
        $this->table('users')->drop()->save();
    }
}
