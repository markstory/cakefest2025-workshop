<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Label $label
 * @var \Cake\Collection\CollectionInterface|string[] $organizations
 * @var \Cake\Collection\CollectionInterface|string[] $issues
 */
?>
<div class="flex justify-between">
    <div class="flex gap-2 mb-3">
        <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Labels')]) ?>
        <h3 class="font-bold text-xl"><?= __('Add Label') ?></h3>
    </div>
</div>

<div class="w-full">
    <?= $this->Form->create($label) ?>
    <fieldset>
        <?php
            echo $this->Form->control('organization_id', ['options' => $organizations]);
            echo $this->Form->control('color', ['type' => 'colorpicker']);
            echo $this->Form->control('title');

            echo $this->Form->control('issues._ids', ['options' => $issues]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit'), ['class' => 'bg-red-800 p-2 text-white rounded-sm']) ?>
    <?= $this->Form->end() ?>
</div>