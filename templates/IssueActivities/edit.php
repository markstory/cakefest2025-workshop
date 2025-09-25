<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IssueActivity $issueActivity
 * @var string[]|\Cake\Collection\CollectionInterface $issues
 */
?>
<div class="flex justify-between">
    <div class="flex gap-2 mb-3">
        <?= $this->Html->link('< ', ['action' => 'view', $issueActivity->id], ['class' => 'text-xl hover:text-red-800', 'title' => __('View Issue Activities')]) ?>
        <h3 class="font-bold text-xl"><?= __('Edit Issue Activity') ?></h3>
    </div>
    <?= $this->element('components/drop-down', [
        'id' => 'issueActivity-view-action-menu',
        'label' => __('Actions'),
        'content' => function () use ($issueActivity): void {
            echo $this->Html->link(
                __('Delete'),
                ['action' => 'deleteConfirm', $issueActivity->id],
                [
                    'confirm' => __('Are you sure you want to delete # {0}?', $issueActivity->id),
                    'class' => 'p-2 hover:text-red-800', 'role' => 'menuitem',
                ]
            );
        },
    ]); ?>
</div>

<div class="w-full">
    <?= $this->Form->create($issueActivity) ?>
    <fieldset>
        <?php
            echo $this->Form->control('issue_id', ['options' => $issues]);
            echo $this->Form->control('activity_type');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit'), ['class' => 'bg-red-800 p-2 text-white rounded-sm']) ?>
    <?= $this->Form->end() ?>
</div>