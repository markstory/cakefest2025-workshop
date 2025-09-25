<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IssueActivity $issueActivity
 * @var \Cake\Collection\CollectionInterface|string[] $issues
 */
?>
<div class="flex justify-between">
    <div class="flex gap-2 mb-3">
        <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Issue Activities')]) ?>
        <h3 class="font-bold text-xl"><?= __('Add Issue Activity') ?></h3>
    </div>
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