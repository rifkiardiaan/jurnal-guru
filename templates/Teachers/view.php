<section class="content-header">
  <h1>
    Guru
    <small><?php echo __('View'); ?></small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo $this->Url->build(['action' => 'index']); ?>"><i class="fa fa-dashboard"></i> <?php echo __('Home'); ?></a></li>
  </ol>
</section>

<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-md-12">
      <div class="box box-solid">
        <div class="box-header with-border">
          <i class="fa fa-info"></i>
          <h3 class="box-title"><?php echo __('Information'); ?></h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <dl class="dl-horizontal">
            <dt scope="row"><?= __('Nip') ?></dt>
            <dd><?= h($teacher->nip) ?></dd>
            <dt scope="row"><?= __('Nama') ?></dt>
            <dd><?= h($teacher->name) ?></dd>
            <dt scope="row"><?= __('NO HP') ?></dt>
            <dd><?= h($teacher->phone) ?></dd>
            <dt scope="row"><?= __('User') ?></dt>
            <dd><?= $teacher->has('user') ? $this->Html->link($teacher->user->username, ['controller' => 'Users', 'action' => 'view', $teacher->user->id]) : '' ?></dd>
            <dt scope="row"><?= __('ID') ?></dt>
            <dd><?= $this->Number->format($teacher->id) ?></dd>
             <dt scope="row"><?= __('Created') ?></dt>
            <dd><?= h($teacher->created) ?></dd>
             <dt scope="row"><?= __('Modifed') ?></dt>
            <dd><?= h($teacher->modifed) ?></dd>
          </dl>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="box box-solid">
        <div class="box-header with-border">
          <i class="fa fa-share-alt"></i>
          <h3 class="box-title"><?= __('Schedule') ?></h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <?php if (!empty($teacher->schedules)) : ?>
                <div class="table table-hover">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Day') ?></th>
                            <th><?= __('Start Time') ?></th>
                            <th><?= __('End Time') ?></th>
                            <th><?= __('Teacher Id') ?></th>
                            <th><?= __('Class Id') ?></th>
                            <th><?= __('Subject Id') ?></th>
                            <th><?= __('Classroom Id') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($teacher->schedules as $schedules) : ?>
                        <tr>
                            <td><?= h($schedules->id) ?></td>
                            <td><?= h($schedules->day) ?></td>
                            <td><?= h($schedules->start_time) ?></td>
                            <td><?= h($schedules->end_time) ?></td>
                            <td><?= h($schedules->teacher_id) ?></td>
                            <td><?= h($schedules->class_id) ?></td>
                            <td><?= h($schedules->subject_id) ?></td>
                            <td><?= h($schedules->classroom_id) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Schedules', 'action' => 'view', $schedules->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Schedules', 'action' => 'edit', $schedules->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Schedules', 'action' => 'delete', $schedules->id], ['confirm' => __('Are you sure you want to delete # {0}?', $schedules->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-12">
      <div class="box box-solid">
        <div class="box-header with-border">
          <i class="fa fa-share-alt"></i>
          <h3 class="box-title"><?= __('Grup Guru') ?></h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
    <?php if (!empty($teacher->teacher_groups)) : ?>
                <div class="table table-hover">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Teacher Id') ?></th>
                            <th><?= __('Group Id') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($teacher->teacher_groups as $teacherGroups) : ?>
                        <tr>
                            <td><?= h($teacherGroups->id) ?></td>
                            <td><?= h($teacherGroups->teacher_id) ?></td>
                            <td><?= h($teacherGroups->group_id) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'TeacherGroups', 'action' => 'view', $teacherGroups->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'TeacherGroups', 'action' => 'edit', $teacherGroups->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'TeacherGroups', 'action' => 'delete', $teacherGroups->id], ['confirm' => __('Are you sure you want to delete # {0}?', $teacherGroups->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>