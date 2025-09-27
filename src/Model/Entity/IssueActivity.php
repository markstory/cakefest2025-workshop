<?php
declare(strict_types=1);

namespace App\Model\Entity;

use App\Model\Enum\IssueActivityTypes;
use Cake\ORM\Entity;

/**
 * IssueActivity Entity
 *
 * @property int $id
 * @property int $issue_id
 * @property \App\Model\Enum\IssueActivityTypes $activity_type
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property string $description
 *
 * @property \App\Model\Entity\Issue $issue
 */
class IssueActivity extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'issue_id' => true,
        'activity_type' => true,
        'created' => true,
        'modified' => true,
        'description' => true,
        'issue' => true,
    ];

    public static function make(int $issueId, IssueActivityTypes $type, string $description = ''): self
    {
        return new self([
            'issue_id' => $issueId,
            'activity_type' => $type,
            'description' => $description,
        ]);
    }
}
