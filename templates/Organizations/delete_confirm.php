<?php
declare(strict_types=1);
/**
 * A deletion confirmation dialog for Organization records.
 *
 * @var App\Model\Entity\Organization $organization The record being deleted
 * @var \Cake\View\View $this
 */
echo $this->element('components/confirm-dialog', [
    'target' => ['action' => 'delete', $organization->slug],
    'title' => 'Are you sure?',
    'description' => 'This will also delete dependent records if they exist.',
]);