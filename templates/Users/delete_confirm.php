<?php
declare(strict_types=1);
/**
 * A deletion confirmation dialog for User records.
 *
 * @var App\Model\Entity\User $user The record being deleted
 * @var \Cake\View\View $this
 */
echo $this->element('components/confirm-dialog', [
    'target' => ['action' => 'delete', $user->id],
    'title' => 'Are you sure?',
    'description' => 'This will also delete dependent records if they exist.',
]);