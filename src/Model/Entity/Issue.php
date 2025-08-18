<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Issue Entity
 *
 * @property int $id
 * @property int $project_id
 * @property int|null $assigned_user_id
 * @property string $slug
 * @property string|null $title
 * @property string|null $description
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Project $project
 * @property \App\Model\Entity\IssueActivity[] $issue_activities
 * @property \App\Model\Entity\IssueComment[] $issue_comments
 * @property \App\Model\Entity\Label[] $labels
 */
class Issue extends Entity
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
        'project_id' => true,
        'assigned_user_id' => true,
        'slug' => true,
        'title' => true,
        'description' => true,
        'created' => true,
        'modified' => true,
        'project' => true,
        'issue_activities' => true,
        'issue_comments' => true,
        'labels' => true,
    ];
}
