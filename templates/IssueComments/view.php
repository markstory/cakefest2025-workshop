<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IssueComment $issueComment
 */
?>

<div class="pt-5">
    <div class="w-full">
        <div class="flex justify-between">
            <div class="flex gap-2 mb-3">
                <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Issue Comments')]) ?>
                <h3 class="font-bold text-xl"><?= h($issueComment->id) ?></h3>
            </div>
            <?= $this->element('components/drop-down', [
                'id' => 'issueComment-view-action-menu',
                'label' => __('Actions'),
                'content' => function () use ($issueComment) {
                    echo $this->Html->link(
                        __('Edit Issue Comment'),
                        ['action' => 'edit', $issueComment->id],
                        ['class' => 'p-2 hover:text-red-800', 'role' => 'menuitem']
                    );
                    echo $this->Form->postLink(
                        __('Delete Issue Comment'),
                        ['action' => 'delete', $issueComment->id],
                        [
                            'confirm' => __('Are you sure you want to delete # {0}?', $issueComment->id),
                            'class' => 'p-2 hover:text-red-800',
                            'role' => 'menuitem',
                        ]
                    );
                    echo $this->Html->link(
                        __('New Issue Comment'),
                        ['action' => 'add'],
                        ['class' => 'p-2 hover:text-red-800', 'role' => 'menuitem']
                    );
                }
            ]); ?>

        </div>
        <table class="w-full">
            <tr class="*:pb-2">
                <th class="text-left"><?= __('Issue') ?></th>
                <td><?= $issueComment->hasValue('issue') ? $this->Html->link($issueComment->issue->title, ['controller' => 'Issues', 'action' => 'view', $issueComment->issue->id], ['class' => 'hover:text-red-800']) : '' ?></td>
            </tr>
            <tr class="*:pb-2">
                <th class="text-left"><?= __('User') ?></th>
                <td><?= $issueComment->hasValue('user') ? $this->Html->link($issueComment->user->name, ['controller' => 'Users', 'action' => 'view', $issueComment->user->id], ['class' => 'hover:text-red-800']) : '' ?></td>
            </tr>
            <tr class="*:pb-2">
                <th class="text-left"><?= __('Id') ?></th>
                <td><?= $this->Number->format($issueComment->id) ?></td>
            </tr>
            <tr>
                <th class="text-left pb-2"><?= __('Created') ?></th>
                <td><?= h($issueComment->created) ?></td>
            </tr>
            <tr>
                <th class="text-left pb-2"><?= __('Modified') ?></th>
                <td><?= h($issueComment->modified) ?></td>
            </tr>
        </table>
        <div class="text pb-2">
            <strong><?= __('Description') ?></strong>
            <blockquote>
                <?= $this->Text->autoParagraph(h($issueComment->description)); ?>
            </blockquote>
        </div>
    </div>
</div>