<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>

<div class="w-full">
    <div class="flex justify-between">
        <div class="flex gap-2 mb-3">
            <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Users')]) ?>
            <h3 class="font-bold text-xl"><?= h($user->name) ?></h3>
        </div>
        <?= $this->element('components/drop-down', [
            'id' => 'user-view-action-menu',
            'label' => __('Actions'),
            'content' => function () use ($user): void {
                echo $this->Html->link(
                    __('Edit User'),
                    ['action' => 'edit', $user->id],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
                echo $this->Html->link(
                    __('Impersonate User'),
                    ['action' => 'impersonate', $user->id],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
                echo $this->Html->link(
                    __('Delete User'),
                    ['action' => 'deleteConfirm', $user->id],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
            },
        ]); ?>

    </div>
    <table>
        <tr class="*:pb-2">
            <th class="text-left pr-2"><?= __('Name') ?></th>
            <td><?= h($user->name) ?></td>
        </tr>
        <tr class="*:pb-2">
            <th class="text-left pr-2"><?= __('Email') ?></th>
            <td><?= h($user->email) ?></td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Email Verified') ?></th>
            <td><?= $user->email_verified ? '✔' : '✖'; ?></td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Last Active') ?></th>
            <td><?= h($user->last_active) ?></td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Created') ?></th>
            <td><?= h($user->created) ?></td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Modified') ?></th>
            <td><?= h($user->modified) ?></td>
        </tr>
    </table>


    <div class="mt-5">
        <h4 class="text-xl mb-2"><?= __('Issue Comments') ?></h4>
        <?php if (!empty($user->issue_comments)) : ?>
            <table class="w-full">
                <tr>
                    <th class="text-left pb-2"><?= __('Issue Id') ?></th>
                    <th class="text-left pb-2"><?= __('User Id') ?></th>
                    <th class="text-left pb-2"><?= __('Description') ?></th>
                    <th class="text-left pb-2"><?= __('Created') ?></th>
                    <th class="text-left pb-2"><?= __('Modified') ?></th>
                    <th class="text-left pb-2"><?= __('Issue') ?></th>
                    <th class="text-left pb-2"><?= __('User') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
                <?php foreach ($user->issue_comments as $issueComment) : ?>
                <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                    <td class="text-right"><?= $this->Number->format($issueComment->issue_id) ?></td>
                    <td class="text-right"><?= $this->Number->format($issueComment->user_id) ?></td>
                    <td class="text-left"><?= h($issueComment->description) ?></td>
                    <td class="text-left"><?= h($issueComment->created) ?></td>
                    <td class="text-left"><?= h($issueComment->modified) ?></td>
                    <td class="text-left"><?= h($issueComment->issue) ?></td>
                    <td class="text-left"><?= h($issueComment->user) ?></td>
                    <td class="text-right">
                        <?= $this->Html->link(__('View'), ['controller' => 'IssueComments', 'action' => 'view', $issueComment->id], ['class' => 'hover:text-red-800']) ?>
                        <?= $this->Html->link(__('Edit'), ['controller' => 'IssueComments', 'action' => 'edit', $issueComment->id], ['class' => 'hover:text-red-800']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else : ?>
            <p class="m-4 p-2 bg-gray-100"><?= __('No issue comments found.') ?></p>
        <?php endif; ?>
    </div>
    <div class="mt-5">
        <h4 class="text-xl mb-2"><?= __('Organization Members') ?></h4>
        <?php if (!empty($user->organization_members)) : ?>
            <table class="w-full">
                <tr>
                    <th class="text-left pb-2"><?= __('User Id') ?></th>
                    <th class="text-left pb-2"><?= __('Role') ?></th>
                    <th class="text-left pb-2"><?= __('Created') ?></th>
                    <th class="text-left pb-2"><?= __('Modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
                <?php foreach ($user->organization_members as $organizationMember) : ?>
                <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                    <td class="text-right"><?= $this->Number->format($organizationMember->user_id) ?></td>
                    <td class="text-center"><?= $organizationMember->role === null ? '' : h($organizationMember->role->label()) ?></td>
                    <td class="text-left"><?= h($organizationMember->created) ?></td>
                    <td class="text-left"><?= h($organizationMember->modified) ?></td>
                    <td class="text-right">
                        <?= $this->Html->link(__('View'), ['controller' => 'OrganizationMembers', 'action' => 'view', $organizationMember->id], ['class' => 'hover:text-red-800']) ?>
                        <?= $this->Html->link(__('Edit'), ['controller' => 'OrganizationMembers', 'action' => 'edit', $organizationMember->id], ['class' => 'hover:text-red-800']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else : ?>
            <p class="m-4 p-2 bg-gray-100"><?= __('No organization members found.') ?></p>
        <?php endif; ?>
    </div>
</div>