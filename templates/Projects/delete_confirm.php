<?php
declare(strict_types=1);
/**
 * A deletion confirmation dialog for Project records.
 *
 * @var App\Model\Entity\Project $project The record being deleted
 * @var \Cake\View\View $this
 */
echo $this->element('components/confirm-dialog', [
    'target' => ['action' => 'delete', 'id' => $project->id],
    'title' => 'Are you sure?',
    'description' => 'This will also delete dependent records if they exist.',
]);