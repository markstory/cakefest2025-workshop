<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IssueActivity $issueActivity
 */
?>

<div class="pt-5">
    <div class="w-full">
        <div class="flex justify-between">
            <div class="flex gap-2 mb-3">
                <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Issue Activities')]) ?>
                <h3 class="font-bold text-xl"><?= h($issueActivity->activity_type) ?></h3>
            </div>
            <?= $this->element('components/drop-down', [
                'id' => 'issueActivity-view-action-menu',
                'label' => __('Actions'),
                'content' => function () use ($issueActivity) {
                    echo $this->Html->link(
                        __('Edit Issue Activity'),
                        ['action' => 'edit', $issueActivity->id],
                        ['class' => 'p-2 hover:text-red-800', 'role' => 'menuitem']
                    );
                    echo $this->Form->postLink(
                        __('Delete Issue Activity'),
                        ['action' => 'delete', $issueActivity->id],
                        [
                            'confirm' => __('Are you sure you want to delete # {0}?', $issueActivity->id),
                            'class' => 'p-2 hover:text-red-800',
                            'role' => 'menuitem',
                        ]
                    );
                    echo $this->Html->link(
                        __('New Issue Activity'),
                        ['action' => 'add'],
                        ['class' => 'p-2 hover:text-red-800', 'role' => 'menuitem']
                    );
                }
            ]); ?>

        </div>
        <table class="w-full">
            <tr class="*:pb-2">
                <th class="text-left"><?= __('Issue') ?></th>
                <td><?= $issueActivity->hasValue('issue') ? $this->Html->link($issueActivity->issue->title, ['controller' => 'Issues', 'action' => 'view', $issueActivity->issue->id], ['class' => 'hover:text-red-800']) : '' ?></td>
            </tr>
            <tr class="*:pb-2">
                <th class="text-left"><?= __('Activity Type') ?></th>
                <td><?= h($issueActivity->activity_type) ?></td>
            </tr>
            <tr class="*:pb-2">
                <th class="text-left"><?= __('Id') ?></th>
                <td><?= $this->Number->format($issueActivity->id) ?></td>
            </tr>
            <tr>
                <th class="text-left pb-2"><?= __('Created') ?></th>
                <td><?= h($issueActivity->created) ?></td>
            </tr>
            <tr>
                <th class="text-left pb-2"><?= __('Modified') ?></th>
                <td><?= h($issueActivity->modified) ?></td>
            </tr>
        </table>
    </div>
</div>