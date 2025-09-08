<?php
declare(strict_types=1);
/**
 * A deletion confirmation dialog for Label records.
 *
 * @var App\Model\Entity\Label $label The record being deleted
 * @var \Cake\View\View $this
 */
echo $this->element('components/confirm-dialog', [
    'target' => ['action' => 'delete', $label->slug],
    'title' => 'Are you sure?',
    'description' => 'This will also delete dependent records if they exist.',
]);