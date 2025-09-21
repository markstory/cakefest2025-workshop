<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Issue> $issues
 */
?>
    <div class="py-3 pb-5 flex justify-between items-center">
        <h3 class="font-bold text-xl"><?= __('Issues') ?></h3>
        <?= $this->Html->link( __('New Issue'), ['action' => 'add'], ['class' => 'rounded-sm hover:bg-amber-50 p-2']) ?>
    </div>
    <div>
        <table class="w-full">
            <thead>
                <tr class="*:p-2 text-left">
                    <th><?= $this->Paginator->sort('title') ?></th>
                    <th><?= $this->Paginator->sort('project_id') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($issues as $issue): ?>
                <tr class="odd:bg-white even:bg-gray-50 *:p-2">
                    <td class="text-left">
                    <?= $this->Html->link(h($issue->title), ['action' => 'view', $issue->slug], ['class' => 'hover:text-red-800']) ?>
                </td>
                            <td class="text-left">
                    <?php if ($issue->hasValue('project')) : ?>
                        <?= $this->Html->link(
                            $issue->project->name,
                            ['controller' => 'Projects', 'action' => 'view', $issue->project->slug],
                            ['class' => 'hover:text-red-800']
                        ); ?>
                    <?php endif ?>
                    </td>
                        <td class="text-left"><?= h($issue->created) ?></td>
                        <td class="text-left"><?= h($issue->modified) ?></td>
                    <td class="flex justify-center items-center gap-2">
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $issue->slug], ['class' => 'hover:text-red-800']) ?>
                    <?= $this->Html->link(
                        __('Delete'),
                        ['action' => 'deleteConfirm', $issue->slug],
                        [
                            'class' => 'hover:text-red-800',
                            'dropdown-close' => true,
                            'hx-get' => $this->Url->build(['action' => 'deleteConfirm', $issue->slug]),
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