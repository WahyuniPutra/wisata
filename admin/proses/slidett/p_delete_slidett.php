<?php
session_start();
include '../../../config/connection.php';
$sql = mysqli_query($conn,
    "DELETE FROM `tb_slide_tt` WHERE id_slide_tt='$_GET[id_slide_tt]'
");

if ($sql) {
    $_SESSION['msg']="Berhasil Menghapus Data Slide";
    $_SESSION['alert']="success";
    header("location:".$_SERVER['HTTP_REFERER']);
}else{
    echo "DELETE FROM `tb_slide_tt` WHERE id_slide_tt='$_GET[id_slide_tt]'";
}
?>