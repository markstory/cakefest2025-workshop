<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Issue $issue
 */
?>

<div class="w-full">
    <div class="flex justify-between">
        <div class="flex gap-2 mb-3">
            <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Issues')]) ?>
            <h3 class="font-bold text-xl"><?= h($issue->title) ?></h3>
        </div>
        <?= $this->element('components/drop-down', [
            'id' => 'issue-view-action-menu',
            'label' => __('Actions'),
            'content' => function () use ($issue): void {
                echo $this->Html->link(
                    __('Edit Issue'),
                    ['action' => 'edit', $issue->slug],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
                echo $this->Html->link(
                    __('Delete Issue'),
                    ['action' => 'deleteConfirm', $issue->slug],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
                echo $this->Html->link(
                    __('New Issue'),
                    ['action' => 'add'],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
            },
        ]); ?>

    </div>
    <table>
        <tr class="*:pb-2">
            <th class="text-left pr-2"><?= __('Project') ?></th>
            <td>
            <?php if ($issue->hasValue('project')): ?>
                <?= $this->Html->link(
                    $issue->project->name,
                    ['controller' => 'Projects', 'action' => 'view', $issue->project->slug],
                    ['class' => 'hover:text-red-800']
                ); ?>
            <?php endif; ?>
            </td>
        </tr>
        <tr class="*:pb-2">
            <th class="text-left pr-2"><?= __('Assigned User Id') ?></th>
            <td><?= $issue->assigned_user_id === null ? '' : $this->Number->format($issue->assigned_user_id) ?></td>
        </tr>
        <tr class="*:pb-2">
            <th class="text-left pr-2"><?= __('Title') ?></th>
            <td><?= h($issue->title) ?></td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Created') ?></th>
            <td><?= h($issue->created) ?></td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Modified') ?></th>
            <td><?= h($issue->modified) ?></td>
        </tr>
    </table>

<div class="text pb-2">
    <strong><?= __('Description') ?></strong>
    <?= $this->Text->autoParagraph(h($issue->description)); ?>
</div>

    <div class="mt-5">
        <h4 class="text-xl mb-2"><?= __('Labels') ?></h4>
        <?php if (!empty($issue->labels)) : ?>
            <table class="w-full">
                <tr>
                    <th class="text-left pb-2"><?= __('Color') ?></th>
                    <th class="text-left pb-2"><?= __('Title') ?></th>
                    <th class="text-left pb-2"><?= __('Created') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
                <?php foreach ($issue->labels as $label) : ?>
                <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                    <td class="text-left">
                        <?= $this->element('color-chip', ['color' => $label->color, 'text' => false]) ?>
                    </td>
                    <td class="text-left">
                        <?= $this->Html->link(
                            h($label->title),
                            ['controller' => 'Labels', 'action' => 'view', $label->slug],
                            ['class' => 'hover:text-red-800']
                        ); ?>
                    </td>
                    <td class="text-left"><?= h($label->created) ?></td>
                    <td class="text-right">
                        <?= $this->Html->link(__('View'), ['controller' => 'Labels', 'action' => 'view', $label->slug], ['class' => 'hover:text-red-800']) ?>
                        <?= $this->Html->link(__('Edit'), ['controller' => 'Labels', 'action' => 'edit', $label->slug], ['class' => 'hover:text-red-800']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else : ?>
            <p class="m-4 p-2 bg-gray-100"><?= __('No labels found.') ?></p>
        <?php endif; ?>
    </div>
    <div class="mt-5">
        <h4 class="text-xl mb-2"><?= __('Issue Activities') ?></h4>
        <?php if (!empty($issue->issue_activities)) : ?>
            <table class="w-full">
                <tr>
                    <th class="text-left pb-2"><?= __('Issue Id') ?></th>
                    <th class="text-left pb-2"><?= __('Activity Type') ?></th>
                    <th class="text-left pb-2"><?= __('Created') ?></th>
                    <th class="text-left pb-2"><?= __('Modified') ?></th>
                    <th class="text-left pb-2"><?= __('Issue') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
                <?php foreach ($issue->issue_activities as $issueActivity) : ?>
                <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                    <td class="text-right"><?= $this->Number->format($issueActivity->issue_id) ?></td>
                    <td class="text-left">
                        <?= $this->Html->link(
                            h($issueActivity->activity_type),
                            ['controller' => 'IssueActivities', 'action' => 'view', $issueActivity->id],
                            ['class' => 'hover:text-red-800']
                        ); ?>
                    </td>
                    <td class="text-left"><?= h($issueActivity->created) ?></td>
                    <td class="text-left"><?= h($issueActivity->modified) ?></td>
                    <td class="text-left"><?= h($issueActivity->issue) ?></td>
                    <td class="text-right">
                        <?= $this->Html->link(__('View'), ['controller' => 'IssueActivities', 'action' => 'view', $issueActivity->id], ['class' => 'hover:text-red-800']) ?>
                        <?= $this->Html->link(__('Edit'), ['controller' => 'IssueActivities', 'action' => 'edit', $issueActivity->id], ['class' => 'hover:text-red-800']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else : ?>
            <p class="m-4 p-2 bg-gray-100"><?= __('No issue activities found.') ?></p>
        <?php endif; ?>
    </div>
</div>