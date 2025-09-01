<?php
declare(strict_types=1);
/**
 * @var string $id
 * @var string $label
 * @var \Closure $content
 */
?>
<drop-down>
    <button
        class="rounded-sm p-2 hover:bg-gray-100 hover:cursor-pointer"
        aria-haspopup="true"
        aria-controls="<?= h($id) ?>"
        type="button"
    >
        <?= h($label) ?>
    </button>
    <drop-down-menu id="<?= h($id) ?>" role="menu" class="flex flex-column bg-white shadow-md border border-gray-400 rounded-sm z-50 *:block">
        <?php
        $result = $content();
        if (is_string($result)) {
            echo $result;
        }
        ?>
    </drop-down-menu>
</drop-down>
