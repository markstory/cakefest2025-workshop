<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Issue $issue
 * @var string[]|\Cake\Collection\CollectionInterface $projects
 * @var string[]|\Cake\Collection\CollectionInterface $labels
 */
?>
<div class="grid grid-cols-3 gap-2 pt-5">
    <aside class="col-span-1 flex flex-col gap-2">
        <h4 class="text-xl pb-2"><?= __('Actions') ?></h4>
        <?= $this->Form->postLink(
            __('Delete'),
            ['action' => 'delete', $issue->id],
            ['confirm' => __('Are you sure you want to delete # {0}?', $issue->id)]
        ) ?>
        <?= $this->Html->link(__('List Issues'), ['action' => 'index']) ?>
    </aside>
    <div class="col-span-2">
        <div class="w-full">
            <?= $this->Form->create($issue) ?>
            <fieldset>
                <legend class="font-bold text-lg"><?= __('Edit Issue') ?></legend>
                <?php
                    echo $this->Form->control('project_id', ['options' => $projects]);
                    echo $this->Form->control('assigned_user_id');
                    echo $this->Form->control('slug');
                    echo $this->Form->control('title');
                    echo $this->Form->control('description');
                    echo $this->Form->control('labels._ids', ['options' => $labels]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>