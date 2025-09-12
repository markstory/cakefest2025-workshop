<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Project $project
 */
?>

<div class="w-full">
    <div class="flex justify-between">
        <div class="flex gap-2 mb-3">
            <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Projects')]) ?>
            <h3 class="font-bold text-xl"><?= h($project->name) ?></h3>
        </div>
        <?= $this->element('components/drop-down', [
            'id' => 'project-view-action-menu',
            'label' => __('Actions'),
            'content' => function () use ($project): void {
                echo $this->Html->link(
                    __('Edit Project'),
                    ['action' => 'edit', $project->slug],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
                echo $this->Html->link(
                    __('Delete Project'),
                    ['action' => 'deleteConfirm', $project->slug],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
                echo $this->Html->link(
                    __('New Project'),
                    ['action' => 'add'],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
            },
        ]); ?>

    </div>
    <table>
        <tr class="*:pb-2">
            <th class="text-left pr-2"><?= __('Organization') ?></th>
            <td>
            <?php if ($project->hasValue('organization')): ?>
                <?= $this->Html->link(
                    $project->organization->name,
                    ['controller' => 'Organizations', 'action' => 'view', $project->organization->slug],
                    ['class' => 'hover:text-red-800']
                ); ?>
            <?php endif; ?>
            </td>
        </tr>
        <tr class="*:pb-2">
            <th class="text-left pr-2"><?= __('Slug') ?></th>
            <td><?= h($project->slug) ?></td>
        </tr>
        <tr class="*:pb-2">
            <th class="text-left pr-2"><?= __('Name') ?></th>
            <td><?= h($project->name) ?></td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Created') ?></th>
            <td><?= h($project->created) ?></td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Modified') ?></th>
            <td><?= h($project->modified) ?></td>
        </tr>
    </table>


    <div class="mt-5">
        <h4 class="text-xl mb-2"><?= __('Issues') ?></h4>
        <?php if (!empty($project->issues)) : ?>
            <table class="w-full">
                <tr>
                    <th class="text-left pb-2"><?= __('Title') ?></th>
                    <th class="text-left pb-2"><?= __('Description') ?></th>
                    <th class="text-left pb-2"><?= __('Created') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
                <?php foreach ($project->issues as $issue) : ?>
                <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                    <td class="text-left">
                        <?= $this->Html->link(
                            h($issue->title),
                            ['controller' => 'Issues', 'action' => 'view', $issue->slug],
                            ['class' => 'hover:text-red-800']
                        ); ?>
                    </td>
                    <td class="text-left"><?= h($issue->description) ?></td>
                    <td class="text-left"><?= h($issue->created) ?></td>
                    <td class="text-right">
                        <?= $this->Html->link(__('View'), ['controller' => 'Issues', 'action' => 'view', $issue->slug], ['class' => 'hover:text-red-800']) ?>
                        <?= $this->Html->link(__('Edit'), ['controller' => 'Issues', 'action' => 'edit', $issue->slug], ['class' => 'hover:text-red-800']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else : ?>
            <p class="m-4 p-2 bg-gray-100"><?= __('No issues found.') ?></p>
        <?php endif; ?>
    </div>
</div>