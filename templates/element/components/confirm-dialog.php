<?php
declare(strict_types=1);
/**
 * A generic confirmation dialog.
 *
 * @var string $target The url to submit to
 * @var string $title The title of the dialog
 * @var string $description Body copy
 * @var \Cake\View\View $this
 */

$this->setLayout('modal');

$this->set('closable', false);
$this->set('dialogOptions', [
    'data-testid' => 'confirm-dialog',
]);
$backUrl = $this->request->referer() ?: '/'
?>
<?= $this->Form->create(null, ['url' => $target, 'class' => 'flex flex-col justify-between h-full']) ?>
<div class="pb-3">
    <h2 class="text-xl pb-3"><?= $title ?></h2>
    <p><?= $description ?></p>
</div>
<div class="flex justify-end gap-2">
    <?= $this->Form->button('Ok', [
        'type' => 'submit',
        'class' => 'rounded-sm bg-red-300 p-2 hover:bg-red-400 cursor-pointer',
        'data-testid' => 'confirm-proceed',
    ]) ?>
    <?= $this->Html->link('Cancel', $backUrl, [
        // 'modal-close' => 'true',
        'class' => 'rounded-sm hover:bg-gray-100 p-2',
        'data-testid' => 'confirm-cancel',
        'tabindex' => 0,
    ]) ?>
</div>
<?= $this->Form->end() ?>
