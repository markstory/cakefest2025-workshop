<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IssueComment $issueComment
 * @var \Cake\Collection\CollectionInterface|string[] $issues
 * @var \Cake\Collection\CollectionInterface|string[] $users
 */
?>
<div class="grid grid-cols-3 gap-2 pt-5">
    <aside class="col-span-1 flex flex-col gap-2">
        <h4 class="text-xl pb-2"><?= __('Actions') ?></h4>
        <?= $this->Html->link(__('List Issue Comments'), ['action' => 'index']) ?>
    </aside>
    <div class="col-span-2">
        <div class="w-full">
            <?= $this->Form->create($issueComment) ?>
            <fieldset>
                <legend class="font-bold text-lg"><?= __('Add Issue Comment') ?></legend>
                <?php
                    echo $this->Form->control('issue_id', ['options' => $issues]);
                    echo $this->Form->control('user_id', ['options' => $users]);
                    echo $this->Form->control('description');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>