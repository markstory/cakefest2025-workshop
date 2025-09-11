<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Organization $organization
 */
?>

<div class="w-full">
    <div class="flex justify-between">
        <div class="flex gap-2 mb-3">
            <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Organizations')]) ?>
            <h3 class="font-bold text-xl"><?= h($organization->name) ?></h3>
        </div>
        <?= $this->element('components/drop-down', [
            'id' => 'organization-view-action-menu',
            'label' => __('Actions'),
            'content' => function () use ($organization): void {
                echo $this->Html->link(
                    __('Edit Organization'),
                    ['action' => 'edit', $organization->slug],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
                echo $this->Html->link(
                    __('Delete Organization'),
                    ['action' => 'deleteConfirm', $organization->slug],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
                echo $this->Html->link(
                    __('New Organization'),
                    ['action' => 'add'],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
            },
        ]); ?>

    </div>
    <table>
        <tr class="*:pb-2">
            <th class="text-left pr-2"><?= __('Slug') ?></th>
            <td><?= h($organization->slug) ?></td>
        </tr>
        <tr class="*:pb-2">
            <th class="text-left pr-2"><?= __('Name') ?></th>
            <td><?= h($organization->name) ?></td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Created') ?></th>
            <td><?= h($organization->created) ?></td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Modified') ?></th>
            <td><?= h($organization->modified) ?></td>
        </tr>
    </table>


    <div class="mt-5">
        <h4 class="text-xl mb-2"><?= __('Labels') ?></h4>
        <?php if (!empty($organization->labels)) : ?>
            <table class="w-full">
                <tr>
                    <th class="text-left pb-2"><?= __('Title') ?></th>
                    <th class="text-left pb-2"><?= __('Created') ?></th>
                    <th class="text-left pb-2"><?= __('Modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
                <?php foreach ($organization->labels as $label) : ?>
                <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                <td class="text-left">
                    <?= $this->Html->link(
                        h($label->title),
                        ['controller' => 'Labels', 'action' => 'view', $label->slug],
                        ['class' => 'hover:text-red-800']
                    ); ?>
                </td>
                <td class="text-left"><?= h($label->created) ?></td>
                <td class="text-left"><?= h($label->modified) ?></td>
                    <td class="text-right">
                        <?= $this->Html->link(__('View'), ['controller' => 'Labels', 'action' => 'view', $label->slug], ['class' => 'hover:text-red-800']) ?>
                        <?= $this->Html->link(__('Edit'), ['controller' => 'Labels', 'action' => 'edit', $label->slug], ['class' => 'hover:text-red-800']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
    <div class="mt-5">
        <h4 class="text-xl mb-2"><?= __('Organization Members') ?></h4>
        <?php if (!empty($organization->organization_members)) : ?>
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
                <?php foreach ($organization->organization_members as $organizationMember) : ?>
                <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                <td class="text-right"><?= $this->Number->format($organizationMember->id) ?></td>
                <td class="text-right"><?= $this->Number->format($organizationMember->organization_id) ?></td>
                <td class="text-right"><?= $this->Number->format($organizationMember->user_id) ?></td>
                <td class="text-left">
                    <?= $this->Html->link(
                        h($organizationMember->role),
                        ['controller' => 'OrganizationMembers', 'action' => 'view', $organizationMember->i],
                        ['class' => 'hover:text-red-800']
                    ); ?>
                </td>
                <td class="text-left"><?= h($organizationMember->created) ?></td>
                <td class="text-left"><?= h($organizationMember->modified) ?></td>
                    <td class="text-right">
                        <?= $this->Html->link(__('View'), ['controller' => 'OrganizationMembers', 'action' => 'view', $organizationMember->i], ['class' => 'hover:text-red-800']) ?>
                        <?= $this->Html->link(__('Edit'), ['controller' => 'OrganizationMembers', 'action' => 'edit', $organizationMember->i], ['class' => 'hover:text-red-800']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
    <div class="mt-5">
        <h4 class="text-xl mb-2"><?= __('Projects') ?></h4>
        <?php if (!empty($organization->projects)) : ?>
            <table class="w-full">
                <tr>
                    <th class="text-left pb-2"><?= __('Slug') ?></th>
                    <th class="text-left pb-2"><?= __('Name') ?></th>
                    <th class="text-left pb-2"><?= __('Created') ?></th>
                    <th class="text-left pb-2"><?= __('Modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
                <?php foreach ($organization->projects as $project) : ?>
                <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                <td class="text-left"><?= h($project->slug) ?></td>
                <td class="text-left">
                    <?= $this->Html->link(
                        h($project->name),
                        ['controller' => 'Projects', 'action' => 'view', $project->slug],
                        ['class' => 'hover:text-red-800']
                    ); ?>
                </td>
                <td class="text-left"><?= h($project->created) ?></td>
                <td class="text-left"><?= h($project->modified) ?></td>
                    <td class="text-right">
                        <?= $this->Html->link(__('View'), ['controller' => 'Projects', 'action' => 'view', $project->slug], ['class' => 'hover:text-red-800']) ?>
                        <?= $this->Html->link(__('Edit'), ['controller' => 'Projects', 'action' => 'edit', $project->slug], ['class' => 'hover:text-red-800']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</div>