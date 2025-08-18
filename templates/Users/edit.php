<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="grid grid-cols-3 gap-2 pt-5">
    <aside class="col-span-1 flex flex-col gap-2">
        <h4 class="text-xl pb-2"><?= __('Actions') ?></h4>
        <?= $this->Form->postLink(
            __('Delete'),
            ['action' => 'delete', $user->id],
            ['confirm' => __('Are you sure you want to delete # {0}?', $user->id)]
        ) ?>
        <?= $this->Html->link(__('List Users'), ['action' => 'index']) ?>
    </aside>
    <div class="col-span-2">
        <div class="w-full">
            <?= $this->Form->create($user) ?>
            <fieldset>
                <legend class="font-bold text-lg"><?= __('Edit User') ?></legend>
                <?php
                    echo $this->Form->control('email');
                    echo $this->Form->control('email_verified');
                    echo $this->Form->control('password');
                    echo $this->Form->control('name');
                    echo $this->Form->control('last_active', ['empty' => true]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>