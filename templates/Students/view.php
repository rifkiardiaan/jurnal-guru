<section class="content-header">
  <h1>
    Siswa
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
          <h3 class="box-title"><?php echo __('Siswa'); ?></h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <dl class="dl-horizontal">
            <dt scope="row"><?= __('Nama') ?></dt>
            <dd><?= h($student->name) ?></dd>
            <dt scope="row"><?= __('Nis') ?></dt>
            <dd><?= h($student->nis) ?></dd>
            <dt scope="row"><?= __('Alamat') ?></dt>
            <dd><?= h($student->addres) ?></dd>
            <dt scope="row"><?= __('NO HP') ?></dt>
            <dd><?= h($student->phone) ?></dd>
            <dt scope="row"><?= __('User') ?></dt>
            <dd><?= $student->has('user') ? $this->Html->link($student->user->username, ['controller' => 'Users', 'action' => 'view', $student->user->id]) : '' ?></dd>
            <dt scope="row"><?= __('ID') ?></dt>
            <dd><?= $this->Number->format($student->id) ?></dd>
            <dt scope="row"><?= __('Created') ?></dt>
            <dd><?= h($student->created) ?></dd>
            <dt scope="row"><?= __('Modifed') ?></dt>
            <dd><?= h($student->modified) ?></dd>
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
          <h3 class="box-title"><?= __('Students') ?></h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <?php if (!empty($student->student_groups)) : ?>
                <div class="table table-hover">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Student Id') ?></th>
                            <th><?= __('Group Id') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($student->student_groups as $studentGroups) : ?>
                        <tr>
                            <td><?= h($studentGroups->id) ?></td>
                            <td><?= h($studentGroups->student_id) ?></td>
                            <td><?= h($studentGroups->group_id) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'StudentGroups', 'action' => 'view', $studentGroups->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'StudentGroups', 'action' => 'edit', $studentGroups->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'StudentGroups', 'action' => 'delete', $studentGroups->id], ['confirm' => __('Are you sure you want to delete # {0}?', $studentGroups->id)]) ?>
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