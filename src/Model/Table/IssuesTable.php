<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Model\Entity\IssueActivity;
use App\Model\Enum\IssueActivityTypes;
use ArrayObject;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Issues Model
 *
 * @property \App\Model\Table\ProjectsTable&\Cake\ORM\Association\BelongsTo $Projects
 * @property \App\Model\Table\IssueActivitiesTable&\Cake\ORM\Association\HasMany $IssueActivities
 * @property \App\Model\Table\IssueCommentsTable&\Cake\ORM\Association\HasMany $IssueComments
 * @property \App\Model\Table\LabelsTable&\Cake\ORM\Association\BelongsToMany $Labels
 *
 * @method \App\Model\Entity\Issue newEmptyEntity()
 * @method \App\Model\Entity\Issue newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Issue> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Issue get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Issue findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Issue patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Issue> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Issue|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Issue saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Issue>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Issue>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Issue>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Issue> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Issue>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Issue>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Issue>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Issue> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class IssuesTable extends Table
{
    protected array $changes = [];
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('issues');

        $this->setDisplayField('title');

        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        $this->addBehavior('Sluggable', [
            'label' => ['title'],
        ]);

        $this->belongsTo('Projects', [
            'foreignKey' => 'project_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('IssueActivities', [
            'foreignKey' => 'issue_id',
        ]);
        $this->hasMany('IssueComments', [
            'foreignKey' => 'issue_id',
        ]);
        $this->belongsToMany('Labels', [
            'foreignKey' => 'issue_id',
            'targetForeignKey' => 'label_id',
            'joinTable' => 'issues_labels',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('project_id')
            ->notEmptyString('project_id');

        $validator
            ->integer('assigned_user_id')
            ->allowEmptyString('assigned_user_id');

        $validator
            ->scalar('slug')
            ->notEmptyString('slug');

        $validator
            ->scalar('title')
            ->allowEmptyString('title');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['project_id', 'slug']), ['errorField' => 'project_id']);
        $rules->add($rules->existsIn(['project_id'], 'Projects'), ['errorField' => 'project_id']);

        return $rules;
    }

    public function beforeSave(EventInterface $event, EntityInterface $entity, ArrayObject $options): void
    {
        $this->changes = [];
        if ($entity->isDirty('labels')) {
            $original = $entity->getOriginal('labels', allowFallback: true);
            $originalIds = collection($original)->sortBy('id')->extract('id')->toList();
            $currentIds = collection($entity->labels)->sortBy('id')->extract('id')->toList();
            if ($originalIds != $currentIds) {
                $from = collection($original)->extract('title')->toList();
                $to = collection($entity->labels)->extract('title')->toList();
                $this->changes[] = IssueActivity::make(
                    issueId: $entity->id,
                    type: IssueActivityTypes::LabelsChanged,
                    description: 'Labels changed from (' . implode(', ', $from) . ') to (' . implode(', ', $to) . ')',
                );
            }
        }
        $simpleFields = [
            'title' => IssueActivityTypes::TitleChanged,
            'description' => IssueActivityTypes::DescriptionChanged,
            'assigned_user_id' => IssueActivityTypes::AssignedUserChanged,
        ];
        foreach ($simpleFields as $field => $type) {
            if ($entity->isDirty($field)) {
                $from = $entity->getOriginal($field, allowFallback: true);
                $to = $entity->{$field};
                $this->changes[] = IssueActivity::make(
                    issueId: $entity->id,
                    type: $type,
                    description: ucfirst($field) . " changed from ({$from}) to ({$to})",
                );
            }
        }
    }

    public function afterSave(EventInterface $event, EntityInterface $entity, ArrayObject $options): void
    {
        if ($this->changes) {
            $this->IssueActivities->saveMany($this->changes);
        }
    }

    /**
     * Returns the configuration for this table.
     *
     * @param string $template The view name being generated.
     * @param string $key The config key to get.
     * @return mixed
     */
    public function bakeConfig(string $template, string $key): mixed
    {
        if ($template === 'controller') {
            if ($key === 'actions') {
                return ['index', 'add', 'edit', 'view', 'delete', 'stream'];
            }
        }
        if ($template === 'view') {
            if ($key === 'fields') {
                return [
                    'project_id',
                    'assigned_user_id',
                    'title',
                    'description',
                    'created',
                    'modified',
                    'issue_activities',
                    'issue_comments',
                    'labels',
                ];
            }
            if ($key === 'relatedFields') {
                return [
                    'title',
                    'description',
                    'created',
                ];
            }
            if ($key === 'displayAssociations') {
                // Associations names to be displayed in 'related' tables.
                return [
                    'Labels',
                ];
            }
            if ($key === 'footerElements') {
                return [
                    'element' => 'components/issue-stream',
                ];
            }
        }
        if ($template === 'index') {
            if ($key === 'fields') {
                return [
                    'title',
                    'project_id',
                    'created',
                    'modified',
                ];
            }
        }

        return null;
    }
}
