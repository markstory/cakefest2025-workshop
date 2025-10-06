<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="grid grid-cols-3 gap-2 pt-5">
    <aside class="col-span-1 flex flex-col gap-2 pr-2">
        <h4 class="text-xl mb-1"><?= __('Actions') ?></h4>
        <?= $this->Html->link(__('Edit User'), ['action' => 'edit', $user->id], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Form->postLink(__('Delete User'), ['action' => 'delete', $user->id], ['confirm' => __('Are you sure you want to delete # {0}?', $user->id), 'class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('List Users'), ['action' => 'index'], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('New User'), ['action' => 'add'], ['class' => 'hover:text-red-800']) ?>
    </aside>
    <div class="col-span-2">
        <div class="w-full">
            <h3 class="font-bold text-xl mb-3"><?= h($user->name) ?></h3>
            <table class="w-full">
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Email') ?></th>
                    <td><?= h($user->email) ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Name') ?></th>
                    <td><?= h($user->name) ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Id') ?></th>
                    <td><?= $this->Number->format($user->id) ?></td>
                </tr>
                <tr>
                    <th class="text-left pb-2"><?= __('Last Active') ?></th>
                    <td><?= h($user->last_active) ?></td>
                </tr>
                <tr>
                    <th class="text-left pb-2"><?= __('Created') ?></th>
                    <td><?= h($user->created) ?></td>
                </tr>
                <tr>
                    <th class="text-left pb-2"><?= __('Modified') ?></th>
                    <td><?= h($user->modified) ?></td>
                </tr>
                <tr>
                    <th class="text-left pb-2"><?= __('Email Verified') ?></th>
                    <td><?= $user->email_verified ? '✔' : '✖'; ?></td>
                </tr>
            </table>
            <div class="mt-5">
                <h4 class="text-xl mb-2"><?= __('Related Issue Comments') ?></h4>
                <?php if (!empty($user->issue_comments)) : ?>
                    <table class="w-full">
                        <tr>
                            <th class="text-left pb-2"><?= __('Id') ?></th>
                            <th class="text-left pb-2"><?= __('Issue Id') ?></th>
                            <th class="text-left pb-2"><?= __('User Id') ?></th>
                            <th class="text-left pb-2"><?= __('Description') ?></th>
                            <th class="text-left pb-2"><?= __('Created') ?></th>
                            <th class="text-left pb-2"><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($user->issue_comments as $issueComment) : ?>
                        <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                            <td ><?= h($issueComment->id) ?></td>
                            <td ><?= h($issueComment->issue_id) ?></td>
                            <td ><?= h($issueComment->user_id) ?></td>
                            <td ><?= h($issueComment->description) ?></td>
                            <td ><?= h($issueComment->created) ?></td>
                            <td ><?= h($issueComment->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'IssueComments', 'action' => 'view', $issueComment->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'IssueComments', 'action' => 'edit', $issueComment->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'IssueComments', 'action' => 'delete', $issueComment->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $issueComment->id),
                                        'class' => 'hover:text-red-800',
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                <?php endif; ?>
            </div>
            <div class="mt-5">
                <h4 class="text-xl mb-2"><?= __('Related Organization Members') ?></h4>
                <?php if (!empty($user->organization_members)) : ?>
                    <table class="w-full">
                        <tr>
                            <th class="text-left pb-2"><?= __('Id') ?></th>
                            <th class="text-left pb-2"><?= __('Organization Id') ?></th>
                            <th class="text-left pb-2"><?= __('User Id') ?></th>
                            <th class="text-left pb-2"><?= __('Role') ?></th>
                            <th class="text-left pb-2"><?= __('Created') ?></th>
                            <th class="text-left pb-2"><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($user->organization_members as $organizationMember) : ?>
                        <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                            <td ><?= h($organizationMember->id) ?></td>
                            <td ><?= h($organizationMember->organization_id) ?></td>
                            <td ><?= h($organizationMember->user_id) ?></td>
                            <td ><?= h($organizationMember->role) ?></td>
                            <td ><?= h($organizationMember->created) ?></td>
                            <td ><?= h($organizationMember->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'OrganizationMembers', 'action' => 'view', $organizationMember->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'OrganizationMembers', 'action' => 'edit', $organizationMember->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'OrganizationMembers', 'action' => 'delete', $organizationMember->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $organizationMember->id),
                                        'class' => 'hover:text-red-800',
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>