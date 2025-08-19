<?php
session_start();
include '../config/connection.php';
include '../config/function.php';
include '../config/config.php';


if(empty($_SESSION['data_admin'])){
  $_SESSION['msg']="Anda Belum Login";
    $_SESSION['alert']="success";
  header("location:login.php");
}

?>

<!--  -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?=$systemName?></title>
  <link href="../assets/img/logo.jpeg" rel="icon" type="image/x-icon">
  <link rel="stylesheet" href="https://unpkg.com/bootstrap-table@1.22.1/dist/bootstrap-table.min.css">
  <?php include 'main/main_css.php';?>
  
</head>
<body class="hold-transition sidebar-mini layout-fixed">

  <!-- Demo Pita   -->
<!-- <img src="../assets/img/IMG_1628252708910.png" style="position: fixed;z-index: 1; right: 0;width: 300px;height: auto;bottom: 0"> -->
<!-- End Demo Pita -->
<div class="wrapper">
  <!-- Preloader -->
  <!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../assets/img/logo.png" alt="NurBintang.com" height="60" width="60">
  </div> -->
  <?php include("layout/header.php");?>
  <?php include ("layout/sidebar_left.php");?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">

    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <?php
          if(empty($_GET['menu']) || empty($_GET['content'])){
            include('content/home/home.php');
          }else{
            if(file_exists('content/'.$_GET['menu'].'/'.$_GET['content'].'.php')){
              include('content/'.$_GET['menu'].'/'.$_GET['content'].'.php');
            }else{
              include('content/404.php');
            }
            
          }
          
          ?>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <strong>Copyright &copy; 2024<!--  <a href="https://adminlte.io">AdminLTE.io</a> -->.</strong>
    Zize & Grace
    <div class="float-right d-none d-sm-inline-block">
      <!-- <b>Version</b> 3.2.0-rc -->
    </div>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
<?php include("main/main_js_bottom.php"); ?>
<script src="https://unpkg.com/bootstrap-table@1.22.1/dist/bootstrap-table.min.js"></script>


</body>
</html>
