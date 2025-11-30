<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\TeacherGroup $teacherGroup
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Teacher Group'), ['action' => 'edit', $teacherGroup->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Teacher Group'), ['action' => 'delete', $teacherGroup->id], ['confirm' => __('Are you sure you want to delete # {0}?', $teacherGroup->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Teacher Groups'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Teacher Group'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="teacherGroups view content">
            <h3><?= h($teacherGroup->Array) ?></h3>
            <table>
                <tr>
                    <th><?= __('Teacher') ?></th>
                    <td><?= $teacherGroup->has('teacher') ? $this->Html->link($teacherGroup->teacher->name, ['controller' => 'Teachers', 'action' => 'view', $teacherGroup->teacher->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('User Group') ?></th>
                    <td><?= $teacherGroup->has('user_group') ? $this->Html->link($teacherGroup->user_group->name, ['controller' => 'UserGroups', 'action' => 'view', $teacherGroup->user_group->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($teacherGroup->id) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
