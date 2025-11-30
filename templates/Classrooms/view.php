<section class="content-header">
  <h1>
    Kelas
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
            <dt scope="row"><?= __('Name') ?></dt>
            <dd><?= h($classroom->name) ?></dd>
            <dt scope="row"><?= __('Id') ?></dt>
            <dd><?= $this->Number->format($classroom->id) ?></dd>
            <dt scope="row"><?= __('Capacity') ?></dt>
            <dd><?= $this->Number->format($classroom->capacity) ?></dd>
            <dt scope="row"><?= __('Created') ?></dt>
            <dd><?= h($classroom->created) ?></dd>
            <dt scope="row"><?= __('Modifed') ?></dt>
            <dd><?= h($classroom->modifed) ?></dd>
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
          <h3 class="box-title"><?= __('Schedules') ?></h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <?php if (!empty($classroom->schedules)): ?>
          <table class="table table-hover">
              <tr>
                    <th scope="col"><?= __('Id') ?></th>
                    <th scope="col"><?= __('Day') ?></th>
                    <th scope="col"><?= __('Start Time') ?></th>
                    <th scope="col"><?= __('End Time') ?></th>
                    <th scope="col"><?= __('Teacher Id') ?></th>
                    <th scope="col"><?= __('Class Id') ?></th>
                    <th scope="col"><?= __('Subject Id') ?></th>
                    <th scope="col"><?= __('Classroom Id') ?></th>
                    <th scope="col" class="actions text-center"><?= __('Actions') ?></th>
              </tr>
              <?php foreach ($classroom->schedules as $schedules): ?>
              <tr>
                    <td><?= h($schedules->id) ?></td>
                    <td><?= h($schedules->day) ?></td>
                    <td><?= h($schedules->start_time) ?></td>
                    <td><?= h($schedules->end_time) ?></td>
                    <td><?= h($schedules->teacher_id) ?></td>
                    <td><?= h($schedules->class_id) ?></td>
                    <td><?= h($schedules->subject_id) ?></td>
                    <td><?= h($schedules->classroom_id) ?></td>
                      <td class="actions text-right">
                      <?= $this->Html->link(__('View'), ['controller' => 'Schedules', 'action' => 'view', $schedules->id], ['class'=>'btn btn-info btn-xs']) ?>
                      <?= $this->Html->link(__('Edit'), ['controller' => 'Schedules', 'action' => 'edit', $schedules->id], ['class'=>'btn btn-warning btn-xs']) ?>
                      <?= $this->Form->postLink(__('Delete'), ['controller' => 'Schedules', 'action' => 'delete', $schedules->id], ['confirm' => __('Are you sure you want to delete # {0}?', $schedules->id), 'class'=>'btn btn-danger btn-xs']) ?>
                  </td>
              </tr>
              <?php endforeach; ?>
          </table>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>
