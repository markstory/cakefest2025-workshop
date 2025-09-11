<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\OrganizationMember $organizationMember
 * @var \Cake\Collection\CollectionInterface|string[] $organizations
 * @var \Cake\Collection\CollectionInterface|string[] $users
 */
?>
<div class="flex justify-between">
    <div class="flex gap-2 mb-3">
        <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Organization Members')]) ?>
        <h3 class="font-bold text-xl"><?= __('Add Organization Member') ?></h3>
    </div>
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