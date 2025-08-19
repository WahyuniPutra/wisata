<?php
session_start();
include '../../../config/connection.php';
$sql = mysqli_query($conn,
    "DELETE FROM `tb_wisata` WHERE id_wisata='$_GET[id_wisata]'
");

if ($sql) {
    $_SESSION['msg']="Berhasil Menghapus Data Wisata";
    $_SESSION['alert']="success";
    header("location:".$_SERVER['HTTP_REFERER']);
}else{
    echo "DELETE FROM `tb_wisata` WHERE id_wisata='$_GET[id_wisata]'";
}
?>