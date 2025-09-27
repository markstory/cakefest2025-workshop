<?php
declare(strict_types=1);
/**
* @var \App\Model\Entity\Issue $issue
* @var \App\View\AppView $this
*/
?>
<div class="flex flex-column">
    STREAEEMM
    <div class="mt-5">
        <h4 class="text-xl mb-2"><?= __('Issue Activities') ?></h4>
        <?php if (!empty($issue->issue_activities)) : ?>
            <table class="w-full">
                <tr>
                    <th class="text-left pb-2"><?= __('Activity Type') ?></th>
                    <th class="text-left pb-2"><?= __('Created') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
                <?php foreach ($issue->issue_activities as $issueActivity) : ?>
                <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                    <td class="text-left">
                        <?= $this->Html->link(
                            h($issueActivity?->activity_type->label() ?? ''),

                            ['controller' => 'IssueActivities', 'action' => 'view', $issueActivity->id],
                            ['class' => 'hover:text-red-800']
                        ); ?>
                    </td>
                    <td class="text-left"><?= h($issueActivity->created) ?></td>
                    <td class="text-right">
                        <?= $this->Html->link(__('View'), ['controller' => 'IssueActivities', 'action' => 'view', $issueActivity->id], ['class' => 'hover:text-red-800']) ?>
                        <?= $this->Html->link(__('Edit'), ['controller' => 'IssueActivities', 'action' => 'edit', $issueActivity->id], ['class' => 'hover:text-red-800']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php else : ?>
            <p class="m-4 p-2 bg-gray-100"><?= __('No issue activities found.') ?></p>
        <?php endif; ?>
    </div>
</div>
