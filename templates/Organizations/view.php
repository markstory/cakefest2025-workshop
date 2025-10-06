<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Organization $organization
 */
?>
<div class="grid grid-cols-3 gap-2 pt-5">
    <aside class="col-span-1 flex flex-col gap-2 pr-2">
        <h4 class="text-xl mb-1"><?= __('Actions') ?></h4>
        <?= $this->Html->link(__('Edit Organization'), ['action' => 'edit', $organization->id], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Form->postLink(__('Delete Organization'), ['action' => 'delete', $organization->id], ['confirm' => __('Are you sure you want to delete # {0}?', $organization->id), 'class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('List Organizations'), ['action' => 'index'], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('New Organization'), ['action' => 'add'], ['class' => 'hover:text-red-800']) ?>
    </aside>
    <div class="col-span-2">
        <div class="w-full">
            <h3 class="font-bold text-xl mb-3"><?= h($organization->name) ?></h3>
            <table class="w-full">
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Slug') ?></th>
                    <td><?= h($organization->slug) ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Name') ?></th>
                    <td><?= h($organization->name) ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Id') ?></th>
                    <td><?= $this->Number->format($organization->id) ?></td>
                </tr>
                <tr>
                    <th class="text-left pb-2"><?= __('Created') ?></th>
                    <td><?= h($organization->created) ?></td>
                </tr>
                <tr>
                    <th class="text-left pb-2"><?= __('Modified') ?></th>
                    <td><?= h($organization->modified) ?></td>
                </tr>
            </table>
            <div class="mt-5">
                <h4 class="text-xl mb-2"><?= __('Related Labels') ?></h4>
                <?php if (!empty($organization->labels)) : ?>
                    <table class="w-full">
                        <tr>
                            <th class="text-left pb-2"><?= __('Id') ?></th>
                            <th class="text-left pb-2"><?= __('Organization Id') ?></th>
                            <th class="text-left pb-2"><?= __('Slug') ?></th>
                            <th class="text-left pb-2"><?= __('Color') ?></th>
                            <th class="text-left pb-2"><?= __('Created') ?></th>
                            <th class="text-left pb-2"><?= __('Modified') ?></th>
                            <th class="text-left pb-2"><?= __('Title') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($organization->labels as $label) : ?>
                        <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                            <td ><?= h($label->id) ?></td>
                            <td ><?= h($label->organization_id) ?></td>
                            <td ><?= h($label->slug) ?></td>
                            <td ><?= h($label->color) ?></td>
                            <td ><?= h($label->created) ?></td>
                            <td ><?= h($label->modified) ?></td>
                            <td ><?= h($label->title) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Labels', 'action' => 'view', $label->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Labels', 'action' => 'edit', $label->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Labels', 'action' => 'delete', $label->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $label->id),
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
            <div class="mt-5">
                <h4 class="text-xl mb-2"><?= __('Related Projects') ?></h4>
                <?php if (!empty($organization->projects)) : ?>
                    <table class="w-full">
                        <tr>
                            <th class="text-left pb-2"><?= __('Id') ?></th>
                            <th class="text-left pb-2"><?= __('Organization Id') ?></th>
                            <th class="text-left pb-2"><?= __('Slug') ?></th>
                            <th class="text-left pb-2"><?= __('Name') ?></th>
                            <th class="text-left pb-2"><?= __('Created') ?></th>
                            <th class="text-left pb-2"><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($organization->projects as $project) : ?>
                        <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                            <td ><?= h($project->id) ?></td>
                            <td ><?= h($project->organization_id) ?></td>
                            <td ><?= h($project->slug) ?></td>
                            <td ><?= h($project->name) ?></td>
                            <td ><?= h($project->created) ?></td>
                            <td ><?= h($project->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Projects', 'action' => 'view', $project->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Projects', 'action' => 'edit', $project->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Projects', 'action' => 'delete', $project->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $project->id),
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