<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IssueActivity $issueActivity
 */
?>
<div class="grid grid-cols-3 gap-2 pt-5">
    <aside class="col-span-1 flex flex-col gap-2 pr-2">
        <h4 class="text-xl mb-1"><?= __('Actions') ?></h4>
        <?= $this->Html->link(__('Edit Issue Activity'), ['action' => 'edit', $issueActivity->id], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Form->postLink(__('Delete Issue Activity'), ['action' => 'delete', $issueActivity->id], ['confirm' => __('Are you sure you want to delete # {0}?', $issueActivity->id), 'class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('List Issue Activities'), ['action' => 'index'], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('New Issue Activity'), ['action' => 'add'], ['class' => 'hover:text-red-800']) ?>
    </aside>
    <div class="col-span-2">
        <div class="w-full">
            <h3 class="font-bold text-xl mb-3"><?= h($issueActivity->activity_type) ?></h3>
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
            <div class="text pb-2">
                <strong><?= __('Description') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($issueActivity->description)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>