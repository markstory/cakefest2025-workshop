<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Model\Enum\AppColors;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Labels Model
 *
 * @property \App\Model\Table\OrganizationsTable&\Cake\ORM\Association\BelongsTo $Organizations
 * @property \App\Model\Table\IssuesTable&\Cake\ORM\Association\BelongsToMany $Issues
 *
 * @method \App\Model\Entity\Label newEmptyEntity()
 * @method \App\Model\Entity\Label newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Label> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Label get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Label findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Label patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Label> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Label|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Label saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Label>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Label>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Label>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Label> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Label>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Label>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Label>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Label> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LabelsTable extends Table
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

        $this->setTable('labels');

        $this->setDisplayField('title');

        $this->setPrimaryKey('id');
        $this->getSchema()->setColumnType('color', \Cake\Database\Type\EnumType::from(AppColors::class));

        $this->addBehavior('Timestamp');
        $this->addBehavior('Sluggable', [
            'label' => ['title'],
            'scopeFields' => ['organization_id'],
        ]);

        $this->belongsTo('Organizations', [
            'foreignKey' => 'organization_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsToMany('Issues', [
            'foreignKey' => 'label_id',
            'targetForeignKey' => 'issue_id',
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
            ->integer('organization_id')
            ->notEmptyString('organization_id');

        $validator
            ->scalar('slug')
            ->notEmptyString('slug');

        $validator
            ->scalar('color')
            ->allowEmptyString('color');

        $validator
            ->scalar('title')
            ->maxLength('title', 255)
            ->allowEmptyString('title');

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
        $rules->add($rules->existsIn(['organization_id'], 'Organizations'), ['errorField' => 'organization_id']);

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
                return ['organization_id', 'title', 'color', 'created', 'modified'];
            }
            if ($key === 'relatedFields') {
                return [
                    'color',
                    'title',
                    'created',
                ];
            }
        }
        if ($template === 'index') {
            if ($key === 'fields') {
                return ['organization_id', 'title', 'color', 'created', 'modified'];
            }
        }

        return null;
    }
}
