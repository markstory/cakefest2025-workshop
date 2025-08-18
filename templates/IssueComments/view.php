<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IssueComment $issueComment
 */
?>
<div class="grid grid-cols-3 gap-2 pt-5">
    <aside class="col-span-1 flex flex-col gap-2 pr-2">
        <h4 class="text-xl mb-1"><?= __('Actions') ?></h4>
        <?= $this->Html->link(__('Edit Issue Comment'), ['action' => 'edit', $issueComment->id], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Form->postLink(__('Delete Issue Comment'), ['action' => 'delete', $issueComment->id], ['confirm' => __('Are you sure you want to delete # {0}?', $issueComment->id), 'class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('List Issue Comments'), ['action' => 'index'], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('New Issue Comment'), ['action' => 'add'], ['class' => 'hover:text-red-800']) ?>
    </aside>
    <div class="col-span-2">
        <div class="w-full">
            <h3 class="font-bold text-xl mb-3"><?= h($issueComment->id) ?></h3>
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
</div>