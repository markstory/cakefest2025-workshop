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
    'class' => 'confirm-dialog',
    'data-testid' => 'confirm-dialog',
]);
?>
<?= $this->Form->create(null, ['url' => $target]) ?>
<h2><?= $title ?></h2>
<p><?= $description ?></p>
<div class="button-bar-right">
    <?= $this->Html->link('Cancel', '#', [
        'modal-close' => 'true',
        'class' => 'rounded-sm hover:bg-gray-100 p-2',
        'data-testid' => 'confirm-cancel',
        'tabindex' => 0,
    ]) ?>
    <?= $this->Form->button('Ok', [
        'type' => 'submit',
        'class' => 'rounded-sm bg-red-200 p-2 hover:bg-red-300',
        'data-testid' => 'confirm-proceed',
    ]) ?>
</div>
<?= $this->Form->end() ?>
