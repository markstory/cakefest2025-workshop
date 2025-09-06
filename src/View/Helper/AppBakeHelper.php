<?php
declare(strict_types=1);

namespace App\View\Helper;

use Cake\ORM\Table;
use Cake\View\Helper;
use Cake\View\View;

/**
 * AppBake helper
 */
class AppBakeHelper extends Helper
{
    /**
     * Default configuration.
     *
     * @var array<string, mixed>
     */
    protected array $_defaultConfig = [];

    public function templateViewData(Table $table, array $associations): array
    {
        // TODO define enums?
        $fields = $table->bakeConfig('view', 'fields');

        $immediateAssociations = $associations['BelongsTo'];
        $associationFields = collection($fields)
            ->map(function ($field) use ($immediateAssociations) {
                foreach ($immediateAssociations as $details) {
                    if ($field === $details['foreignKey']) {
                        return [$field => $details];
                    }
                }
            })
            ->filter()
            ->reduce(function ($fields, $value) {
                return $fields + $value;
            }, []);

        $associationCollection = $table->associations();
        foreach ($associations as $type => $details) {
            foreach ($details as $alias => $info) {
                $assoc = $associationCollection->get($alias);
                $target = $assoc->getTarget();
                if (method_exists($target, 'bakeConfig')) {
                    $relatedFields = $target->bakeConfig('view', 'relatedFields')
                        ?? $target->bakeConfig('index', 'fields');
                    $associations[$type][$alias]['fields'] = $relatedFields;
                }
            }
        }

        return [
            'fields' => $fields,
            'displayAssociations' => $table->bakeConfig('view', 'displayAssociations'),
            'associationFields' => $associationFields,
            'associations' => $associations,
        ];
    }

    public function templateIndexData(Table $table, int $takeFields, array $filterTypes = ['binary']): array
    {
        /** @var \Cake\Database\Schema\TableSchema $schema */
        $schema = $table->getSchema();
        $indexFields = $table->bakeConfig('index', 'fields') ?? $schema->columns();
        $fields = collection($indexFields)
            ->filter(function ($field) use ($schema, $filterTypes) {
                return !in_array($schema->getColumnType($field), $filterTypes);
            });

        if (isset($table) && $table->hasBehavior('Tree')) {
            $fields = $fields->reject(function ($field) {
                return $field === 'lft' || $field === 'rght';
            });
        }

        if (!empty($takeFields)) {
            $fields = $fields->take((int)$takeFields);
        }

        return $fields->toArray();
    }
}
