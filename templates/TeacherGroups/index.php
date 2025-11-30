<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>
    Grup Guru

    <div class="pull-right"><?php echo $this->Html->link(__('New'), ['action' => 'add'], ['class'=>'btn btn-success btn-xs']) ?></div>
  </h1>
</section>

<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-xs-12">
      <div class="box">
        <div class="box-header">
          <h3 class="box-title"><?php echo __('List'); ?></h3>

          <div class="box-tools">
            <form action="<?php echo $this->Url->build(); ?>" method="POST">
              <div class="input-group input-group-sm" style="width: 150px;">
                <input type="text" name="table_search" class="form-control pull-right" placeholder="<?php echo __('Search'); ?>">

                <div class="input-group-btn">
                  <button type="submit" class="btn btn-default"><i class="fa fa-search"></i></button>
                </div>
              </div>
            </form>
          </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body table-responsive no-padding">
          <table class="table table-hover">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('teacher_id') ?></th>
                    <th><?= $this->Paginator->sort('group_id') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($teacherGroups as $teacherGroup): ?>
                <tr>
                    <td><?= $this->Number->format($teacherGroup->id) ?></td>
                    <td><?= $teacherGroup->has('teacher') ? $this->Html->link($teacherGroup->teacher->name, ['controller' => 'Teachers', 'action' => 'view', $teacherGroup->teacher->id]) : '' ?></td>
                    <td><?= $teacherGroup->has('user_group') ? $this->Html->link($teacherGroup->user_group->name, ['controller' => 'UserGroups', 'action' => 'view', $teacherGroup->user_group->id]) : '' ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $teacherGroup->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $teacherGroup->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $teacherGroup->id], ['confirm' => __('Are you sure you want to delete # {0}?', $teacherGroup->id)]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
  </div>
</section>