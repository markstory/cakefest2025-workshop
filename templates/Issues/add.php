<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Issue $issue
 * @var \Cake\Collection\CollectionInterface|string[] $projects
 * @var \Cake\Collection\CollectionInterface|string[] $labels
 */
?>
<div class="flex justify-between">
    <div class="flex gap-2 mb-3">
        <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Issues')]) ?>
        <h3 class="font-bold text-xl"><?= __('Add Issue') ?></h3>
    </div>
</div>

<div class="w-full">
    <?= $this->Form->create($issue) ?>
    <fieldset>
        <?php
            echo $this->Form->control('project_id', ['options' => $projects]);
            echo $this->Form->control('assigned_user_id');
            echo $this->Form->control('slug');
            echo $this->Form->control('title');
            echo $this->Form->control('description');
            echo $this->Form->control('labels._ids', ['options' => $labels]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit'), ['class' => 'bg-red-800 p-2 text-white rounded-sm']) ?>
    <?= $this->Form->end() ?>
</div>