<?php

use Cake\Controller\Controller;
?>
<ul class="sidebar-menu" data-widget="tree">
  <li class="header">MAIN NAVIGATION</li>
  <li class="treeview">
    <a href="#">
      <i class="fa fa-bar-chart"></i> <span>Jurnal Guru</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
<ul class="treeview-menu">

  <li class="treeview">
    <a href="#">
      <i class="fa fa-users text-green"></i> <span>Siswa</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
    <ul class="treeview-menu">
      <li><a href="<?= $this->Url->build(['controller' => 'Students', 'action' => 'index']); ?>"><i class="fa fa-circle-o"></i> Data Siswa</a></li>
      <li><a href="<?= $this->Url->build(['controller' => 'Students', 'action' => 'add']); ?>"><i class="fa fa-circle-o"></i> Tambah Siswa</a></li>
    </ul>
  </li>
  
  <li class="treeview">
    <a href="#">
      <i class="fa fa-calendar"></i> <span>Jadwal Pelajaran</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
    <ul class="treeview-menu">
      <li><a href="<?= $this->Url->build(['controller' => 'Schedules', 'action' => 'index']); ?>"><i class="fa fa-circle-o"></i> Data Pelajaran</a></li>
      <li><a href="<?= $this->Url->build(['controller' => 'Schedules', 'action' => 'add']); ?>"><i class="fa fa-circle-o"></i> Tambah Jadwal</a></li>
    </ul>
  </li>


 <li class="treeview">
    <a href="#">
      <i class="fa fa-user-circle"></i> <span>Guru</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
    <ul class="treeview-menu">
      <li><a href="<?= $this->Url->build(['controller' => 'Teachers', 'action' => 'index']); ?>"><i class="fa fa-circle-o"></i> Data Guru</a></li>
      <li><a href="<?= $this->Url->build(['controller' => 'Teachers', 'action' => 'add']); ?>"><i class="fa fa-circle-o"></i> Tambah Guru</a></li>
    </ul>
  </li>


<li class="treeview">
    <a href="#">
      <i class="fa fa-user"></i> <span>User</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
    <ul class="treeview-menu">
      <li><a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'index']); ?>"><i class="fa fa-circle-o"></i> Data User</a></li>
      <li><a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'add']); ?>"><i class="fa fa-circle-o"></i> Tambah User</a></li>
         
    </ul>
  </li>


<li class="treeview">
    <a href="#">
      <i class="fa fa-building"></i> <span>Kelas</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
    <ul class="treeview-menu">
      <li><a href="<?= $this->Url->build(['controller' => 'Classrooms', 'action' => 'index']); ?>"><i class="fa fa-circle-o"></i> Data Kelas</a></li>
      <li><a href="<?= $this->Url->build(['controller' => 'Classrooms', 'action' => 'add']); ?>"><i class="fa fa-circle-o"></i> Tambah Kelas</a></li>
         
    </ul>
  </li>

<li class="treeview">
    <a href="#">
      <i class="fa fa-book"></i> <span>Mata Pelajaran</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
    <ul class="treeview-menu">
      <li><a href="<?= $this->Url->build(['controller' => 'Subjects', 'action' => 'index']); ?>"><i class="fa fa-circle-o"></i> Subject</a></li>
      <li><a href="<?= $this->Url->build(['controller' => 'Subjects', 'action' => 'add']); ?>"><i class="fa fa-circle-o"></i> Tambah Subject</a></li>
         
    </ul>
  </li>


<li class="treeview">
    <a href="#">
       <i class="fa fa-tasks"></i> <span>Aktivitas</span>
      <span class="pull-right-container">
        <i class="fa fa-angle-left pull-right"></i>
      </span>
    </a>
    <ul class="treeview-menu">
      <li><a href="<?= $this->Url->build(['controller' => 'Activities', 'action' => 'index']); ?>"><i class="fa fa-circle-o"></i> Data Aktivitas</a></li>
      <li><a href="<?= $this->Url->build(['controller' => 'Activities', 'action' => 'add']); ?>"><i class="fa fa-circle-o"></i> Tambah Aktivitas</a></li>
         
    </ul>
  </li>



</ul>
  </li>
  
 