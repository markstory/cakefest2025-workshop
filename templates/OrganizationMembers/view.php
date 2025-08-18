<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\OrganizationMember $organizationMember
 */
?>
<div class="grid grid-cols-3 gap-2 pt-5">
    <aside class="col-span-1 flex flex-col gap-2 pr-2">
        <h4 class="text-xl mb-1"><?= __('Actions') ?></h4>
        <?= $this->Html->link(__('Edit Organization Member'), ['action' => 'edit', $organizationMember->id], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Form->postLink(__('Delete Organization Member'), ['action' => 'delete', $organizationMember->id], ['confirm' => __('Are you sure you want to delete # {0}?', $organizationMember->id), 'class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('List Organization Members'), ['action' => 'index'], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('New Organization Member'), ['action' => 'add'], ['class' => 'hover:text-red-800']) ?>
    </aside>
    <div class="col-span-2">
        <div class="w-full">
            <h3 class="font-bold text-xl mb-3"><?= h($organizationMember->role) ?></h3>
            <table class="w-full">
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Organization') ?></th>
                    <td><?= $organizationMember->hasValue('organization') ? $this->Html->link($organizationMember->organization->name, ['controller' => 'Organizations', 'action' => 'view', $organizationMember->organization->id], ['class' => 'hover:text-red-800']) : '' ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('User') ?></th>
                    <td><?= $organizationMember->hasValue('user') ? $this->Html->link($organizationMember->user->name, ['controller' => 'Users', 'action' => 'view', $organizationMember->user->id], ['class' => 'hover:text-red-800']) : '' ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Role') ?></th>
                    <td><?= h($organizationMember->role) ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Id') ?></th>
                    <td><?= $this->Number->format($organizationMember->id) ?></td>
                </tr>
                <tr>
                    <th class="text-left pb-2"><?= __('Created') ?></th>
                    <td><?= h($organizationMember->created) ?></td>
                </tr>
                <tr>
                    <th class="text-left pb-2"><?= __('Modified') ?></th>
                    <td><?= h($organizationMember->modified) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>