<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Model\Enum\IssueActivityTypes;
use Cake\Database\Type\EnumType;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * IssueActivities Model
 *
 * @property \App\Model\Table\IssuesTable&\Cake\ORM\Association\BelongsTo $Issues
 *
 * @method \App\Model\Entity\IssueActivity newEmptyEntity()
 * @method \App\Model\Entity\IssueActivity newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\IssueActivity> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\IssueActivity get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\IssueActivity findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\IssueActivity patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\IssueActivity> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\IssueActivity|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\IssueActivity saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\IssueActivity>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IssueActivity>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IssueActivity>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IssueActivity> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IssueActivity>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IssueActivity>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IssueActivity>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IssueActivity> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class IssueActivitiesTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('issue_activities');

        $this->setDisplayField('activity_type');

        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Issues', [
            'foreignKey' => 'issue_id',
            'joinType' => 'INNER',
        ]);
        $this->getSchema()->setColumnType('activity_type', EnumType::from(IssueActivityTypes::class));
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
            ->integer('issue_id')
            ->notEmptyString('issue_id');

        $validator
            ->scalar('activity_type')
            ->requirePresence('activity_type', 'create')
            ->notEmptyString('activity_type');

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
        $rules->add($rules->existsIn(['issue_id'], 'Issues'), ['errorField' => 'issue_id']);

        return $rules;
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
        if ($template === 'view') {
            if ($key === 'fields') {
                return ['issue_id', 'activity_type', 'created', 'modified', 'issue'];
            }
            if ($key === 'relatedFields') {
                return [
                    'activity_type',
                    'created',
                ];
            }
        }
        if ($template === 'index') {
            if ($key === 'fields') {
                return ['issue_id', 'activity_type', 'created', 'modified', 'issue'];
            }
        }

        return null;
    }
}
