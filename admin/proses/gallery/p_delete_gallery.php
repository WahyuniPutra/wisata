<?php
session_start();
include '../../../config/connection.php';
$sql = mysqli_query($conn,
    "DELETE FROM `tb_gallery_wisata` WHERE id_gallery_wisata='$_GET[id_gallery_wisata]'
");

if ($sql) {
    $_SESSION['msg']="Berhasil Menghapus Data Gallery Wisata";
    $_SESSION['alert']="success";
    header("location:".$_SERVER['HTTP_REFERER']);
}else{
    echo "DELETE FROM `tb_gallery_wisata` WHERE id_gallery_wisata='$_GET[id_gallery_wisata]'";
}
?>