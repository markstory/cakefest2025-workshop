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
    <dialog class="bg-transparent flex items-center justify-center mt-8">
<?php endif; ?>
    <div class="bg-white p-6 rounded-md shadow-lg"
        role="dialog"
        aria-modal="true">
        <?= $this->fetch('content') ?>
    </div>
<?php if ($isHtmx) : ?>
    </dialog>
</modal-window>
<?php endif; ?>
