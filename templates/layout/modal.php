<?php
declare(strict_types=1);
/**
 * @var \Cake\View\View $this
 * @var \Cake\View\Helper\HtmlHelper $this->Html
 * @var array|null $dialogOptions additional options for the dialog element. deletion-confirm uses this.
*/
$isHtmx = $this->getRequest()->getHeaderLine('HX-Request') === 'true';
if (!$isHtmx) :
    $this->extend('dialog');
endif;
?>
<?php if ($isHtmx) : ?>
<modal-window>
    <dialog class="bg-transparent grid grid-cols-3 grid-rows-3 h-full">
<?php endif; ?>
<div class="row-start-2 col-start-2 bg-white p-6 rounded-md shadow-lg"
    role="dialog"
    aria-modal="true">
    <?= $this->fetch('content') ?>
</div>
<?php if ($isHtmx) : ?>
    </dialog>
</modal-window>
<?php endif; ?>
