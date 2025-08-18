<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\IssuesLabel> $issuesLabels
 */
?>
<div class="issuesLabels index content">
    <div class="py-5 flex justify-between items-center">
        <h3 class="text-xl"><?= __('Issues Labels') ?></h3>
        <?= $this->Html->link( __('New Issues Label'), ['action' => 'add'], ['class' => 'rounded-md hover:bg-red-50 p-2']) ?>
    </div>
    <div>
        <table class="w-full">
            <thead>
                <tr class="*:p-2">
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('issue_id') ?></th>
                    <th><?= $this->Paginator->sort('label_id') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($issuesLabels as $issuesLabel): ?>
                <tr class="odd:bg-white even:bg-gray-50 *:p-2">
                    <td class="text-right"><?= $this->Number->format($issuesLabel->id) ?></td>
    <td class="text-left"><?= $issuesLabel->hasValue('issue') ? $this->Html->link($issuesLabel->issue->title, ['controller' => 'Issues', 'action' => 'view', $issuesLabel->issue->id], ['class' => 'hover:text-red-800']) : '' ?></td>
    <td class="text-left"><?= $issuesLabel->hasValue('label') ? $this->Html->link($issuesLabel->label->slug, ['controller' => 'Labels', 'action' => 'view', $issuesLabel->label->id], ['class' => 'hover:text-red-800']) : '' ?></td>
                    <td class="text-right"><?= h($issuesLabel->created) ?></td>
                    <td class="text-right"><?= h($issuesLabel->modified) ?></td>
                    <td class="flex justify-center items-center gap-2">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $issuesLabel->id], ['class' => 'hover:text-red-800']) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $issuesLabel->id], ['class' => 'hover:text-red-800']) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $issuesLabel->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $issuesLabel->id),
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