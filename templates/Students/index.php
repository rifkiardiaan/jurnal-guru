<!-- Content Header (Page header) -->
<section class="content-header">
  <h1>
    Siswa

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
            <div class="row">
            <tbody>
                <?php foreach ($students as $student): ?>
                  <div class="col-md-4">
                <!-- Widget: user widget style 1 -->
                <div class="box box-widget widget-user-2">
                  <!-- Add the bg color to the header using any of the bg-* classes -->
                  <div class="widget-user-header bg-yellow">
                    <div class="widget-user-image">
                     <?php echo $this->Html->image('siswaa1.png', array('class' => 'img-circle', 'alt' => 'User Image')); ?>
    </div>
                    <!-- /.widget-user-image -->
                    <h3 class="widget-user-username"><?= h($student->name) ?></h3>
                    <h5 class="widget-user-desc">Siswa</h5>
                  </div>
                  <div class="box-footer p-20">
                    <ul class="nav nav-stacked">
                      <li>NIS:<span class="pull-right"><?= h($student->nis) ?></span></li>
                      <li>Alamat:<span class="pull-right"><?= h($student->addres) ?></span></li>
                      <li>No. Telp:<span class="pull-right"><?= h($student->phone) ?></span></li>
                      <li>Pembuatan:<span class="pull-right"><?= h($student->created) ?></span></li>
                      <li>Pembaruan:<span class="pull-right"><?= h($student->modified) ?></span></li>
                      <li class="actions text-right">
                      <span> <?= $this->Html->link(__('View'), ['action' => 'view', $student->id], ['class'=>'btn btn-info btn-xs']) ?></span>
                      <span> <?= $this->Html->link(__('Edit'), ['action' => 'edit', $student->id], ['class'=>'btn btn-warning btn-xs']) ?></span>
                      <span> <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $student->id], ['confirm' => __('Apakah Anda Ingin Menghapus Ini?# {0}?', $student->id), 'class'=>'btn btn-danger btn-xs']) ?>
                      </span>
                    </li>
                    </ul>
                  </div>
                </div>
                <!-- /.widget-user -->
              </div>
                <?php endforeach; ?>
                
            </tbody>
            </div>
        </table>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
  </div>
</section>