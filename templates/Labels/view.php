<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Label $label
 */
?>

<div class="w-full">
    <div class="flex justify-between">
        <div class="flex gap-2 mb-3">
            <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Labels')]) ?>
            <h3 class="font-bold text-xl"><?= h($label->title) ?></h3>
        </div>
        <?= $this->element('components/drop-down', [
            'id' => 'label-view-action-menu',
            'label' => __('Actions'),
            'content' => function () use ($label): void {
                echo $this->Html->link(
                    __('Edit Label'),
                    ['action' => 'edit', $label->slug],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
                echo $this->Html->link(
                    __('Delete Label'),
                    ['action' => 'deleteConfirm', $label->slug],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
                echo $this->Html->link(
                    __('New Label'),
                    ['action' => 'add'],
                    ['class' => 'p-2 hover:text-red-800 text-left', 'role' => 'menuitem'],
                );
            },
        ]); ?>

    </div>
    <table>
        <tr class="*:pb-2">
            <th class="text-left pr-2"><?= __('Organization') ?></th>
            <td>
            <?php if ($label->hasValue('organization')): ?>
                <?= $this->Html->link(
                    $label->organization->name,
                    ['controller' => 'Organizations', 'action' => 'view', $label->organization->slug],
                    ['class' => 'hover:text-red-800']
                ); ?>
            <?php endif; ?>
            </td>
        </tr>
        <tr class="*:pb-2">
            <th class="text-left pr-2"><?= __('Title') ?></th>
            <td><?= h($label->title) ?></td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Color') ?></th>            <td><?= $label->color === null ? '' : h($label->color->label()) ?></td>        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Created') ?></th>
            <td><?= h($label->created) ?></td>
        </tr>
        <tr>
            <th class="text-left pb-2 pr-2"><?= __('Modified') ?></th>
            <td><?= h($label->modified) ?></td>
        </tr>
    </table>


    <div class="mt-5">
        <h4 class="text-xl mb-2"><?= __('Issues') ?></h4>
        <?php if (!empty($label->issues)) : ?>
            <table class="w-full">
                <tr>
                    <th class="text-left pb-2"><?= __('Title') ?></th>
                    <th class="text-left pb-2"><?= __('Description') ?></th>
                    <th class="text-left pb-2"><?= __('Created') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
                <?php foreach ($label->issues as $issue) : ?>
                <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                    <td class="text-left">
                        <?= $this->Html->link(
                            h($issue->title),
                            ['controller' => 'Issues', 'action' => 'view', $issue->slug],
                            ['class' => 'hover:text-red-800']
                        ); ?>
                    </td>
                    <td class="text-left"><?= h($issue->description) ?></td>
                    <td class="text-left"><?= h($issue->created) ?></td>
                    <td class="text-right">
                        <?= $this->Html->link(__('View'), ['controller' => 'Issues', 'action' => 'view', $issue->slug], ['class' => 'hover:text-red-800']) ?>
                        <?= $this->Html->link(__('Edit'), ['controller' => 'Issues', 'action' => 'edit', $issue->slug], ['class' => 'hover:text-red-800']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else : ?>
            <p class="m-4 p-2 bg-gray-100"><?= __('No issues found.') ?></p>
        <?php endif; ?>
    </div>
</div>