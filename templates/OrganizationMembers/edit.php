<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\OrganizationMember $organizationMember
 * @var string[]|\Cake\Collection\CollectionInterface $organizations
 * @var string[]|\Cake\Collection\CollectionInterface $users
 */
?>
<div class="flex justify-between">
    <div class="flex gap-2 mb-3">
        <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Organization Members')]) ?>
        <h3 class="font-bold text-xl"><?= __('Edit Organization Member') ?></h3>
    </div>
    <?= $this->element('components/drop-down', [
        'id' => 'organizationMember-view-action-menu',
        'label' => __('Actions'),
        'content' => function () use ($organizationMember): void {
            echo $this->Html->link(
                __('Delete'),
                ['action' => 'deleteConfirm', $organizationMember->id],
                [
                    'confirm' => __('Are you sure you want to delete # {0}?', $organizationMember->id),
                    'class' => 'p-2 hover:text-red-800', 'role' => 'menuitem',
                ]
            );
        },
    ]); ?>
</div>

<div class="w-full">
    <?= $this->Form->create($organizationMember) ?>
    <fieldset>
        <?php
            echo $this->Form->control('organization_id', ['options' => $organizations]);
            echo $this->Form->control('user_id', ['options' => $users]);
            echo $this->Form->control('role');

        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit'), ['class' => 'bg-red-800 p-2 text-white rounded-sm']) ?>
    <?= $this->Form->end() ?>
</div>