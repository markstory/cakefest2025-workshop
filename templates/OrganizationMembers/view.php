<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\OrganizationMember $organizationMember
 */
?>

<div class="pt-5">
    <div class="w-full">
        <div class="flex justify-between">
            <div class="flex gap-2 mb-3">
                <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Organization Members')]) ?>
                <h3 class="font-bold text-xl"><?= h($organizationMember->role) ?></h3>
            </div>
            <?= $this->element('components/drop-down', [
                'id' => 'organizationMember-view-action-menu',
                'label' => __('Actions'),
                'content' => function () use ($organizationMember) {
                    echo $this->Html->link(
                        __('Edit Organization Member'),
                        ['action' => 'edit', $organizationMember->id],
                        ['class' => 'p-2 hover:text-red-800', 'role' => 'menuitem']
                    );
                    echo $this->Form->postLink(
                        __('Delete Organization Member'),
                        ['action' => 'delete', $organizationMember->id],
                        [
                            'confirm' => __('Are you sure you want to delete # {0}?', $organizationMember->id),
                            'class' => 'p-2 hover:text-red-800',
                            'role' => 'menuitem',
                        ]
                    );
                    echo $this->Html->link(
                        __('New Organization Member'),
                        ['action' => 'add'],
                        ['class' => 'p-2 hover:text-red-800', 'role' => 'menuitem']
                    );
                }
            ]); ?>

        </div>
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