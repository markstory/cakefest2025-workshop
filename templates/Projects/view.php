<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Project $project
 */
?>

<div class="pt-5">
    <div class="w-full">
        <div class="flex justify-between">
            <div class="flex gap-2 mb-3">
                <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Projects')]) ?>
                <h3 class="font-bold text-xl"><?= h($project->name) ?></h3>
            </div>
            <?= $this->element('components/drop-down', [
                'id' => 'project-view-action-menu',
                'label' => __('Actions'),
                'content' => function () use ($project) {
                    echo $this->Html->link(
                        __('Edit Project'),
                        ['action' => 'edit', $project->id],
                        ['class' => 'p-2 hover:text-red-800', 'role' => 'menuitem']
                    );
                    echo $this->Form->postLink(
                        __('Delete Project'),
                        ['action' => 'delete', $project->id],
                        [
                            'confirm' => __('Are you sure you want to delete # {0}?', $project->id),
                            'class' => 'p-2 hover:text-red-800',
                            'role' => 'menuitem',
                        ]
                    );
                    echo $this->Html->link(
                        __('New Project'),
                        ['action' => 'add'],
                        ['class' => 'p-2 hover:text-red-800', 'role' => 'menuitem']
                    );
                }
            ]); ?>

        </div>
        <table class="w-full">
            <tr class="*:pb-2">
                <th class="text-left"><?= __('Organization') ?></th>
                <td><?= $project->hasValue('organization') ? $this->Html->link($project->organization->name, ['controller' => 'Organizations', 'action' => 'view', $project->organization->id], ['class' => 'hover:text-red-800']) : '' ?></td>
            </tr>
            <tr class="*:pb-2">
                <th class="text-left"><?= __('Slug') ?></th>
                <td><?= h($project->slug) ?></td>
            </tr>
            <tr class="*:pb-2">
                <th class="text-left"><?= __('Name') ?></th>
                <td><?= h($project->name) ?></td>
            </tr>
            <tr class="*:pb-2">
                <th class="text-left"><?= __('Id') ?></th>
                <td><?= $this->Number->format($project->id) ?></td>
            </tr>
            <tr>
                <th class="text-left pb-2"><?= __('Created') ?></th>
                <td><?= h($project->created) ?></td>
            </tr>
            <tr>
                <th class="text-left pb-2"><?= __('Modified') ?></th>
                <td><?= h($project->modified) ?></td>
            </tr>
        </table>
        <div class="mt-5">
            <h4 class="text-xl mb-2"><?= __('Related Issues') ?></h4>
            <?php if (!empty($project->issues)) : ?>
                <table class="w-full">
                    <tr>
                        <th class="text-left pb-2"><?= __('Id') ?></th>
                        <th class="text-left pb-2"><?= __('Project Id') ?></th>
                        <th class="text-left pb-2"><?= __('Assigned User Id') ?></th>
                        <th class="text-left pb-2"><?= __('Slug') ?></th>
                        <th class="text-left pb-2"><?= __('Title') ?></th>
                        <th class="text-left pb-2"><?= __('Description') ?></th>
                        <th class="text-left pb-2"><?= __('Created') ?></th>
                        <th class="text-left pb-2"><?= __('Modified') ?></th>
                        <th class="actions"><?= __('Actions') ?></th>
                    </tr>
                    <?php foreach ($project->issues as $issue) : ?>
                    <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                        <td ><?= h($issue->id) ?></td>
                        <td ><?= h($issue->project_id) ?></td>
                        <td ><?= h($issue->assigned_user_id) ?></td>
                        <td ><?= h($issue->slug) ?></td>
                        <td ><?= h($issue->title) ?></td>
                        <td ><?= h($issue->description) ?></td>
                        <td ><?= h($issue->created) ?></td>
                        <td ><?= h($issue->modified) ?></td>
                        <td class="actions">
                            <?= $this->Html->link(__('View'), ['controller' => 'Issues', 'action' => 'view', $issue->id], ['class' => 'hover:text-red-800']) ?>
                            <?= $this->Html->link(__('Edit'), ['controller' => 'Issues', 'action' => 'edit', $issue->id], ['class' => 'hover:text-red-800']) ?>
                            <?= $this->Form->postLink(
                                __('Delete'),
                                ['controller' => 'Issues', 'action' => 'delete', $issue->id],
                                [
                                    'method' => 'delete',
                                    'confirm' => __('Are you sure you want to delete # {0}?', $issue->id),
                                    'class' => 'hover:text-red-800',
                                ]
                            ) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>