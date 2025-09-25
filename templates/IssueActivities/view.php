<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IssueActivity $issueActivity
 */
?>

<div class="w-full">
    <div class="flex justify-between">
        <div class="flex gap-2 mb-3">
            <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Issue Activities')]) ?>
            <h3 class="font-bold text-xl">
                <?= h($issueActivity?->activity_type->label() ?? '') ?>
            </h3>
        </div>
        <?= $this->element('components/drop-down', [
            'id' => 'issueActivity-view-action-menu',
            'label' => __('Actions'),
            'content' => function () use ($issueActivity): void {
                echo $this->Html->link(
                    __('Edit User'),
                    ['action' => 'edit', $issueActivity->id],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
                echo $this->Html->link(
                    __('Delete User'),
                    ['action' => 'deleteConfirm', $issueActivity->id],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
                echo $this->Html->link(
                    __('New User'),
                    ['action' => 'add', $issueActivity->id],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
            },
        ]); ?>

    </div>
    <table>
        <tr class="*:pb-2">
            <th class="text-left pr-2"><?= __('Issue') ?></th>
            <td>
            <?php if ($issueActivity->hasValue('issue')): ?>
                <?= $this->Html->link(
                    $issueActivity->issue->title,
                    ['controller' => 'Issues', 'action' => 'view', $issueActivity->issue->slug],
                    ['class' => 'hover:text-red-800']
                ); ?>
            <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Activity Type') ?></th>            <td><?= h($issueActivity->activity_type->label()) ?></td>        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Created') ?></th>
            <td><?= h($issueActivity->created) ?></td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Modified') ?></th>
            <td><?= h($issueActivity->modified) ?></td>
        </tr>
    </table>


</div>