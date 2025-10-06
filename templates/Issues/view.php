<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Issue $issue
 */
?>
<div class="grid grid-cols-3 gap-2 pt-5">
    <aside class="col-span-1 flex flex-col gap-2 pr-2">
        <h4 class="text-xl mb-1"><?= __('Actions') ?></h4>
        <?= $this->Html->link(__('Edit Issue'), ['action' => 'edit', $issue->id], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Form->postLink(__('Delete Issue'), ['action' => 'delete', $issue->id], ['confirm' => __('Are you sure you want to delete # {0}?', $issue->id), 'class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('List Issues'), ['action' => 'index'], ['class' => 'hover:text-red-800']) ?>
        <?= $this->Html->link(__('New Issue'), ['action' => 'add'], ['class' => 'hover:text-red-800']) ?>
    </aside>
    <div class="col-span-2">
        <div class="w-full">
            <h3 class="font-bold text-xl mb-3"><?= h($issue->title) ?></h3>
            <table class="w-full">
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Project') ?></th>
                    <td><?= $issue->hasValue('project') ? $this->Html->link($issue->project->name, ['controller' => 'Projects', 'action' => 'view', $issue->project->id], ['class' => 'hover:text-red-800']) : '' ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Slug') ?></th>
                    <td><?= h($issue->slug) ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Title') ?></th>
                    <td><?= h($issue->title) ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Id') ?></th>
                    <td><?= $this->Number->format($issue->id) ?></td>
                </tr>
                <tr class="*:pb-2">
                    <th class="text-left"><?= __('Assigned User Id') ?></th>
                    <td><?= $issue->assigned_user_id === null ? '' : $this->Number->format($issue->assigned_user_id) ?></td>
                </tr>
                <tr>
                    <th class="text-left pb-2"><?= __('Created') ?></th>
                    <td><?= h($issue->created) ?></td>
                </tr>
                <tr>
                    <th class="text-left pb-2"><?= __('Modified') ?></th>
                    <td><?= h($issue->modified) ?></td>
                </tr>
            </table>
            <div class="text pb-2">
                <strong><?= __('Description') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($issue->description)); ?>
                </blockquote>
            </div>
            <div class="mt-5">
                <h4 class="text-xl mb-2"><?= __('Related Labels') ?></h4>
                <?php if (!empty($issue->labels)) : ?>
                    <table class="w-full">
                        <tr>
                            <th class="text-left pb-2"><?= __('Id') ?></th>
                            <th class="text-left pb-2"><?= __('Organization Id') ?></th>
                            <th class="text-left pb-2"><?= __('Slug') ?></th>
                            <th class="text-left pb-2"><?= __('Color') ?></th>
                            <th class="text-left pb-2"><?= __('Created') ?></th>
                            <th class="text-left pb-2"><?= __('Modified') ?></th>
                            <th class="text-left pb-2"><?= __('Title') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($issue->labels as $label) : ?>
                        <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                            <td ><?= h($label->id) ?></td>
                            <td ><?= h($label->organization_id) ?></td>
                            <td ><?= h($label->slug) ?></td>
                            <td ><?= h($label->color) ?></td>
                            <td ><?= h($label->created) ?></td>
                            <td ><?= h($label->modified) ?></td>
                            <td ><?= h($label->title) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Labels', 'action' => 'view', $label->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Labels', 'action' => 'edit', $label->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Labels', 'action' => 'delete', $label->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $label->id),
                                        'class' => 'hover:text-red-800',
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                <?php endif; ?>
            </div>
            <div class="mt-5">
                <h4 class="text-xl mb-2"><?= __('Related Issue Activities') ?></h4>
                <?php if (!empty($issue->issue_activities)) : ?>
                    <table class="w-full">
                        <tr>
                            <th class="text-left pb-2"><?= __('Id') ?></th>
                            <th class="text-left pb-2"><?= __('Issue Id') ?></th>
                            <th class="text-left pb-2"><?= __('Activity Type') ?></th>
                            <th class="text-left pb-2"><?= __('Created') ?></th>
                            <th class="text-left pb-2"><?= __('Modified') ?></th>
                            <th class="text-left pb-2"><?= __('Description') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($issue->issue_activities as $issueActivity) : ?>
                        <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                            <td ><?= h($issueActivity->id) ?></td>
                            <td ><?= h($issueActivity->issue_id) ?></td>
                            <td ><?= h($issueActivity->activity_type) ?></td>
                            <td ><?= h($issueActivity->created) ?></td>
                            <td ><?= h($issueActivity->modified) ?></td>
                            <td ><?= h($issueActivity->description) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'IssueActivities', 'action' => 'view', $issueActivity->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'IssueActivities', 'action' => 'edit', $issueActivity->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'IssueActivities', 'action' => 'delete', $issueActivity->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $issueActivity->id),
                                        'class' => 'hover:text-red-800',
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                <?php endif; ?>
            </div>
            <div class="mt-5">
                <h4 class="text-xl mb-2"><?= __('Related Issue Comments') ?></h4>
                <?php if (!empty($issue->issue_comments)) : ?>
                    <table class="w-full">
                        <tr>
                            <th class="text-left pb-2"><?= __('Id') ?></th>
                            <th class="text-left pb-2"><?= __('Issue Id') ?></th>
                            <th class="text-left pb-2"><?= __('User Id') ?></th>
                            <th class="text-left pb-2"><?= __('Description') ?></th>
                            <th class="text-left pb-2"><?= __('Created') ?></th>
                            <th class="text-left pb-2"><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($issue->issue_comments as $issueComment) : ?>
                        <tr class="odd:bg-white even:bg-gray-50 *:py-2 *:px-1">
                            <td ><?= h($issueComment->id) ?></td>
                            <td ><?= h($issueComment->issue_id) ?></td>
                            <td ><?= h($issueComment->user_id) ?></td>
                            <td ><?= h($issueComment->description) ?></td>
                            <td ><?= h($issueComment->created) ?></td>
                            <td ><?= h($issueComment->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'IssueComments', 'action' => 'view', $issueComment->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'IssueComments', 'action' => 'edit', $issueComment->id], ['class' => 'hover:text-red-800']) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'IssueComments', 'action' => 'delete', $issueComment->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $issueComment->id),
                                        'class' => 'hover:text-red-800',
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>