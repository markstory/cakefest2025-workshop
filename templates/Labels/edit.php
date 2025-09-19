<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Label $label
 * @var string[]|\Cake\Collection\CollectionInterface $organizations
 * @var string[]|\Cake\Collection\CollectionInterface $issues

 */
?>
<div class="flex justify-between">
    <div class="flex gap-2 mb-3">
        <?= $this->Html->link('< ', ['action' => 'view', $label->slug], ['class' => 'text-xl hover:text-red-800', 'title' => __('View Labels')]) ?>
        <h3 class="font-bold text-xl"><?= __('Edit Label') ?></h3>
    </div>
    <?= $this->element('components/drop-down', [
        'id' => 'label-view-action-menu',
        'label' => __('Actions'),
        'content' => function () use ($label): void {
            echo $this->Html->link(
                __('Delete'),
                ['action' => 'deleteConfirm', $label->slug],
                [
                    'confirm' => __('Are you sure you want to delete # {0}?', $label->id),
                    'class' => 'p-2 hover:text-red-800', 'role' => 'menuitem',
                ]
            );
        },
    ]); ?>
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