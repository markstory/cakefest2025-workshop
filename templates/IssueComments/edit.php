<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\IssueComment $issueComment
 * @var string[]|\Cake\Collection\CollectionInterface $issues
 * @var string[]|\Cake\Collection\CollectionInterface $users
 */
?>
<div class="grid grid-cols-3 gap-2 pt-5">
    <aside class="col-span-1 flex flex-col gap-2">
        <h4 class="text-xl pb-2"><?= __('Actions') ?></h4>
        <?= $this->Form->postLink(
            __('Delete'),
            ['action' => 'delete', $issueComment->id],
            ['confirm' => __('Are you sure you want to delete # {0}?', $issueComment->id)]
        ) ?>
        <?= $this->Html->link(__('List Issue Comments'), ['action' => 'index']) ?>
    </aside>
    <div class="col-span-2">
        <div class="w-full">
            <?= $this->Form->create($issueComment) ?>
            <fieldset>
                <legend class="font-bold text-lg"><?= __('Edit Issue Comment') ?></legend>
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