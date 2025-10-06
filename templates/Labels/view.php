<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Label $label
 */
?>
<div class="grid grid-cols-3 gap-2 pt-5">
    <aside class="col-span-1 flex flex-col gap-2 pr-2">
        <h4 class="text-xl mb-1"><?= __('Actions') ?></h4>
        <?= $this->Html->link(__('Edit Label'), ['action' => 'edit', $label->id], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Form->postLink(__('Delete Label'), ['action' => 'delete', $label->id], ['confirm' => __('Are you sure you want to delete # {0}?', $label->id), 'class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('List Labels'), ['action' => 'index'], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('New Label'), ['action' => 'add'], ['class' => 'hover:text-red-800']) ?>
    </aside>
    <div class="col-span-2">
        <div class="w-full">
            <h3 class="font-bold text-xl mb-3"><?= h($label->slug) ?></h3>
            <table class="w-full">
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Organization') ?></th>
                    <td><?= $label->hasValue('organization') ? $this->Html->link($label->organization->name, ['controller' => 'Organizations', 'action' => 'view', $label->organization->id], ['class' => 'hover:text-red-800']) : '' ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Slug') ?></th>
                    <td><?= h($label->slug) ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Color') ?></th>
                    <td><?= h($label->color) ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Title') ?></th>
                    <td><?= h($label->title) ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Id') ?></th>
                    <td><?= $this->Number->format($label->id) ?></td>
                </tr>
                <tr>
                    <th class="text-left pb-2"><?= __('Created') ?></th>
                    <td><?= h($label->created) ?></td>
                </tr>
                <tr>
                    <th class="text-left pb-2"><?= __('Modified') ?></th>
                    <td><?= h($label->modified) ?></td>
                </tr>
            </table>
            <div class="mt-5">
                <h4 class="text-xl mb-2"><?= __('Related Issues') ?></h4>
                <?php if (!empty($label->issues)) : ?>
                    <table class="w-full">
                        <tr>
                            <th class="text-left pb-2"><?= __('Id') ?></th>
                            <th class="text-left pb-2"><?= __('Project Id') ?></th>
                            <th class="text-left pb-2"><?= __('Assigned User Id') ?></th>
                            <th class="text-left pb-2"><?= __('Slug') ?></th>
                            <th class="text-left pb-2"><?= __('Title') ?></th>
                            <th class="text-left pb-2"><?= __('Description') ?></th>
                            <th class="text-left pb-2"><?= __('Created') ?></th>
                            <th class="text-left pb-2"><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($label->issues as $issue) : ?>
                        <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                            <td ><?= h($issue->id) ?></td>
                            <td ><?= h($issue->project_id) ?></td>
                            <td ><?= h($issue->assigned_user_id) ?></td>
                            <td ><?= h($issue->slug) ?></td>
                            <td ><?= h($issue->title) ?></td>
                            <td ><?= h($issue->description) ?></td>
                            <td ><?= h($issue->created) ?></td>
                            <td ><?= h($issue->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Issues', 'action' => 'view', $issue->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Issues', 'action' => 'edit', $issue->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Issues', 'action' => 'delete', $issue->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $issue->id),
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