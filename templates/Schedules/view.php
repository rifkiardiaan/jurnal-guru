<<section class="content-header">
  <h1>
    Jadwal Pelajaran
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
          <h3 class="box-title"><?php echo __('Jadwal Pelajaran'); ?></h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <dl class="dl-horizontal">
            <dt scope="row"><?= __('Hari') ?></dt>
            <dd><?= h($schedule->day) ?></dd>
            <dt scope="row"><?= __('Guru') ?></dt>
            <dd><?= $schedule->has('teacher') ? $this->Html->link($schedule->teacher->name, ['controller' => 'Teachers', 'action' => 'view', $schedule->teacher->id]) : '' ?></dd>
            <dt scope="row"><?= __('Grup User') ?></dt>
            <dd><?= $schedule->has('user_group') ? $this->Html->link($schedule->user_group->name, ['controller' => 'UserGroups', 'action' => 'view', $schedule->user_group->id]) : '' ?></dd>
            <dt scope="row"><?= __('Subjek') ?></dt>
            <dd><?= $schedule->has('subject') ? $this->Html->link($schedule->subject->name, ['controller' => 'Subjects', 'action' => 'view', $schedule->subject->id]) : '' ?></dd>
            <dt scope="row"><?= __('Kelas') ?></dt>
            <dd><?= $schedule->has('classroom') ? $this->Html->link($schedule->classroom->name, ['controller' => 'Classrooms', 'action' => 'view', $schedule->classroom->id]) : '' ?></dd>
            <dt scope="row"><?= __('Id') ?></dt>
            <dd><?= $this->Number->format($schedule->id) ?></dd>
            <dt scope="row"><?= __('Waktu Mulai') ?></dt>
            <dd><?= h($schedule->start_time) ?></dd>
            <dt scope="row"><?= __('Waktu Selesai') ?></dt>
            <dd><?= h($schedule->end_time) ?></dd>
          </dl>
        </div>
      </div>
    </div>
  </div>
</section>


