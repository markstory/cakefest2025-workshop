<?php
declare(strict_types=1);

namespace App\Model\Enum;

use Cake\Database\Type\EnumLabelInterface;
use Cake\Utility\Inflector;

/**
 * IssueActivityTypes Enum
 */
enum IssueActivityTypes: string implements EnumLabelInterface
{
    case AssignedUserChanged = 'assigned_user_changed';
    case DescriptionChanged = 'description_changed';
    case TitleChanged = 'title_changed';
    case LabelsChanged = 'labels_changed';

    /**
     * @return string
     */
    public function label(): string
    {
        return Inflector::humanize(Inflector::underscore($this->name));
    }
}
