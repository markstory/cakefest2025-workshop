<?php
declare(strict_types=1);
/**
* @var \App\Model\Entity\Issue $issue
* @var \App\View\AppView $this
*/
$lastItem = null;
?>
<div class="mt-5" id="issue-stream">
    <h4 class="text-xl mb-2"><?= __('Issue Stream') ?></h4>
    <?php if (!empty($issue->issue_activities)) : ?>
        <?php
        end($issue->issue_activities);
        $lastItem = current($issue->issue_activities);
        reset($issue->issue_activities);
        ?>
        <?php foreach ($issue->issue_activities as $issueActivity) : ?>
        <div class="mb-1 flex gap-2">
            <span class="font-bold"><?= h($issueActivity->created) ?></span>
            <span class=""><?= h($issueActivity?->activity_type->label() ?? '') ?></span>
        </div>
        <div class="mb-3 flex gap-2">
            <span class=""><?= h($issueActivity->description) ?></span>
        </div>
        <?php endforeach; ?>
    <?php else : ?>
        <p class="m-4 p-2 bg-gray-100"><?= __('No issue activities found.') ?></p>
    <?php endif; ?>
</div>
<?php
$streamUrl = $this->Url->build([
    'controller' => 'Issues',
    'action' => 'stream',
    $issue->id,
    '?' => ['from' => $lastItem?->created],
]);
?>
<issue-stream href="<?= h($streamUrl) ?>" target="#issue-stream"></issue-stream>
