<?php
session_start();
include '../../../config/connection.php';
$sql = mysqli_query($conn,
    "DELETE FROM `tb_fasilitas_wisata` WHERE id_fasilitas_wisata='$_GET[id_fasilitas_wisata]'
");

if ($sql) {
    $_SESSION['msg']="Berhasil Menghapus Data Fasilitas Wisata";
    $_SESSION['alert']="success";
    header("location:".$_SERVER['HTTP_REFERER']);
}else{
    echo "DELETE FROM `tb_fasilitas_wisata` WHERE id_fasilitas_wisata='$_GET[id_fasilitas_wisata]'";
}
?>