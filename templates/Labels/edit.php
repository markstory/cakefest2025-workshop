<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Label $label
 * @var string[]|\Cake\Collection\CollectionInterface $organizations
 * @var string[]|\Cake\Collection\CollectionInterface $issues
 */
?>
<div class="grid grid-cols-3 gap-2 pt-5">
    <aside class="col-span-1 flex flex-col gap-2">
        <h4 class="text-xl pb-2"><?= __('Actions') ?></h4>
        <?= $this->Form->postLink(
            __('Delete'),
            ['action' => 'delete', $label->id],
            ['confirm' => __('Are you sure you want to delete # {0}?', $label->id)]
        ) ?>
        <?= $this->Html->link(__('List Labels'), ['action' => 'index']) ?>
    </aside>
    <div class="col-span-2">
        <div class="w-full">
            <?= $this->Form->create($label) ?>
            <fieldset>
                <legend class="font-bold text-lg"><?= __('Edit Label') ?></legend>
                <?php
                    echo $this->Form->control('organization_id', ['options' => $organizations]);
                    echo $this->Form->control('slug');
                    echo $this->Form->control('color');
                    echo $this->Form->control('title');
                    echo $this->Form->control('issues._ids', ['options' => $issues]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>