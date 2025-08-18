<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IssuesLabel $issuesLabel
 * @var string[]|\Cake\Collection\CollectionInterface $issues
 * @var string[]|\Cake\Collection\CollectionInterface $labels
 */
?>
<div class="grid grid-cols-3 gap-2 pt-5">
    <aside class="col-span-1 flex flex-col gap-2">
        <h4 class="text-xl pb-2"><?= __('Actions') ?></h4>
        <?= $this->Form->postLink(
            __('Delete'),
            ['action' => 'delete', $issuesLabel->id],
            ['confirm' => __('Are you sure you want to delete # {0}?', $issuesLabel->id)]
        ) ?>
        <?= $this->Html->link(__('List Issues Labels'), ['action' => 'index']) ?>
    </aside>
    <div class="col-span-2">
        <div class="w-full">
            <?= $this->Form->create($issuesLabel) ?>
            <fieldset>
                <legend class="font-bold text-lg"><?= __('Edit Issues Label') ?></legend>
                <?php
                    echo $this->Form->control('issue_id', ['options' => $issues]);
                    echo $this->Form->control('label_id', ['options' => $labels]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>