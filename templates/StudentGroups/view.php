<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\StudentGroup $studentGroup
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Student Group'), ['action' => 'edit', $studentGroup->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Student Group'), ['action' => 'delete', $studentGroup->id], ['confirm' => __('Are you sure you want to delete # {0}?', $studentGroup->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Student Groups'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Student Group'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="studentGroups view content">
            <h3><?= h($studentGroup->Array) ?></h3>
            <table>
                <tr>
                    <th><?= __('Student') ?></th>
                    <td><?= $studentGroup->has('student') ? $this->Html->link($studentGroup->student->name, ['controller' => 'Students', 'action' => 'view', $studentGroup->student->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('User Group') ?></th>
                    <td><?= $studentGroup->has('user_group') ? $this->Html->link($studentGroup->user_group->name, ['controller' => 'UserGroups', 'action' => 'view', $studentGroup->user_group->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($studentGroup->id) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
