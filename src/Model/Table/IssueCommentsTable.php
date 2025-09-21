<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * IssueComments Model
 *
 * @property \App\Model\Table\IssuesTable&\Cake\ORM\Association\BelongsTo $Issues
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 *
 * @method \App\Model\Entity\IssueComment newEmptyEntity()
 * @method \App\Model\Entity\IssueComment newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\IssueComment> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\IssueComment get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\IssueComment findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\IssueComment patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\IssueComment> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\IssueComment|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\IssueComment saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\IssueComment>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IssueComment>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IssueComment>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IssueComment> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IssueComment>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IssueComment>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\IssueComment>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\IssueComment> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class IssueCommentsTable extends Table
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

        $this->setTable('issue_comments');

        $this->setDisplayField('id');

        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Issues', [
            'foreignKey' => 'issue_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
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
            ->integer('issue_id')
            ->notEmptyString('issue_id');

        $validator
            ->integer('user_id')
            ->notEmptyString('user_id');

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
        $rules->add($rules->existsIn(['issue_id'], 'Issues'), ['errorField' => 'issue_id']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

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
                return ['issue_id', 'user_id', 'description', 'created', 'modified', 'issue', 'user'];
            }
        }
        if ($template === 'index') {
            if ($key === 'fields') {
                return ['issue_id', 'user_id', 'description', 'created', 'modified', 'issue', 'user'];
            }
        }

        return null;
    }
}