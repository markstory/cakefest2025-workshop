<?php
declare(strict_types=1);
/**
 * @var \Cake\View\View $this
 * @var \Cake\View\Helper\HtmlHelper $this->Html
 * @var array|null $dialogOptions additional options for the dialog element. deletion-confirm uses this.
*/
?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>
    <?= $this->ViteAsset->css('style.css') ?>
    <?= $this->ViteAsset->script('resources/js/app.ts') ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body class="bg-gray-500">
<!-- TODO: Use <modal-window> -->
<div class="grid grid-cols-3 grid-rows-3">
    <?php // This should use Html->tag('dialog', $content) in the future ?>
    <div class="row-start-2 col-start-2 bg-white p-6 rounded-md shadow-lg"
        role="dialog"
        aria-modal="true">
        <?= $this->fetch('content') ?>
    </div>
</div>
