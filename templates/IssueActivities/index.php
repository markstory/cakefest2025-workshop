<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\IssueActivity> $issueActivities
 */
?>
    <div class="py-3 pb-5 flex justify-between items-center">
        <h3 class="font-bold text-xl"><?= __('Issue Activities') ?></h3>
        <?= $this->Html->link( __('New Issue Activity'), ['action' => 'add'], ['class' => 'rounded-sm hover:bg-amber-50 p-2']) ?>
    </div>
    <div>
        <table class="w-full">
            <thead>
                <tr class="*:p-2 text-left">
                    <th><?= $this->Paginator->sort('issue_id') ?></th>
                    <th><?= $this->Paginator->sort('activity_type') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th><?= $this->Paginator->sort('issue') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($issueActivities as $issueActivity): ?>
                <tr class="odd:bg-white even:bg-gray-50 *:p-2">
                        <td class="text-left">
                    <?php if ($issueActivity->hasValue('issue')) : ?>
                        <?= $this->Html->link(
                            $issueActivity->issue->title,
                            ['controller' => 'Issues', 'action' => 'view', $issueActivity->issue->slug],
                            ['class' => 'hover:text-red-800']
                        ); ?>
                    <?php endif ?>
                    </td>
                        <td class="text-left">
                    <?= $this->Html->link(h($issueActivity->activity_type), ['action' => 'view', $issueActivity->id], ['class' => 'hover:text-red-800']) ?>
                </td>
                        <td class="text-left"><?= h($issueActivity->created) ?></td>
                        <td class="text-left"><?= h($issueActivity->modified) ?></td>
                        <td class="text-left"><?= h($issueActivity->issue) ?></td>
                    <td class="flex justify-center items-center gap-2">
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $issueActivity->id], ['class' => 'hover:text-red-800']) ?>
                    <?= $this->Html->link(
                        __('Delete'),
                        ['action' => 'deleteConfirm', $issueActivity->id],
                        [
                            'class' => 'hover:text-red-800',
                            'dropdown-close' => true,
                            'hx-get' => $this->Url->build(['action' => 'deleteConfirm', $issueActivity->id]),
                            'hx-target' => 'body',
                            'hx-swap' => 'beforeend',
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