<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Organization $organization
 */
?>
<div class="flex justify-between">
    <div class="flex gap-2 mb-3">
        <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Organizations')]) ?>
        <h3 class="font-bold text-xl"><?= __('Edit Organization') ?></h3>
    </div>
    <?= $this->element('components/drop-down', [
        'id' => 'organization-view-action-menu',
        'label' => __('Actions'),
        'content' => function () use ($organization): void {
            echo $this->Html->link(
                __('Delete'),
                ['action' => 'deleteConfirm', $organization->slug],
                [
                    'confirm' => __('Are you sure you want to delete # {0}?', $organization->id),
                    'class' => 'p-2 hover:text-red-800', 'role' => 'menuitem',
                ]
            );
        },
    ]); ?>
</div>

<div class="w-full">
    <?= $this->Form->create($organization) ?>
    <fieldset>
        <?php
            echo $this->Form->control('name');

        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit'), ['class' => 'bg-red-800 p-2 text-white rounded-sm']) ?>
    <?= $this->Form->end() ?>
</div>