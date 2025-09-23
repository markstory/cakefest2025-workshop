<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="flex justify-between">
    <div class="flex gap-2 mb-3">
        <?= $this->Html->link('< ', ['action' => 'view', $user->id], ['class' => 'text-xl hover:text-red-800', 'title' => __('View Users')]) ?>
        <h3 class="font-bold text-xl"><?= __('Edit User') ?></h3>
    </div>
    <?= $this->element('components/drop-down', [
        'id' => 'user-view-action-menu',
        'label' => __('Actions'),
        'content' => function () use ($user): void {
            echo $this->Html->link(
                __('Delete'),
                ['action' => 'deleteConfirm', $user->id],
                [
                    'confirm' => __('Are you sure you want to delete # {0}?', $user->id),
                    'class' => 'p-2 hover:text-red-800', 'role' => 'menuitem',
                ]
            );
        },
    ]); ?>
</div>

<div class="w-full">
    <?= $this->Form->create($user) ?>
    <fieldset>
        <?php
            echo $this->Form->control('email');
            echo $this->Form->control('email_verified');
            echo $this->Form->control('password');
            echo $this->Form->control('name');
            echo $this->Form->control('last_active', ['empty' => true]);

        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit'), ['class' => 'bg-red-800 p-2 text-white rounded-sm']) ?>
    <?= $this->Form->end() ?>
</div>