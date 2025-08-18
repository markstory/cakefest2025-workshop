<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IssuesLabel $issuesLabel
 */
?>
<div class="grid grid-cols-3 gap-2 pt-5">
    <aside class="col-span-1 flex flex-col gap-2 pr-2">
        <h4 class="text-xl mb-1"><?= __('Actions') ?></h4>
        <?= $this->Html->link(__('Edit Issues Label'), ['action' => 'edit', $issuesLabel->id], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Form->postLink(__('Delete Issues Label'), ['action' => 'delete', $issuesLabel->id], ['confirm' => __('Are you sure you want to delete # {0}?', $issuesLabel->id), 'class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('List Issues Labels'), ['action' => 'index'], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('New Issues Label'), ['action' => 'add'], ['class' => 'hover:text-red-800']) ?>
    </aside>
    <div class="col-span-2">
        <div class="w-full">
            <h3 class="font-bold text-xl mb-3"><?= h($issuesLabel->id) ?></h3>
            <table class="w-full">
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Issue') ?></th>
                    <td><?= $issuesLabel->hasValue('issue') ? $this->Html->link($issuesLabel->issue->title, ['controller' => 'Issues', 'action' => 'view', $issuesLabel->issue->id], ['class' => 'hover:text-red-800']) : '' ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Label') ?></th>
                    <td><?= $issuesLabel->hasValue('label') ? $this->Html->link($issuesLabel->label->slug, ['controller' => 'Labels', 'action' => 'view', $issuesLabel->label->id], ['class' => 'hover:text-red-800']) : '' ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Id') ?></th>
                    <td><?= $this->Number->format($issuesLabel->id) ?></td>
                </tr>
                <tr>
                    <th class="text-left pb-2"><?= __('Created') ?></th>
                    <td><?= h($issuesLabel->created) ?></td>
                </tr>
                <tr>
                    <th class="text-left pb-2"><?= __('Modified') ?></th>
                    <td><?= h($issuesLabel->modified) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>