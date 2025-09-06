<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Project $project
 * @var string[]|\Cake\Collection\CollectionInterface $organizations
 */
?>
<div class="flex justify-between">
    <div class="flex gap-2 mb-3">
        <?= $this->Html->link('< ', ['action' => 'index'], ['class' => 'text-xl hover:text-red-800', 'title' => __('List Projects')]) ?>
        <h3 class="font-bold text-xl"><?= __('Edit Project') ?></h3>
    </div>
    <?= $this->element('components/drop-down', [
        'id' => 'project-view-action-menu',
        'label' => __('Actions'),
        'content' => function () use ($project): void {
            echo $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $project->id],
                [
                    'confirm' => __('Are you sure you want to delete # {0}?', $project->id),
                    'class' => 'p-2 hover:text-red-800', 'role' => 'menuitem',
                ]
            );
        },
    ]); ?>
</div>

<div class="w-full">
    <?= $this->Form->create($project) ?>
    <fieldset>
        <?php
            echo $this->Form->control('organization_id', ['options' => $organizations]);
            echo $this->Form->control('slug');
            echo $this->Form->control('name');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit'), ['class' => 'bg-red-800 p-2 text-white rounded-sm']) ?>
    <?= $this->Form->end() ?>
</div>