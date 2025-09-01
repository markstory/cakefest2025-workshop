<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IssuesLabel $issuesLabel
 */
?>

<div class="pt-5">
    <div class="w-full">
        <div class="flex justify-between">
            <div class="flex gap-2 mb-3">
                <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Issues Labels')]) ?>
                <h3 class="font-bold text-xl"><?= h($issuesLabel->id) ?></h3>
            </div>
            <?= $this->element('components/drop-down', [
                'id' => 'issuesLabel-view-action-menu',
                'label' => __('Actions'),
                'content' => function () use ($issuesLabel) {
                    echo $this->Html->link(
                        __('Edit Issues Label'),
                        ['action' => 'edit', $issuesLabel->id],
                        ['class' => 'p-2 hover:text-red-800', 'role' => 'menuitem']
                    );
                    echo $this->Form->postLink(
                        __('Delete Issues Label'),
                        ['action' => 'delete', $issuesLabel->id],
                        [
                            'confirm' => __('Are you sure you want to delete # {0}?', $issuesLabel->id),
                            'class' => 'p-2 hover:text-red-800',
                            'role' => 'menuitem',
                        ]
                    );
                    echo $this->Html->link(
                        __('New Issues Label'),
                        ['action' => 'add'],
                        ['class' => 'p-2 hover:text-red-800', 'role' => 'menuitem']
                    );
                }
            ]); ?>

        </div>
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