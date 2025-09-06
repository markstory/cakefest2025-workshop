<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Issue $issue
 * @var string[]|\Cake\Collection\CollectionInterface $projects
 * @var string[]|\Cake\Collection\CollectionInterface $labels
 */
?>
<div class="flex justify-between">
    <div class="flex gap-2 mb-3">
        <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Issues')]) ?>
        <h3 class="font-bold text-xl"><?= __('Edit Issue') ?></h3>
    </div>
    <?= $this->element('components/drop-down', [
        'id' => 'issue-view-action-menu',
        'label' => __('Actions'),
        'content' => function () use ($issue): void {
            echo $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $issue->id],
                [
                    'confirm' => __('Are you sure you want to delete # {0}?', $issue->id),
                    'class' => 'p-2 hover:text-red-800', 'role' => 'menuitem',
                ]
            );
        },
    ]); ?>
</div>

<div class="w-full">
    <?= $this->Form->create($issue) ?>
    <fieldset>
        <?php
            echo $this->Form->control('project_id', ['options' => $projects]);
            echo $this->Form->control('assigned_user_id');
            echo $this->Form->control('slug');
            echo $this->Form->control('title');
            echo $this->Form->control('description');
            echo $this->Form->control('labels._ids', ['options' => $labels]);
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit'), ['class' => 'bg-red-800 p-2 text-white rounded-sm']) ?>
    <?= $this->Form->end() ?>
</div>