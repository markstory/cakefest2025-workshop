<?php
declare(strict_types=1);

namespace App\Model\Enum;

use Cake\Database\Type\EnumLabelInterface;
use Cake\Utility\Inflector;

/**
 * AppColors Enum
 */
enum AppColors: string implements EnumLabelInterface
{
    case Red = 'red';
    case Orange = 'orange';
    case Amber = 'amber';
    case Yellow = 'yellow';
    case Lime = 'lime';
    case Green = 'green';
    case Emerald = 'emerald';
    case Teal = 'teal';
    case Cyan = 'cyan';
    case Blue = 'blue';
    case Indigo = 'indigo';
    case Violet = 'violet';
    case Purple = 'purple';
    case Fuchsia = 'fuchsia';
    case Pink = 'pink';
    case Rose = 'rose';
    case Slate = 'slate';
    case Gray = 'gray';
    case Zinc = 'zinc';

    /**
     * @return string
     */
    public function label(): string
    {
        return Inflector::humanize(Inflector::underscore($this->name));
    }

    public function tailwindName(): string
    {
        // XXX: comments are loadbearing, as tailwind scans source for class names.
        return match ($this) {
            // bg-red-200
            AppColors::Red => 'red-200',
            // bg-red-200
            AppColors::Orange => 'orange-200',
            // bg-amber-200
            AppColors::Amber => 'amber-200',
            // bg-yellow-200
            AppColors::Yellow => 'yellow-200',
            // bg-lime-200
            AppColors::Lime => 'lime-200',
            // bg-green-200
            AppColors::Green => 'green-200',
            // bg-emerald-200
            AppColors::Emerald => 'emerald-200',
            // bg-teal-200
            AppColors::Teal => 'teal-200',
            // bg-cyan-200
            AppColors::Cyan => 'cyan-200',
            // bg-blue-200
            AppColors::Blue => 'blue-200',
            // bg-indigo-400
            AppColors::Indigo => 'indigo-400',
            // bg-violet-400
            AppColors::Violet => 'violet-400',
            // bg-purple-300
            AppColors::Purple => 'purple-300',
            // bg-fuchsia-300
            AppColors::Fuchsia => 'fuchsia-300',
            // bg-pink-300
            AppColors::Pink => 'pink-300',
            // bg-rose-300
            AppColors::Rose => 'rose-300',
            // bg-slate-300
            AppColors::Slate => 'slate-300',
            // bg-gray-400
            AppColors::Gray => 'gray-400',
            // bg-zinc-500
            AppColors::Zinc => 'zinc-500',
        };
    }
}
