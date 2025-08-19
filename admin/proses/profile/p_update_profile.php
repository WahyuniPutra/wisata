<?php
session_start();
include '../../../config/connection.php';

// var_dump($_POST);
$id_admin = $_SESSION['data_admin']['id_admin'];
$sql = mysqli_query($conn,"
	UPDATE `tb_admin` 
	SET `username`='$_POST[username]',`password` = '$_POST[password]' WHERE `id_admin` = '$id_admin'
  ");
if ($sql) {
        $_SESSION['msg']="Berhasil Meng-update Profile";
        $_SESSION['alert']="success";
  // $data_klien = ;
  $_SESSION['data_admin'] = mysqli_fetch_assoc(mysqli_query($conn," 
    SELECT a.* FROM `tb_admin` a 
    WHERE a.`id_admin` = '$_POST[id_admin]'
     ")) ;
     header("location:".$_SERVER['HTTP_REFERER']);
}else{
  echo "UPDATE `tb_admin` 
	SET `username`='$_POST[username]',`password` = '$_POST[password]' WHERE `id_admin` = '$id_admin'";
}
?>