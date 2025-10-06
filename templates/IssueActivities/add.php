<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IssueActivity $issueActivity
 * @var \Cake\Collection\CollectionInterface|string[] $issues
 */
?>
<div class="grid grid-cols-3 gap-2 pt-5">
    <aside class="col-span-1 flex flex-col gap-2">
        <h4 class="text-xl pb-2"><?= __('Actions') ?></h4>
        <?= $this->Html->link(__('List Issue Activities'), ['action' => 'index']) ?>
    </aside>
    <div class="col-span-2">
        <div class="w-full">
            <?= $this->Form->create($issueActivity) ?>
            <fieldset>
                <legend class="font-bold text-lg"><?= __('Add Issue Activity') ?></legend>
                <?php
                    echo $this->Form->control('issue_id', ['options' => $issues]);
                    echo $this->Form->control('activity_type');
                    echo $this->Form->control('description');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>