<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\OrganizationMember $organizationMember
 */
?>

<div class="w-full">
    <div class="flex justify-between">
        <div class="flex gap-2 mb-3">
            <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Organization Members')]) ?>
            <h3 class="font-bold text-xl"><?= h($organizationMember->id) ?></h3>
        </div>
        <?= $this->element('components/drop-down', [
            'id' => 'organizationMember-view-action-menu',
            'label' => __('Actions'),
            'content' => function () use ($organizationMember): void {
                echo $this->Html->link(
                    __('Edit Organization Member'),
                    ['action' => 'edit', $organizationMember->id],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
                echo $this->Html->link(
                    __('Delete Organization Member'),
                    ['action' => 'deleteConfirm', $organizationMember->id],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
                echo $this->Html->link(
                    __('New Organization Member'),
                    ['action' => 'add'],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
            },
        ]); ?>

    </div>
    <table>
        <tr class="*:pb-2">
            <th class="text-left pr-2"><?= __('User') ?></th>
            <td><?= $organizationMember->hasValue('user') ? $this->Html->link($organizationMember->user->name, ['controller' => 'Users', 'action' => 'view', $organizationMember->user->id], ['class' => 'hover:text-red-800']) : '' ?></td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Role') ?></th>            <td><?= h($organizationMember->role->label()) ?></td>        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Created') ?></th>
            <td><?= h($organizationMember->created) ?></td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Modified') ?></th>
            <td><?= h($organizationMember->modified) ?></td>
        </tr>
    </table>


</div>