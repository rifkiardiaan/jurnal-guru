<section class="content-header">
  <h1>
    Aktivitas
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
          <h3 class="box-title"><?php echo __('Aktivitas'); ?></h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <dl class="dl-horizontal">
            <dt scope="row"><?= __('Grup User') ?></dt>
            <dd><?= $activity->has('user_group') ? $this->Html->link($activity->user_group->name, ['controller' => 'UserGroups', 'action' => 'view', $activity->user_group->id]) : '' ?></dd>
            <dt scope="row"><?= __('ID') ?></dt>
            <dd><?= $this->Number->format($activity->id) ?></dd>
            <dt scope="row"><?= __('Date') ?></dt>
            <dd><?= h($activity->date) ?></dd>
          </dl>
          <div class="text">
                <strong><?= __('Note') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($activity->note)); ?>
                </blockquote>
            </div>
        </div>
      </div>
    </div>
  </div>
</section>