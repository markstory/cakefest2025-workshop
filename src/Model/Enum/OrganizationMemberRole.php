<?php
declare(strict_types=1);

namespace App\Model\Enum;

use Cake\Database\Type\EnumLabelInterface;
use Cake\Utility\Inflector;

/**
 * OrganizationMemberRole Enum
 */
enum OrganizationMemberRole: string implements EnumLabelInterface
{
    case Owner = 'owner';
    case Manager = 'manager';
    case Member = 'member';

    /**
     * @return string
     */
    public function label(): string
    {
        return Inflector::humanize(Inflector::underscore($this->name));
    }
}
