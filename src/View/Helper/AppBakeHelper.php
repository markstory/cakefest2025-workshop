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

    public function getViewFieldsData(Table $table, array $associations): array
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
                    $associations[$type][$alias]['fields'] = $assoc->getTarget()->bakeConfig('view', 'fields');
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
}
