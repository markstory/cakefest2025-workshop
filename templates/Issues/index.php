<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Issue> $issues
 */
?>
<div class="issues index content">
    <div class="py-3 pb-5 flex justify-between items-center">
        <h3 class="text-xl"><?= __('Issues') ?></h3>
        <?= $this->Html->link( __('New Issue'), ['action' => 'add'], ['class' => 'rounded-md hover:bg-red-50 p-2']) ?>
    </div>
    <div>
        <table class="w-full">
            <thead>
                <tr class="*:p-2">
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('project_id') ?></th>
                    <th><?= $this->Paginator->sort('assigned_user_id') ?></th>
                    <th><?= $this->Paginator->sort('slug') ?></th>
                    <th><?= $this->Paginator->sort('title') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($issues as $issue): ?>
                <tr class="odd:bg-white even:bg-gray-50 *:p-2">
                    <td class="text-right"><?= $this->Number->format($issue->id) ?></td>
    <td class="text-left"><?= $issue->hasValue('project') ? $this->Html->link($issue->project->name, ['controller' => 'Projects', 'action' => 'view', $issue->project->id], ['class' => 'hover:text-red-800']) : '' ?></td>
                    <td class="text-right"><?= $issue->assigned_user_id === null ? '' : $this->Number->format($issue->assigned_user_id) ?></td>
                    <td class="text-right"><?= h($issue->slug) ?></td>
                    <td class="text-right"><?= h($issue->title) ?></td>
                    <td class="text-right"><?= h($issue->created) ?></td>
                    <td class="text-right"><?= h($issue->modified) ?></td>
                    <td class="flex justify-center items-center gap-2">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $issue->id], ['class' => 'hover:text-red-800']) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $issue->id], ['class' => 'hover:text-red-800']) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $issue->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $issue->id),
                                'class' => 'hover:text-red-800',
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="py-7 flex items-center gap-3">
        <ul class="flex items-center gap-3">
            <?= $this->Paginator->first('« ' . __('first')) ?>
            <?= $this->Paginator->prev('‹ ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' ›') ?>
            <?= $this->Paginator->last(__('last') . ' »') ?>
        </ul>
        <p class="text-sm text-slate-500"><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>